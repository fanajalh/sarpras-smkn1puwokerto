<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Room extends Model
{
    use LogsActivity, SoftDeletes;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'building_id',
        'department_id',
        'pic_user_id',
        'code',
        'qr_token',
        'name',
        'floor',
        'type',
        'area_sqm',
        'capacity',
        'last_feasibility_score',
        'last_feasibility_status',
        'description',
        'is_active',
    ];

    protected static function booted(): void
    {
        static::creating(function (Room $room): void {
            if (empty($room->qr_token)) {
                $room->qr_token = (string) Str::uuid();
            }
        });
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'floor' => 'integer',
            'area_sqm' => 'decimal:2',
            'capacity' => 'integer',
            'last_feasibility_score' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('Master Lokasi')
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function building(): BelongsTo
    {
        return $this->belongsTo(Building::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function picUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pic_user_id');
    }

    public function assets(): HasMany
    {
        return $this->hasMany(Asset::class);
    }

    public function roomChecks(): HasMany
    {
        return $this->hasMany(RoomCheck::class);
    }

    public function damageTickets(): HasMany
    {
        return $this->hasMany(DamageTicket::class);
    }

    public function typeLabel(): string
    {
        return match ($this->type) {
            'kelas' => 'Ruang Kelas',
            'lab' => 'Laboratorium',
            'bengkel' => 'Bengkel SMK',
            'kantor' => 'Kantor / TU',
            'gudang' => 'Gudang',
            default => 'Lainnya',
        };
    }

    public function feasibilityLabel(): string
    {
        return match ($this->last_feasibility_status) {
            'layak' => 'Layak',
            'perlu_perhatian' => 'Perhatian',
            'rusak_berat' => 'Rusak Berat',
            default => 'Belum Dicek',
        };
    }
}
