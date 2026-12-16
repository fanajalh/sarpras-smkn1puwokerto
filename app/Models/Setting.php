<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    private const CACHE_KEY = 'simas.settings.all';

    /** @var array<int, array<string, ?string>> */
    private static array $requestCache = [];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'group',
        'key',
        'value',
        'type',
        'label',
    ];

    public static function getValue(string $key, mixed $default = null): mixed
    {
        $appId = spl_object_id(app());
        if (! isset(self::$requestCache[$appId])) {
            if (count(self::$requestCache) > 2) {
                self::$requestCache = [];
            }

            $cached = Cache::remember(self::CACHE_KEY, 300, function (): array {
                return static::query()->pluck('value', 'key')->all();
            });
            self::$requestCache[$appId] = is_array($cached) ? $cached : [];
        }

        return self::$requestCache[$appId][$key] ?? $default;
    }

    public static function setValue(string $key, mixed $value, string $group = 'general', string $type = 'string', ?string $label = null): self
    {
        $record = static::query()->updateOrCreate(
            ['key' => $key],
            [
                'group' => $group,
                'value' => is_array($value) ? json_encode($value) : (string) $value,
                'type' => $type,
                'label' => $label,
            ],
        );

        self::flushCache();

        return $record;
    }

    public static function flushCache(): void
    {
        unset(self::$requestCache[spl_object_id(app())]);
        Cache::forget(self::CACHE_KEY);
    }
}
