<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetCheck;
use App\Models\MonitoringPeriod;
use App\Models\Room;
use App\Models\RoomCheck;
use App\Support\SimasLookup;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MonitoringController extends Controller
{
    public function index(Request $request): View
    {
        $activePeriod = MonitoringPeriod::query()
            ->where('status', 'aktif')
            ->latest('start_date')
            ->first()
            ?? MonitoringPeriod::query()->latest('start_date')->first();

        $rooms = Room::query()
            ->where('is_active', true)
            ->with([
                'building',
                'roomChecks' => fn ($q) => $q->with('checker:id,name')->latest('checked_at'),
            ])
            ->orderBy('name')
            ->get();

        $assetChecksByRoom = $activePeriod
            ? AssetCheck::query()
                ->where('monitoring_period_id', $activePeriod->id)
                ->with(['asset:id,inventory_code,name', 'checker:id,name'])
                ->latest('checked_at')
                ->get()
                ->groupBy('room_id')
            : collect();

        $totalRooms = $rooms->count();
        $checkedRoomsCount = $activePeriod
            ? RoomCheck::query()->where('monitoring_period_id', $activePeriod->id)->count()
            : 0;
        $progressPercent = $totalRooms > 0 ? (int) round(($checkedRoomsCount / $totalRooms) * 100) : 0;

        if ($activePeriod) {
            $assetCheckStats = AssetCheck::query()
                ->where('monitoring_period_id', $activePeriod->id)
                ->selectRaw("
                    SUM(CASE WHEN `condition` = 'baik' THEN 1 ELSE 0 END) as tetap_baik,
                    SUM(CASE WHEN is_degraded = 1 AND `condition` != 'hilang' THEN 1 ELSE 0 END) as turun_kondisi
                ")
                ->first();
            $tetapBaikCount = (int) ($assetCheckStats?->tetap_baik ?? 0);
            $turunKondisiCount = (int) ($assetCheckStats?->turun_kondisi ?? 0);
        } else {
            $assetCondStats = Asset::query()
                ->selectRaw("
                    SUM(CASE WHEN current_condition = 'baik' THEN 1 ELSE 0 END) as tetap_baik,
                    SUM(CASE WHEN current_condition IN ('rusak_ringan', 'rusak_berat') THEN 1 ELSE 0 END) as turun_kondisi
                ")
                ->first();
            $tetapBaikCount = (int) ($assetCondStats?->tetap_baik ?? 0);
            $turunKondisiCount = (int) ($assetCondStats?->turun_kondisi ?? 0);
        }
        $hilangAfkirCount = Asset::query()->where(function ($q): void {
            $q->where('current_condition', 'hilang')->orWhere('status', 'afkir');
        })->count();

        $assets = SimasLookup::assetOptions();

        return view('pages.inventaris.monitoring', compact(
            'activePeriod',
            'rooms',
            'totalRooms',
            'checkedRoomsCount',
            'progressPercent',
            'tetapBaikCount',
            'turunKondisiCount',
            'hilangAfkirCount',
            'assets',
            'assetChecksByRoom',
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'room_id' => ['required', Rule::exists('rooms', 'id')->where('is_active', true)],
            'check_target' => ['required', 'in:room,asset'],
            'asset_id' => ['nullable', 'exists:assets,id'],
            'result_status' => ['required', 'in:layak,perhatian,rusak_berat'],
            'feasibility_score' => ['required', 'integer', 'min:0', 'max:100'],
            'roof_condition' => ['nullable', 'in:baik,rusak_ringan,rusak_berat'],
            'wall_condition' => ['nullable', 'in:baik,rusak_ringan,rusak_berat'],
            'floor_condition' => ['nullable', 'in:baik,rusak_ringan,rusak_berat'],
            'door_window_condition' => ['nullable', 'in:baik,rusak_ringan,rusak_berat'],
            'electrical_condition' => ['nullable', 'in:baik,rusak_ringan,rusak_berat'],
            'ventilation_condition' => ['nullable', 'in:baik,rusak_ringan,rusak_berat'],
            'furniture_condition' => ['nullable', 'in:baik,rusak_ringan,rusak_berat'],
            'extra_components' => ['nullable', 'array', 'max:20'],
            'extra_components.*.name' => ['required', 'string', 'max:80'],
            'extra_components.*.condition' => ['required', 'in:baik,rusak_ringan,rusak_berat'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,jfif,png,webp,gif', 'mimetypes:image/jpeg,image/png,image/webp,image/gif', 'max:4096'],
            'photos' => ['nullable', 'array', 'max:5'],
            'photos.*' => ['image', 'mimes:jpg,jpeg,jfif,png,webp,gif', 'mimetypes:image/jpeg,image/png,image/webp,image/gif', 'max:4096'],
        ], [
            'photos.*.uploaded' => 'Foto gagal diunggah. Pastikan ukuran tiap foto maksimal 4MB.',
            'photos.*.image' => 'Lampiran harus berupa file gambar yang valid.',
            'photos.*.mimes' => 'Format foto harus JPG, PNG, WebP, atau GIF.',
            'photos.*.max' => 'Ukuran tiap foto maksimal 4MB.',
        ]);

        $period = MonitoringPeriod::query()->where('status', 'aktif')->latest('start_date')->first();

        if (! $period) {
            $period = MonitoringPeriod::query()->create([
                'name' => 'Periode Monitoring '.date('Y'),
                'academic_year' => date('Y').'/'.((int) date('Y') + 1),
                'period_type' => 'semester',
                'start_date' => now()->startOfMonth(),
                'end_date' => now()->addMonths(5)->endOfMonth(),
                'status' => 'aktif',
                'created_by' => $request->user()?->id,
            ]);
        }

        $photoPaths = [];
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $file) {
                $photoPaths[] = $file->store('monitoring-photos', 'public');
            }
        } elseif ($request->hasFile('photo')) {
            $photoPaths[] = $request->file('photo')->store('monitoring-photos', 'public');
        }
        $photoPath = $photoPaths[0] ?? null;

        $extraComponents = collect($validated['extra_components'] ?? [])
            ->map(fn (array $item): array => [
                'name' => trim($item['name']),
                'condition' => $item['condition'],
            ])
            ->filter(fn (array $item): bool => $item['name'] !== '')
            ->values()
            ->all();

        DB::transaction(function () use ($validated, $period, $photoPath, $photoPaths, $extraComponents, $request): void {
            if ($validated['check_target'] === 'asset' && ! empty($validated['asset_id'])) {
                $asset = Asset::query()->findOrFail($validated['asset_id']);
                $newCondition = match ($validated['result_status']) {
                    'layak' => 'baik',
                    'perhatian' => 'rusak_ringan',
                    default => 'rusak_berat',
                };

                $rank = ['baik' => 1, 'rusak_ringan' => 2, 'rusak_berat' => 3, 'hilang' => 4];
                $isDegraded = ($rank[$newCondition] ?? 1) > ($rank[$asset->current_condition] ?? 1);

                $existingCheck = AssetCheck::query()
                    ->where('monitoring_period_id', $period->id)
                    ->where('asset_id', $asset->id)
                    ->first();

                $finalPaths = count($photoPaths) > 0
                    ? $photoPaths
                    : ($existingCheck?->photo_paths ?? ($existingCheck?->photo_path ? [$existingCheck->photo_path] : []));

                AssetCheck::query()->updateOrCreate(
                    ['monitoring_period_id' => $period->id, 'asset_id' => $asset->id],
                    [
                        'room_id' => $asset->room_id,
                        'checked_by' => $request->user()?->id,
                        'previous_condition' => $asset->current_condition,
                        'condition' => $newCondition,
                        'is_degraded' => $isDegraded,
                        'notes' => $validated['notes'] ?? null,
                        'photo_path' => $finalPaths[0] ?? null,
                        'photo_paths' => $finalPaths ?: null,
                        'checked_at' => now(),
                    ],
                );

                $asset->update(['current_condition' => $newCondition]);

                return;
            }

            $room = Room::query()->findOrFail($validated['room_id']);
            $feasibilityStatus = match ($validated['result_status']) {
                'layak' => 'layak',
                'perhatian' => 'perlu_perhatian',
                default => 'rusak_berat',
            };
            $componentCond = match ($validated['result_status']) {
                'layak' => 'baik',
                'perhatian' => 'rusak_ringan',
                default => 'rusak_berat',
            };

            $existingRoomCheck = RoomCheck::query()
                ->where('monitoring_period_id', $period->id)
                ->where('room_id', $room->id)
                ->first();

            $finalRoomPaths = count($photoPaths) > 0
                ? $photoPaths
                : ($existingRoomCheck?->photo_paths ?? ($existingRoomCheck?->photo_path ? [$existingRoomCheck->photo_path] : []));

            RoomCheck::query()->updateOrCreate(
                ['monitoring_period_id' => $period->id, 'room_id' => $room->id],
                [
                    'checked_by' => $request->user()?->id,
                    'roof_condition' => $validated['roof_condition'] ?? $componentCond,
                    'wall_condition' => $validated['wall_condition'] ?? $componentCond,
                    'floor_condition' => $validated['floor_condition'] ?? $componentCond,
                    'door_window_condition' => $validated['door_window_condition'] ?? $componentCond,
                    'electrical_condition' => $validated['electrical_condition'] ?? $componentCond,
                    'ventilation_condition' => $validated['ventilation_condition'] ?? $componentCond,
                    'furniture_condition' => $validated['furniture_condition'] ?? $componentCond,
                    'extra_components' => $extraComponents ?: null,
                    'feasibility_score' => $validated['feasibility_score'],
                    'feasibility_status' => $feasibilityStatus,
                    'notes' => $validated['notes'] ?? null,
                    'photo_path' => $finalRoomPaths[0] ?? null,
                    'photo_paths' => $finalRoomPaths ?: null,
                    'checked_at' => now(),
                ],
            );

            $room->update([
                'last_feasibility_score' => $validated['feasibility_score'],
                'last_feasibility_status' => $feasibilityStatus,
            ]);
        });

        SimasLookup::flushAssets();
        NotificationController::bumpCacheVersion();

        return redirect()->route('monitoring.index')->with('success', 'Hasil pemeriksaan monitoring berhasil disimpan.');
    }
}
