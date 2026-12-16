<?php

namespace App\Support;

use App\Models\Asset;
use App\Models\Building;
use App\Models\Category;
use App\Models\Department;
use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Centralized slim lookup queries for dropdowns & shared master data.
 * Stores only plain arrays in cache so Laravel's serializable_classes=false stays intact.
 */
class SimasLookup
{
    private const CACHE_KEYS = [
        'categories' => 'simas.lookup.categories',
        'departments' => 'simas.lookup.departments',
        'users' => 'simas.lookup.users',
        'technicians' => 'simas.lookup.technicians',
        'rooms' => 'simas.lookup.rooms',
        'room_asset_counts' => 'simas.lookup.room_asset_counts',
        'asset_options' => 'simas.lookup.asset_options',
        'damaged_asset_options' => 'simas.lookup.damaged_asset_options',
        'procurement_years' => 'simas.lookup.procurement_years',
    ];

    /** @var array<int, array<string, mixed>> */
    private static array $requestMemo = [];

    public static function activeRooms(bool $withBuilding = false, bool $withAssetCount = false): Collection
    {
        $rows = self::rememberArray(self::CACHE_KEYS['rooms'], 180, function (): array {
            return DB::table('rooms')
                ->leftJoin('buildings', 'buildings.id', '=', 'rooms.building_id')
                ->where('rooms.is_active', true)
                ->whereNull('rooms.deleted_at')
                ->orderBy('rooms.name')
                ->get([
                    'rooms.id',
                    'rooms.code',
                    'rooms.name',
                    'rooms.floor',
                    'rooms.building_id',
                    'rooms.department_id',
                    'buildings.code as building_code',
                    'buildings.name as building_name',
                ])
                ->map(fn (object $row): array => (array) $row)
                ->all();
        });

        $assetCounts = $withAssetCount
            ? self::rememberArray(self::CACHE_KEYS['room_asset_counts'], 120, function (): array {
                return DB::table('assets')
                    ->whereNull('deleted_at')
                    ->whereNotNull('room_id')
                    ->selectRaw('room_id, COUNT(*) as total')
                    ->groupBy('room_id')
                    ->pluck('total', 'room_id')
                    ->map(fn ($count): int => (int) $count)
                    ->all();
            })
            : [];

        $models = [];
        foreach ($rows as $row) {
            $room = new Room;
            $room->setRawAttributes([
                'id' => $row['id'],
                'code' => $row['code'],
                'name' => $row['name'],
                'floor' => $row['floor'],
                'building_id' => $row['building_id'],
                'department_id' => $row['department_id'],
            ], true);
            $room->exists = true;

            if ($withBuilding) {
                if (! empty($row['building_id']) && $row['building_name'] !== null) {
                    $building = new Building;
                    $building->setRawAttributes([
                        'id' => $row['building_id'],
                        'code' => $row['building_code'],
                        'name' => $row['building_name'],
                    ], true);
                    $building->exists = true;
                    $room->setRelation('building', $building);
                } else {
                    $room->setRelation('building', null);
                }
            }

            if ($withAssetCount) {
                $room->setAttribute('assets_count', (int) ($assetCounts[$row['id']] ?? 0));
            }

            $models[] = $room;
        }

        return new Collection($models);
    }

    public static function activeCategories(): Collection
    {
        return self::rememberHydrated(
            self::CACHE_KEYS['categories'],
            300,
            Category::class,
            fn () => Category::query()
                ->where('is_active', true)
                ->select(['id', 'code', 'name'])
                ->orderBy('name')
        );
    }

    public static function activeDepartments(): Collection
    {
        return self::rememberHydrated(
            self::CACHE_KEYS['departments'],
            300,
            Department::class,
            fn () => Department::query()
                ->where('is_active', true)
                ->select(['id', 'code', 'name'])
                ->orderBy('name')
        );
    }

    public static function activeUsers(): Collection
    {
        return self::rememberHydrated(
            self::CACHE_KEYS['users'],
            120,
            User::class,
            fn () => User::query()
                ->where('is_active', true)
                ->select(['id', 'name', 'email', 'department_id'])
                ->orderBy('name')
        );
    }

