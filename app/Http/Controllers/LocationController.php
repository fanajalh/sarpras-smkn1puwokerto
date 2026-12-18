<?php

namespace App\Http\Controllers;

use App\Models\Building;
use App\Models\Department;
use App\Models\Room;
use App\Models\User;
use App\Support\SimasLookup;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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
        $mappedBuildings = $buildings->filter(fn (Building $b): bool => (int) $b->rooms_count > 0)->count();
        $mappedPercent = $totalBuildings > 0 ? (int) round(($mappedBuildings / $totalBuildings) * 100) : 0;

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

        $departments = Department::query()
            ->where('is_active', true)
            ->withCount(['rooms', 'users', 'budgetProposals'])
            ->orderBy('name')
            ->get();
        $users = SimasLookup::activeUsers();

        $prefillRoom = null;
        if ($request->boolean('add_room')) {
            $prefillBuildingCode = Str::upper(trim((string) $request->query('building_code', '')));
            $matchedBuilding = $prefillBuildingCode !== ''
                ? $buildings->first(fn (Building $b): bool => Str::upper($b->code) === $prefillBuildingCode)
                : null;

            $prefillRoom = [
                'code' => Str::limit(trim((string) $request->query('code', '')), 50, ''),
                'name' => Str::limit(trim((string) $request->query('name', '')), 255, ''),
                'floor' => max(1, min(20, (int) $request->query('floor', 1))),
                'type' => in_array($request->query('type'), ['kelas', 'lab', 'bengkel', 'kantor', 'gudang', 'lainnya'], true)
                    ? (string) $request->query('type')
                    : 'kelas',
                'building_id' => $matchedBuilding?->id,
                'building_code' => $prefillBuildingCode,
            ];
        }

        return view('pages.inventaris.lokasi', compact(
            'buildings',
            'rooms',
            'buildingId',
            'search',
            'totalBuildings',
            'mappedBuildings',
            'mappedPercent',
            'totalRooms',
            'layakRooms',
            'attentionRooms',
            'departments',
            'users',
            'prefillRoom',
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
            'last_feasibility_status' => null,
            'last_feasibility_score' => null,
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

    public function destroyRoom(Request $request, Room $room): RedirectResponse
    {
        if ($room->assets()->exists()) {
            return back()->with('error', 'Ruangan tidak dapat dihapus karena masih memiliki aset terdaftar. Mutasikan atau hapus aset terlebih dahulu.');
        }

        $name = $room->name;
        $room->delete();
        SimasLookup::flush();
        NotificationController::bumpCacheVersion();

        if ($request->input('redirect_to') === 'denah.index') {
            return redirect()->route('denah.index')->with('success', 'Ruangan '.$name.' berhasil dihapus dari master data & denah.');
        }

        return redirect()->route('lokasi.index')->with('success', 'Ruangan '.$name.' berhasil dihapus.');
    }

    public function storeDepartment(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:30', Rule::unique('departments', 'code')->whereNull('deleted_at')],
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:jurusan,unit_kerja'],
            'description' => ['nullable', 'string', 'max:1000'],
        ], [
            'code.required' => 'Kode unit/jurusan wajib diisi.',
            'code.unique' => 'Kode unit/jurusan sudah terdaftar.',
            'name.required' => 'Nama unit/jurusan wajib diisi.',
        ]);

        $code = Str::upper(trim($validated['code']));
        $trashed = Department::onlyTrashed()->where('code', $code)->first();

        if ($trashed) {
            $trashed->restore();
            $trashed->update([
                'name' => trim($validated['name']),
                'type' => $validated['type'],
                'description' => $validated['description'] ?? null,
                'is_active' => true,
            ]);
            $department = $trashed;
        } else {
            $department = Department::query()->create([
                'code' => $code,
                'name' => trim($validated['name']),
                'type' => $validated['type'],
                'description' => $validated['description'] ?? null,
                'is_active' => true,
            ]);
        }

        SimasLookup::flush();

        if ($request->expectsJson()) {
            return response()->json([
                'id' => $department->id,
                'code' => $department->code,
                'name' => $department->name,
                'type' => $department->type,
                'message' => 'Unit kerja / jurusan '.$department->name.' berhasil ditambahkan.',
            ], 201);
        }

        return back()->with('success', 'Unit kerja / jurusan '.$department->name.' berhasil ditambahkan.');
    }

    public function updateDepartment(Request $request, Department $department): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:30', Rule::unique('departments', 'code')->ignore($department->id)->whereNull('deleted_at')],
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:jurusan,unit_kerja'],
            'description' => ['nullable', 'string', 'max:1000'],
        ], [
            'code.unique' => 'Kode unit/jurusan sudah digunakan.',
        ]);

        $department->update([
            'code' => Str::upper(trim($validated['code'])),
            'name' => trim($validated['name']),
            'type' => $validated['type'],
            'description' => $validated['description'] ?? null,
        ]);

        SimasLookup::flush();

        return back()->with('success', 'Unit kerja / jurusan '.$department->name.' berhasil diperbarui.');
    }

    public function destroyDepartment(Department $department): RedirectResponse
    {
        if ($department->budgetProposals()->exists()) {
            return back()->with('error', 'Unit kerja tidak dapat dihapus karena masih digunakan pada data usulan anggaran.');
        }

        if ($department->rooms()->where('is_active', true)->exists() || $department->users()->where('is_active', true)->exists()) {
            return back()->with('error', 'Unit kerja tidak dapat dihapus karena masih terhubung ke ruangan atau akun pengguna aktif.');
        }

        $name = $department->name;
        $department->delete();
        SimasLookup::flush();

        return back()->with('success', 'Unit kerja / jurusan '.$name.' berhasil dihapus.');
    }

    public function syncBlueprintRooms(Request $request): RedirectResponse
    {
        $blueprintBuildings = [
            ['code' => 'GD-A', 'name' => 'Gedung A', 'floors_count' => 2, 'description' => 'Gedung Utama, Lobi, Tata Usaha, BK, LSP & Lab Bahasa'],
            ['code' => 'GD-B', 'name' => 'Gedung B', 'floors_count' => 2, 'description' => 'Laboratorium TKJ, PM, Informatika & Ruang Kelas B'],
            ['code' => 'GD-C', 'name' => 'Gedung C', 'floors_count' => 2, 'description' => 'Lab RPL, Multimedia, Ruang Kelas C & UKS'],
            ['code' => 'GD-D', 'name' => 'Gedung D', 'floors_count' => 2, 'description' => 'Ruang Kelas D & Perpustakaan Sekolah'],
            ['code' => 'GD-E', 'name' => 'Gedung E', 'floors_count' => 2, 'description' => 'Lab AKL, PBS, AP, OTKP & FKK'],
        ];

        $buildingsByCode = [];
        $createdBuildings = 0;

        $blueprintRooms = [
            // Gedung E
            ['code' => 'EII06', 'name' => 'EII06', 'building' => 'GD-E', 'floor' => 2, 'type' => 'kelas'],
            ['code' => 'EI06', 'name' => 'EI06', 'building' => 'GD-E', 'floor' => 1, 'type' => 'kelas'],
            ['code' => 'EII05', 'name' => 'EII05', 'building' => 'GD-E', 'floor' => 2, 'type' => 'kelas'],
            ['code' => 'EI05', 'name' => 'EI05', 'building' => 'GD-E', 'floor' => 1, 'type' => 'kelas'],
            ['code' => 'LAB-PBS-2', 'name' => 'LAB PBS 2', 'building' => 'GD-E', 'floor' => 1, 'type' => 'lab'],
            ['code' => 'LAB-AKL-1', 'name' => 'LAB AKL 1', 'building' => 'GD-E', 'floor' => 1, 'type' => 'lab'],
            ['code' => 'LAB-PBS-1', 'name' => 'LAB PBS 1', 'building' => 'GD-E', 'floor' => 1, 'type' => 'lab'],
            ['code' => 'LAB-AKL-2', 'name' => 'LAB AKL 2', 'building' => 'GD-E', 'floor' => 1, 'type' => 'lab'],
            ['code' => 'EI04', 'name' => 'EI04', 'building' => 'GD-E', 'floor' => 2, 'type' => 'kelas'],
            ['code' => 'EII4', 'name' => 'EII4', 'building' => 'GD-E', 'floor' => 2, 'type' => 'kelas'],
            ['code' => 'EI03', 'name' => 'EI03', 'building' => 'GD-E', 'floor' => 2, 'type' => 'kelas'],
            ['code' => 'LAB-AP3', 'name' => 'LAB AP3', 'building' => 'GD-E', 'floor' => 1, 'type' => 'lab'],
            ['code' => 'LAB-AP1', 'name' => 'LAB AP1', 'building' => 'GD-E', 'floor' => 1, 'type' => 'lab'],
            ['code' => 'LAB-AP2', 'name' => 'LAB AP2', 'building' => 'GD-E', 'floor' => 1, 'type' => 'lab'],
            ['code' => 'R-GURU-OTKP', 'name' => 'R. Guru OTKP', 'building' => 'GD-E', 'floor' => 1, 'type' => 'kantor'],
            ['code' => 'L2-GURU-FKK', 'name' => 'L2. Guru FKK', 'building' => 'GD-E', 'floor' => 2, 'type' => 'kantor'],
            // Gedung B
            ['code' => 'FM2', 'name' => 'FM2', 'building' => 'GD-B', 'floor' => 2, 'type' => 'kelas'],
            ['code' => 'BII09', 'name' => 'BII09', 'building' => 'GD-B', 'floor' => 2, 'type' => 'kelas'],
            ['code' => 'FM1', 'name' => 'FM1', 'building' => 'GD-B', 'floor' => 1, 'type' => 'kelas'],
            ['code' => 'BI08', 'name' => 'BI08', 'building' => 'GD-B', 'floor' => 1, 'type' => 'kelas'],
            ['code' => 'TJ3', 'name' => 'TJ3', 'building' => 'GD-B', 'floor' => 1, 'type' => 'lab'],
            ['code' => 'BII07', 'name' => 'BII07', 'building' => 'GD-B', 'floor' => 2, 'type' => 'kelas'],
            ['code' => 'TJ2', 'name' => 'TJ2', 'building' => 'GD-B', 'floor' => 1, 'type' => 'lab'],
            ['code' => 'R-GURU-TKJ', 'name' => 'R. Guru TKJ', 'building' => 'GD-B', 'floor' => 1, 'type' => 'kantor'],
            ['code' => 'R-KEWILNAS', 'name' => 'R. Guru KeWilNas', 'building' => 'GD-B', 'floor' => 1, 'type' => 'kantor'],
            ['code' => 'BFS', 'name' => 'BFS', 'building' => 'GD-B', 'floor' => 1, 'type' => 'kantor'],
            ['code' => 'R-AKL-PBS', 'name' => 'R. Guru AKL&PBS', 'building' => 'GD-B', 'floor' => 1, 'type' => 'kantor'],
            ['code' => 'LAB-PM3', 'name' => 'LAB PM3', 'building' => 'GD-B', 'floor' => 1, 'type' => 'lab'],
            ['code' => 'INF', 'name' => 'INF', 'building' => 'GD-B', 'floor' => 1, 'type' => 'lab'],
            ['code' => 'LAB-PM2', 'name' => 'LAB PM2', 'building' => 'GD-B', 'floor' => 1, 'type' => 'lab'],
            ['code' => 'PM1', 'name' => 'PM1', 'building' => 'GD-B', 'floor' => 1, 'type' => 'lab'],
            ['code' => 'BI04', 'name' => 'BI04', 'building' => 'GD-B', 'floor' => 1, 'type' => 'kelas'],
            ['code' => 'BI03', 'name' => 'BI03', 'building' => 'GD-B', 'floor' => 1, 'type' => 'kelas'],
            ['code' => 'BI02', 'name' => 'BI02', 'building' => 'GD-B', 'floor' => 1, 'type' => 'kelas'],
            ['code' => 'BI01', 'name' => 'BI01', 'building' => 'GD-B', 'floor' => 1, 'type' => 'kelas'],
            // Gedung D
            ['code' => 'DII07', 'name' => 'DII07', 'building' => 'GD-D', 'floor' => 2, 'type' => 'kelas'],
            ['code' => 'DII06', 'name' => 'DII06', 'building' => 'GD-D', 'floor' => 2, 'type' => 'kelas'],
            ['code' => 'DII05', 'name' => 'DII05', 'building' => 'GD-D', 'floor' => 2, 'type' => 'kelas'],
            ['code' => 'DII04', 'name' => 'DII04', 'building' => 'GD-D', 'floor' => 2, 'type' => 'kelas'],
            ['code' => 'DI04', 'name' => 'DI04', 'building' => 'GD-D', 'floor' => 1, 'type' => 'kelas'],
            ['code' => 'PERPUS', 'name' => 'Perpustakaan', 'building' => 'GD-D', 'floor' => 1, 'type' => 'lainnya'],
            ['code' => 'DI03', 'name' => 'DI03', 'building' => 'GD-D', 'floor' => 1, 'type' => 'kelas'],
            ['code' => 'DI02', 'name' => 'DI02', 'building' => 'GD-D', 'floor' => 1, 'type' => 'kelas'],
            ['code' => 'DI01', 'name' => 'DI01', 'building' => 'GD-D', 'floor' => 1, 'type' => 'kelas'],
            ['code' => 'DII03', 'name' => 'DII03', 'building' => 'GD-D', 'floor' => 2, 'type' => 'kelas'],
            ['code' => 'DII02', 'name' => 'DII02', 'building' => 'GD-D', 'floor' => 2, 'type' => 'kelas'],
            ['code' => 'DII01', 'name' => 'DII01', 'building' => 'GD-D', 'floor' => 2, 'type' => 'kelas'],
            // Gedung C
            ['code' => 'STUDIO-MUSIK', 'name' => 'Studio Musik', 'building' => 'GD-C', 'floor' => 1, 'type' => 'lab'],
            ['code' => 'IPA', 'name' => 'IPA', 'building' => 'GD-C', 'floor' => 1, 'type' => 'lab'],
            ['code' => 'CII13', 'name' => 'CII13', 'building' => 'GD-C', 'floor' => 2, 'type' => 'kelas'],
            ['code' => 'RPL3', 'name' => 'RPL3', 'building' => 'GD-C', 'floor' => 1, 'type' => 'lab'],
            ['code' => 'CII12', 'name' => 'CII12', 'building' => 'GD-C', 'floor' => 2, 'type' => 'kelas'],
            ['code' => 'RPL2', 'name' => 'RPL2', 'building' => 'GD-C', 'floor' => 1, 'type' => 'lab'],
            ['code' => 'RPL1', 'name' => 'RPL1', 'building' => 'GD-C', 'floor' => 1, 'type' => 'lab'],
            ['code' => 'R-OSIS', 'name' => 'Ruang OSIS', 'building' => 'GD-C', 'floor' => 1, 'type' => 'kantor'],
            ['code' => 'R-WKS-2', 'name' => 'R. WKS 2', 'building' => 'GD-C', 'floor' => 1, 'type' => 'kantor'],
            ['code' => 'MM3', 'name' => 'MM3', 'building' => 'GD-C', 'floor' => 1, 'type' => 'lab'],
            ['code' => 'R-GURU-MM', 'name' => 'R. Guru MM', 'building' => 'GD-C', 'floor' => 1, 'type' => 'kantor'],
            ['code' => 'MM2', 'name' => 'MM2', 'building' => 'GD-C', 'floor' => 1, 'type' => 'lab'],
            ['code' => 'MM1', 'name' => 'MM1', 'building' => 'GD-C', 'floor' => 1, 'type' => 'lab'],
            ['code' => 'UKS', 'name' => 'UKS', 'building' => 'GD-C', 'floor' => 1, 'type' => 'lainnya'],
            ['code' => 'CI08', 'name' => 'CI08', 'building' => 'GD-C', 'floor' => 1, 'type' => 'kelas'],
            ['code' => 'CI07', 'name' => 'CI07', 'building' => 'GD-C', 'floor' => 1, 'type' => 'kelas'],
            ['code' => 'R-WKS-1', 'name' => 'R. WKS 1 / Sekretariat', 'building' => 'GD-C', 'floor' => 1, 'type' => 'kantor'],
            ['code' => 'CI04', 'name' => 'CI04', 'building' => 'GD-C', 'floor' => 1, 'type' => 'kelas'],
            ['code' => 'CII08', 'name' => 'CII08', 'building' => 'GD-C', 'floor' => 2, 'type' => 'kelas'],
            ['code' => 'CII07', 'name' => 'CII07', 'building' => 'GD-C', 'floor' => 2, 'type' => 'kelas'],
            ['code' => 'CII06', 'name' => 'CII06', 'building' => 'GD-C', 'floor' => 2, 'type' => 'kelas'],
            ['code' => 'CII05', 'name' => 'CII05', 'building' => 'GD-C', 'floor' => 2, 'type' => 'kelas'],
            ['code' => 'R-ROHANI', 'name' => 'R. Rohani', 'building' => 'GD-C', 'floor' => 2, 'type' => 'lainnya'],
            ['code' => 'CII03', 'name' => 'CII03', 'building' => 'GD-C', 'floor' => 2, 'type' => 'kelas'],
            ['code' => 'CII02', 'name' => 'CII02', 'building' => 'GD-C', 'floor' => 2, 'type' => 'kelas'],
            // Gedung A & Area Umum
            ['code' => 'KANTIN', 'name' => 'KANTIN', 'building' => 'GD-A', 'floor' => 1, 'type' => 'lainnya'],
            ['code' => 'R-GURU-BDP', 'name' => 'R. Guru BDP', 'building' => 'GD-A', 'floor' => 1, 'type' => 'kantor'],
            ['code' => 'AII01', 'name' => 'AII01', 'building' => 'GD-A', 'floor' => 2, 'type' => 'kelas'],
            ['code' => 'AII02', 'name' => 'AII02', 'building' => 'GD-A', 'floor' => 2, 'type' => 'kelas'],
            ['code' => 'LAB-BHS', 'name' => 'Lab Bahasa', 'building' => 'GD-A', 'floor' => 1, 'type' => 'lab'],
            ['code' => 'R-POKJA', 'name' => 'Ruang POKJA', 'building' => 'GD-A', 'floor' => 1, 'type' => 'kantor'],
            ['code' => 'L2-ICT', 'name' => 'L.2 R. ICT', 'building' => 'GD-A', 'floor' => 2, 'type' => 'lab'],
            ['code' => 'R-PROD-TKJ', 'name' => 'R. Prod TKJ', 'building' => 'GD-A', 'floor' => 1, 'type' => 'bengkel'],
            ['code' => 'AII10', 'name' => 'AII10', 'building' => 'GD-A', 'floor' => 2, 'type' => 'kelas'],
            ['code' => 'LOBI-TRANSIT', 'name' => 'Lobi & R. Transit', 'building' => 'GD-A', 'floor' => 1, 'type' => 'lainnya'],
            ['code' => 'R-KS-TU', 'name' => 'R. KS & R. TU', 'building' => 'GD-A', 'floor' => 1, 'type' => 'kantor'],
            ['code' => 'L2-TECHNOPARK', 'name' => 'L2. Technopark', 'building' => 'GD-A', 'floor' => 2, 'type' => 'lab'],
            ['code' => 'R-BK', 'name' => 'R. BK', 'building' => 'GD-A', 'floor' => 1, 'type' => 'kantor'],
            ['code' => 'R-LSP', 'name' => 'R. LSP', 'building' => 'GD-A', 'floor' => 1, 'type' => 'kantor'],
            ['code' => 'R-BKK', 'name' => 'R. BKK', 'building' => 'GD-A', 'floor' => 1, 'type' => 'kantor'],
            ['code' => 'L2-WORKSHOP', 'name' => 'L.2 R. Workshop', 'building' => 'GD-A', 'floor' => 2, 'type' => 'bengkel'],
            ['code' => 'LAP-BOLA', 'name' => 'Lapangan Sepak Bola', 'building' => 'GD-E', 'floor' => 1, 'type' => 'lainnya'],
            ['code' => 'TAMAN-SMK', 'name' => 'Taman SMKN 1 Purwokerto', 'building' => 'GD-C', 'floor' => 1, 'type' => 'lainnya'],
            ['code' => 'MASJID-SMK', 'name' => 'Masjid Raya SMK', 'building' => 'GD-C', 'floor' => 1, 'type' => 'lainnya'],
            ['code' => 'LAP-BASKET', 'name' => 'Lapangan Basket', 'building' => 'GD-A', 'floor' => 1, 'type' => 'lainnya'],
        ];

        $createdRooms = 0;

        DB::transaction(function () use ($blueprintBuildings, $blueprintRooms, &$buildingsByCode, &$createdBuildings, &$createdRooms): void {
            activity()->withoutLogs(function () use ($blueprintBuildings, $blueprintRooms, &$buildingsByCode, &$createdBuildings, &$createdRooms): void {
                $existingBuildings = Building::withTrashed()
                    ->whereIn('code', array_column($blueprintBuildings, 'code'))
                    ->get()
                    ->keyBy('code');

                foreach ($blueprintBuildings as $bData) {
                    $existing = $existingBuildings->get($bData['code']);
                    if ($existing) {
                        if ($existing->trashed()) {
                            $existing->restore();
                        }
                        if (! $existing->is_active) {
                            $existing->update(['is_active' => true]);
                        }
                        $buildingsByCode[$bData['code']] = $existing;
                    } else {
                        $buildingsByCode[$bData['code']] = Building::query()->create($bData + ['is_active' => true]);
                        $createdBuildings++;
                    }
                }

                $activeRooms = Room::query()
                    ->where('is_active', true)
                    ->get(['code', 'name']);
                $activeCodes = array_flip($activeRooms->pluck('code')->map(fn ($v) => Str::upper((string) $v))->all());
                $activeNames = array_flip($activeRooms->pluck('name')->map(fn ($v) => Str::upper((string) $v))->all());

                $trashedByCode = Room::onlyTrashed()
                    ->whereIn('code', array_column($blueprintRooms, 'code'))
                    ->get()
                    ->keyBy(fn (Room $r): string => Str::upper($r->code));

                $now = now();
                $toInsert = [];

                foreach ($blueprintRooms as $rData) {
                    $codeKey = Str::upper($rData['code']);
                    $nameKey = Str::upper($rData['name']);

                    if (isset($activeCodes[$codeKey]) || isset($activeNames[$nameKey])) {
                        continue;
                    }

                    $trashed = $trashedByCode->get($codeKey);
                    if ($trashed) {
                        $trashed->restore();
                        $trashed->update([
                            'building_id' => $buildingsByCode[$rData['building']]->id,
                            'name' => $rData['name'],
                            'floor' => $rData['floor'],
                            'type' => $rData['type'],
                            'is_active' => true,
                        ]);
                        $activeCodes[$codeKey] = true;
                        $activeNames[$nameKey] = true;
                        $createdRooms++;

                        continue;
                    }

                    $toInsert[] = [
                        'building_id' => $buildingsByCode[$rData['building']]->id,
                        'code' => $rData['code'],
                        'qr_token' => (string) Str::uuid(),
                        'name' => $rData['name'],
                        'floor' => $rData['floor'],
                        'type' => $rData['type'],
                        'last_feasibility_status' => null,
                        'last_feasibility_score' => null,
                        'is_active' => true,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                    $activeCodes[$codeKey] = true;
                    $activeNames[$nameKey] = true;
                    $createdRooms++;
                }

                if ($toInsert !== []) {
                    Room::query()->insert($toInsert);
                }
            });
        });

        SimasLookup::flush();
        NotificationController::bumpCacheVersion();

        if ($createdBuildings === 0 && $createdRooms === 0) {
            return back()->with('success', 'Seluruh gedung dan ruangan standar denah sudah tersedia di database.');
        }

        activity('Master Lokasi')
            ->causedBy($request->user())
            ->event('synced')
            ->log(($request->user()?->name ?? 'Petugas')." memuat {$createdBuildings} gedung dan {$createdRooms} ruangan standar denah SMKN 1 Purwokerto");

        return back()->with('success', "Berhasil memuat {$createdBuildings} gedung dan {$createdRooms} ruangan dari denah SMKN 1 Purwokerto (status awal: Belum Dicek, 0 aset). Anda dapat mengedit atau menghapus ruangan kapan saja.");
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
        $canManageRooms = $authUser?->hasAnyRole(['waka_sarpras', 'operator_sarpras']) ?? false;
        $canOpenTicketDetail = $authUser?->hasAnyRole(['waka_sarpras', 'operator_sarpras', 'teknisi']) ?? false;
        $isPureTeknisi = ($authUser?->hasRole('teknisi') ?? false)
            && ! $canManageRooms;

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
            ->withCount([
                'assets',
                'assets as baik_assets_count' => fn ($q) => $q->where('current_condition', 'baik'),
                'assets as rusak_ringan_assets_count' => fn ($q) => $q->where('current_condition', 'rusak_ringan'),
                'assets as rusak_berat_assets_count' => fn ($q) => $q->whereIn('current_condition', ['rusak_berat', 'hilang']),
            ])
            ->get();

        $roomMapData = [];
        $teknisiTasks = collect();
        $severityRank = [
            'layak' => 1,
            'perlu_perhatian' => 2,
            'rusak_berat' => 3,
        ];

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

            $physicalStatus = in_array($room->last_feasibility_status, ['layak', 'perlu_perhatian', 'rusak_berat'], true)
                ? $room->last_feasibility_status
                : null;

            $assetStatus = null;
            if ((int) $room->assets_count > 0) {
                if ((int) $room->rusak_berat_assets_count > 0) {
                    $assetStatus = 'rusak_berat';
                } elseif ((int) $room->rusak_ringan_assets_count > 0) {
                    $assetStatus = 'perlu_perhatian';
                } else {
                    $assetStatus = 'layak';
                }
            }

            if ($physicalStatus === null && $assetStatus === null) {
                $effectiveKey = 'belum_dicek';
                $statusSource = 'Belum ada pemeriksaan ruang maupun data aset';
            } elseif ($physicalStatus !== null && $assetStatus !== null) {
                $effectiveKey = ($severityRank[$assetStatus] > $severityRank[$physicalStatus])
                    ? $assetStatus
                    : $physicalStatus;
                $statusSource = 'Berdasarkan cek fisik ruang & kondisi aset';
            } elseif ($physicalStatus !== null) {
                $effectiveKey = $physicalStatus;
                $statusSource = 'Berdasarkan hasil cek fisik ruangan';
            } else {
                $effectiveKey = $assetStatus;
                $statusSource = 'Berdasarkan kondisi aset di ruangan';
            }

            $effectiveLabel = match ($effectiveKey) {
                'layak' => 'Layak',
                'perlu_perhatian' => 'Perhatian',
                'rusak_berat' => 'Rusak Berat',
                default => 'Belum Dicek',
            };

            $payload = [
                'id' => $room->id,
                'registered' => true,
                'code' => $room->code,
                'name' => $room->name,
                'floor' => $room->floor,
                'building' => $room->building?->name ?? '-',
                'pj' => $room->picUser?->name ?? 'Belum Ditentukan',
                'assets' => (int) $room->assets_count,
                'asset_summary' => [
                    'baik' => (int) $room->baik_assets_count,
                    'rusak_ringan' => (int) $room->rusak_ringan_assets_count,
                    'rusak_berat' => (int) $room->rusak_berat_assets_count,
                ],
                'physical_status' => $room->feasibilityLabel(),
                'open_tickets' => $roomTickets->count(),
                'tickets' => $roomTickets->all(),
                'status_key' => $effectiveKey,
                'status' => $effectiveLabel,
                'status_source' => $statusSource,
                'score' => $room->last_feasibility_score !== null ? (float) $room->last_feasibility_score : null,
                'delete_url' => $canManageRooms ? route('lokasi.ruangan.destroy', $room) : null,
            ];
            $roomMapData[strtoupper($room->code)] = $payload;
            $roomMapData[strtoupper($room->name)] = $payload;
        }

        return view('pages.inventaris.denah', compact('rooms', 'roomMapData', 'isPureTeknisi', 'teknisiTasks', 'canManageRooms'));
    }
}
