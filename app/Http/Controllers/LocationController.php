<?php

namespace App\Http\Controllers;

use App\Models\Building;
use App\Models\Department;
use App\Models\Room;
use App\Models\User;
use App\Support\SimasLookup;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LocationController extends Controller
{
    public function index(Request $request): View
    {
        $buildingId = $request->query('building_id');
        $search = Str::limit(trim((string) $request->query('search', '')), 100, '');

        $buildings = Building::query()
            ->where('is_active', true)
            ->withCount(['rooms' => fn ($q) => $q->where('is_active', true)])
            ->orderBy('code')
            ->get();

        $roomsQuery = Room::query()
            ->where('is_active', true)
            ->with(['building', 'picUser', 'department'])
            ->withCount('assets')
            ->orderBy('code');

        if (! empty($buildingId)) {
            $roomsQuery->where('building_id', $buildingId);
        }

        if ($search !== '') {
            $escapedSearch = addcslashes($search, '%_\\');
            $roomsQuery->where(function ($query) use ($escapedSearch): void {
                $query->where('code', 'like', "%{$escapedSearch}%")
                    ->orWhere('name', 'like', "%{$escapedSearch}%")
                    ->orWhereHas('picUser', fn ($u) => $u->where('name', 'like', "%{$escapedSearch}%"));
            });
        }

        $rooms = $roomsQuery->paginate(15)->withQueryString();

        $totalBuildings = $buildings->count();
        $roomStats = Room::query()
            ->where('is_active', true)
            ->selectRaw("
                COUNT(*) as total_rooms,
                SUM(CASE WHEN last_feasibility_status = 'layak' THEN 1 ELSE 0 END) as layak_rooms,
                SUM(CASE WHEN last_feasibility_status IN ('perlu_perhatian', 'rusak_berat') THEN 1 ELSE 0 END) as attention_rooms
            ")
            ->first();

        $totalRooms = (int) ($roomStats?->total_rooms ?? 0);
        $layakRooms = (int) ($roomStats?->layak_rooms ?? 0);
        $attentionRooms = (int) ($roomStats?->attention_rooms ?? 0);

        $departments = SimasLookup::activeDepartments();
        $users = SimasLookup::activeUsers();

        return view('pages.inventaris.lokasi', compact(
            'buildings',
            'rooms',
            'buildingId',
            'search',
            'totalBuildings',
            'totalRooms',
            'layakRooms',
            'attentionRooms',
            'departments',
            'users',
        ));
    }

    public function storeBuilding(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:30', 'unique:buildings,code'],
            'name' => ['required', 'string', 'max:255'],
            'floors_count' => ['required', 'integer', 'min:1', 'max:20'],
            'description' => ['nullable', 'string', 'max:1000'],
        ], [
            'code.unique' => 'Kode gedung sudah terdaftar.',
        ]);

        Building::query()->create($validated + ['is_active' => true]);
        SimasLookup::flush();

        return redirect()->route('lokasi.index')->with('success', 'Gedung baru berhasil ditambahkan.');
    }

    public function updateBuilding(Request $request, Building $building): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:30', Rule::unique('buildings', 'code')->ignore($building->id)],
            'name' => ['required', 'string', 'max:255'],
            'floors_count' => ['required', 'integer', 'min:1', 'max:20'],
            'description' => ['nullable', 'string', 'max:1000'],
        ], [
            'code.unique' => 'Kode gedung sudah terdaftar.',
        ]);

        $building->update($validated);
        SimasLookup::flush();

        return redirect()->route('lokasi.index')->with('success', 'Data gedung '.$building->name.' berhasil diperbarui.');
    }

    public function destroyBuilding(Building $building): RedirectResponse
    {
        if ($building->rooms()->where('is_active', true)->exists()) {
            return back()->with('error', 'Gedung tidak dapat dihapus karena masih memiliki ruangan aktif.');
        }

        $name = $building->name;
        $building->delete();
        SimasLookup::flush();

        return redirect()->route('lokasi.index')->with('success', 'Gedung '.$name.' berhasil dihapus.');
    }

    public function storeRoom(Request $request): RedirectResponse
    {
        $validated = $this->validateRoom($request);

        Room::query()->create($validated + [
            'last_feasibility_status' => 'layak',
            'last_feasibility_score' => 100,
            'is_active' => true,
        ]);
        SimasLookup::flush();
        NotificationController::bumpCacheVersion();

        return redirect()->route('lokasi.index')->with('success', 'Ruangan baru dan QR Code berhasil dibuat.');
    }

    public function updateRoom(Request $request, Room $room): RedirectResponse
    {
        $validated = $this->validateRoom($request, $room);

        $room->update($validated);
        SimasLookup::flush();
        NotificationController::bumpCacheVersion();

        return redirect()->route('lokasi.index')->with('success', 'Data ruangan '.$room->name.' berhasil diperbarui.');
    }

    public function destroyRoom(Room $room): RedirectResponse
    {
        if ($room->assets()->exists()) {
            return back()->with('error', 'Ruangan tidak dapat dihapus karena masih memiliki aset terdaftar. Mutasikan atau hapus aset terlebih dahulu.');
        }

        $name = $room->name;
        $room->delete();
        SimasLookup::flush();
        NotificationController::bumpCacheVersion();

        return redirect()->route('lokasi.index')->with('success', 'Ruangan '.$name.' berhasil dihapus.');
    }

    private function validateRoom(Request $request, ?Room $room = null): array
    {
        $building = Building::query()->find($request->input('building_id'));
        $maxFloor = max(1, (int) ($building?->floors_count ?? 20));

        return $request->validate([
            'building_id' => ['required', Rule::exists('buildings', 'id')->where('is_active', true)],
            'floor' => ['required', 'integer', 'min:1', 'max:'.$maxFloor],
            'code' => ['required', 'string', 'max:50', Rule::unique('rooms', 'code')->ignore($room?->id)],
            'type' => ['required', 'in:kelas,lab,bengkel,kantor,gudang,lainnya'],
            'name' => ['required', 'string', 'max:255'],
            'area_sqm' => ['nullable', 'numeric', 'min:1'],
            'capacity' => ['nullable', 'integer', 'min:1'],
            'department_id' => ['nullable', Rule::exists('departments', 'id')->where('is_active', true)],
            'pic_user_id' => ['nullable', Rule::exists('users', 'id')->where('is_active', true)],
        ], [
            'code.unique' => 'Kode ruangan sudah digunakan.',
            'floor.max' => 'Lantai melebihi jumlah lantai gedung yang dipilih (maks. '.$maxFloor.' lantai).',
        ]);
    }

    public function denah(): View
    {
        $authUser = auth()->user();
        $canOpenTicketDetail = $authUser?->hasAnyRole(['waka_sarpras', 'operator_sarpras', 'teknisi']) ?? false;
        $isPureTeknisi = ($authUser?->hasRole('teknisi') ?? false)
            && ! ($authUser?->hasAnyRole(['waka_sarpras', 'operator_sarpras']) ?? false);

        $rooms = Room::query()
            ->where('is_active', true)
            ->with([
                'building',
                'picUser',
                'damageTickets' => function ($q) use ($isPureTeknisi, $authUser): void {
                    $q->whereNotIn('status', ['selesai', 'ditolak'])
                        ->with(['asset', 'maintenanceTask'])
                        ->latest('reported_at');

                    if ($isPureTeknisi && $authUser) {
                        $q->whereHas('maintenanceTask', fn ($tq) => $tq->where('technician_id', $authUser->id));
                    }
                },
            ])
            ->withCount('assets')
            ->get();

        $roomMapData = [];
        $teknisiTasks = collect();

        foreach ($rooms as $room) {
            $roomTickets = $room->damageTickets->map(fn ($t): array => [
                'id' => $t->id,
                'code' => $t->ticket_number,
                'title' => $t->title,
                'asset' => $t->asset?->name ?? 'Kerusakan Ruangan',
                'status' => $t->statusLabel(),
                'url' => $canOpenTicketDetail ? route('perbaikan.show', $t) : null,
                'is_mine' => $authUser && $t->maintenanceTask?->technician_id === $authUser->id,
            ])->values();

            if ($isPureTeknisi) {
                foreach ($roomTickets->where('is_mine', true) as $mine) {
                    $teknisiTasks->push([
                        'room_id' => $room->id,
                        'room_code' => $room->code,
                        'room_name' => $room->name,
                        'floor' => $room->floor,
                        'ticket_code' => $mine['code'],
                        'title' => $mine['title'],
                        'asset' => $mine['asset'],
                        'url' => $mine['url'],
                    ]);
                }
            }

            $payload = [
                'id' => $room->id,
                'code' => $room->code,
                'name' => $room->name,
                'floor' => $room->floor,
                'building' => $room->building?->name ?? '-',
                'pj' => $room->picUser?->name ?? 'Belum Ditentukan',
                'assets' => $room->assets_count,
                'open_tickets' => $roomTickets->count(),
                'tickets' => $roomTickets->all(),
                'status_key' => $room->last_feasibility_status ?? 'layak',
                'status' => $room->feasibilityLabel(),
                'score' => (float) ($room->last_feasibility_score ?? 100),
            ];
            $roomMapData[strtoupper($room->code)] = $payload;
            $roomMapData[strtoupper($room->name)] = $payload;
        }

        return view('pages.inventaris.denah', compact('rooms', 'roomMapData', 'isPureTeknisi', 'teknisiTasks'));
    }
}