    public static function activeTechnicians(): Collection
    {
        return self::rememberHydrated(
            self::CACHE_KEYS['technicians'],
            120,
            User::class,
            fn () => User::role('teknisi')
                ->where('is_active', true)
                ->select(['id', 'name'])
                ->orderBy('name')
        );
    }

    public static function assetOptions(): Collection
    {
        $rows = self::rememberArray(self::CACHE_KEYS['asset_options'], 120, function (): array {
            return DB::table('assets')
                ->leftJoin('rooms', 'rooms.id', '=', 'assets.room_id')
                ->whereNull('assets.deleted_at')
                ->orderBy('assets.inventory_code')
                ->get([
                    'assets.id',
                    'assets.inventory_code',
                    'assets.name',
                    'assets.room_id',
                    'rooms.name as room_name',
                ])
                ->map(fn (object $row): array => (array) $row)
                ->all();
        });

        $models = [];
        foreach ($rows as $row) {
            $asset = new Asset;
            $asset->setRawAttributes([
                'id' => $row['id'],
                'inventory_code' => $row['inventory_code'],
                'name' => $row['name'],
                'room_id' => $row['room_id'],
            ], true);
            $asset->exists = true;

            if (! empty($row['room_id']) && $row['room_name'] !== null) {
                $room = new Room;
                $room->setRawAttributes([
                    'id' => $row['room_id'],
                    'name' => $row['room_name'],
                ], true);
                $room->exists = true;
                $asset->setRelation('room', $room);
            } else {
                $asset->setRelation('room', null);
            }

            $models[] = $asset;
        }

        return new Collection($models);
    }

    public static function damagedAssetOptions(): Collection
    {
        return self::rememberHydrated(
            self::CACHE_KEYS['damaged_asset_options'],
            120,
            Asset::class,
            fn () => Asset::query()
                ->whereIn('current_condition', ['rusak_ringan', 'rusak_berat'])
                ->select(['id', 'inventory_code', 'name', 'room_id'])
                ->orderBy('inventory_code')
        );
    }

    /**
     * @return list<int>
     */
    public static function procurementYears(): array
    {
        return self::rememberArray(self::CACHE_KEYS['procurement_years'], 300, function (): array {
            $years = Asset::query()
                ->selectRaw('DISTINCT procurement_year')
                ->whereNotNull('procurement_year')
                ->orderByDesc('procurement_year')
                ->pluck('procurement_year')
                ->map(fn ($year): int => (int) $year)
                ->all();

            return $years !== [] ? $years : [(int) date('Y')];
        });
    }

    public static function flushAssets(): void
    {
        $assetKeys = [
            self::CACHE_KEYS['room_asset_counts'],
            self::CACHE_KEYS['asset_options'],
            self::CACHE_KEYS['damaged_asset_options'],
            self::CACHE_KEYS['procurement_years'],
        ];

        $appId = spl_object_id(app());
        foreach ($assetKeys as $key) {
            Cache::forget($key);
            unset(self::$requestMemo[$appId][$key]);
        }
    }

    public static function flush(): void
    {
        $appId = spl_object_id(app());
        foreach (self::CACHE_KEYS as $key) {
            Cache::forget($key);
            unset(self::$requestMemo[$appId][$key]);
        }
    }

    /**
     * @return array<int|string, mixed>
     */
    private static function rememberArray(string $key, int $ttl, callable $resolver): array
    {
        $appId = spl_object_id(app());

        if (isset(self::$requestMemo[$appId][$key])) {
            return self::$requestMemo[$appId][$key];
        }

        $data = Cache::remember($key, $ttl, $resolver);

        if (count(self::$requestMemo) > 2) {
            self::$requestMemo = [];
        }

        return self::$requestMemo[$appId][$key] = is_array($data) ? $data : [];
    }

    /**
     * Cache raw query rows as plain arrays so Laravel's serializable_classes=false stays intact.
     *
     * @param  class-string<\Illuminate\Database\Eloquent\Model>  $modelClass
     */
    private static function rememberHydrated(string $key, int $ttl, string $modelClass, callable $queryBuilder): Collection
    {
        $rows = self::rememberArray($key, $ttl, function () use ($queryBuilder): array {
            return $queryBuilder()
                ->toBase()
                ->get()
                ->map(fn (object $row): array => (array) $row)
                ->all();
        });

        return $modelClass::hydrate($rows);
    }
}
