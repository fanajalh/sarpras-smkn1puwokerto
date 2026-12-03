<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    private const CACHE_KEY = 'simas.settings.all';

    /** @var array<string, ?string>|null */
    private static ?array $requestCache = null;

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
        if (self::$requestCache === null) {
            self::$requestCache = Cache::remember(self::CACHE_KEY, 300, function (): array {
                return static::query()->pluck('value', 'key')->all();
            });
        }

        return self::$requestCache[$key] ?? $default;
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
        self::$requestCache = null;
        Cache::forget(self::CACHE_KEY);
    }
}
