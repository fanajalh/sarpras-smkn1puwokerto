<?php

namespace App\Http\Controllers;

use App\Models\Building;
use App\Models\Department;
use App\Models\Room;
use App\Models\User;
use App\Support\SimasLookup;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LocationController extends Controller
{
    public function index(Request $request): View
    {
        $buildingId = $request->query('building_id');
        $search = trim((string) $request->query('search', ''));

        $buildings = Building::query()
            ->where('is_active', true)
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
            $roomsQuery->where(function ($query) use ($search): void {
                $query->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhereHas('picUser', fn ($u) => $u->where('name', 'like', "%{$search}%"));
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
            'floors_count' => ['required', 'integer', 'min:1', 'max:10'],
            'description' => ['nullable', 'string', 'max:1000'],
        ], [
            'code.unique' => 'Kode gedung sudah terdaftar.',
        ]);

        Building::query()->create($validated + ['is_active' => true]);
        SimasLookup::flush();

        return redirect()->route('lokasi.index')->with('success', 'Gedung baru berhasil ditambahkan.');
    }

    public function storeRoom(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'building_id' => ['required', 'exists:buildings,id'],
            'floor' => ['required', 'integer', 'min:1', 'max:10'],
            'code' => ['required', 'string', 'max:50', 'unique:rooms,code'],
            'type' => ['required', 'in:kelas,lab,bengkel,kantor,gudang,lainnya'],
            'name' => ['required', 'string', 'max:255'],
            'area_sqm' => ['nullable', 'numeric', 'min:1'],
            'capacity' => ['nullable', 'integer', 'min:1'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'pic_user_id' => ['nullable', 'exists:users,id'],
        ], [
            'code.unique' => 'Kode ruangan sudah digunakan.',
        ]);

        Room::query()->create($validated + [
            'last_feasibility_status' => 'layak',
            'last_feasibility_score' => 100,
            'is_active' => true,
        ]);
        SimasLookup::flush();

        return redirect()->route('lokasi.index')->with('success', 'Ruangan baru dan QR Code berhasil dibuat.');
    }

    public function denah(): View
    {
        $rooms = Room::query()
            ->where('is_active', true)
            ->with(['building', 'picUser'])
            ->withCount('assets')
            ->withCount([
                'damageTickets as open_tickets_count' => fn ($q) => $q->whereNotIn('status', ['selesai', 'ditolak']),
            ])
            ->get();

        $roomMapData = [];
        foreach ($rooms as $room) {
            $payload = [
                'id' => $room->id,
                'code' => $room->code,
                'name' => $room->name,
                'floor' => $room->floor,
                'building' => $room->building?->name ?? '-',
                'pj' => $room->picUser?->name ?? 'Belum Ditentukan',
                'assets' => $room->assets_count,
                'open_tickets' => $room->open_tickets_count,
                'status_key' => $room->last_feasibility_status ?? 'layak',
                'status' => $room->feasibilityLabel(),
                'score' => (float) ($room->last_feasibility_score ?? 100),
            ];
            $roomMapData[strtoupper($room->code)] = $payload;
            $roomMapData[strtoupper($room->name)] = $payload;
        }

        return view('pages.inventaris.denah', compact('rooms', 'roomMapData'));
    }
}
