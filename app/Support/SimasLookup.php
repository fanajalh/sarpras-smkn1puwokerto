<?php

namespace App\Support;

use App\Models\Asset;
use App\Models\Category;
use App\Models\Department;
use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;

/**
 * Centralized slim lookup queries for dropdowns & shared master data.
 * Reduces repeated Eloquent hydration and memory pressure on 1 GB servers.
 */
class SimasLookup
{
    public static function activeRooms(bool $withBuilding = false, bool $withAssetCount = false): Collection
    {
        $query = Room::query()
            ->where('is_active', true)
            ->select(['id', 'code', 'name', 'floor', 'building_id', 'department_id']);

        if ($withBuilding) {
            $query->with('building:id,code,name');
        }
        if ($withAssetCount) {
            $query->withCount('assets');
        }

        return $query->orderBy('name')->get();
    }

    public static function activeCategories(): Collection
    {
        return Cache::remember('simas.lookup.categories', 300, fn (): Collection => Category::query()
            ->where('is_active', true)
            ->select(['id', 'code', 'name'])
            ->orderBy('name')
            ->get());
    }

    public static function activeDepartments(): Collection
    {
        return Cache::remember('simas.lookup.departments', 300, fn (): Collection => Department::query()
            ->where('is_active', true)
            ->select(['id', 'code', 'name'])
            ->orderBy('name')
            ->get());
    }

    public static function activeUsers(): Collection
    {
        return Cache::remember('simas.lookup.users', 120, fn (): Collection => User::query()
            ->where('is_active', true)
            ->select(['id', 'name', 'email', 'department_id'])
            ->orderBy('name')
            ->get());
    }

    public static function activeTechnicians(): Collection
    {
        return Cache::remember('simas.lookup.technicians', 120, fn (): Collection => User::role('teknisi')
            ->where('is_active', true)
            ->select(['id', 'name'])
            ->orderBy('name')
            ->get());
    }

    public static function assetOptions(): Collection
    {
        return Asset::query()
            ->with('room:id,name')
            ->select(['id', 'inventory_code', 'name', 'room_id'])
            ->orderBy('inventory_code')
            ->get();
    }

    public static function damagedAssetOptions(): Collection
    {
        return Asset::query()
            ->whereIn('current_condition', ['rusak_ringan', 'rusak_berat'])
            ->select(['id', 'inventory_code', 'name', 'room_id'])
            ->orderBy('inventory_code')
            ->get();
    }

    public static function flush(): void
    {
        Cache::forget('simas.lookup.categories');
        Cache::forget('simas.lookup.departments');
        Cache::forget('simas.lookup.users');
        Cache::forget('simas.lookup.technicians');
    }
}

