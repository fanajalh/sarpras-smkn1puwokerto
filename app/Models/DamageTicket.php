<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class DamageTicket extends Model
{
    use LogsActivity, SoftDeletes;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'ticket_number',
        'reporter_id',
        'reporter_name',
        'reporter_unit',
        'reporter_phone',
        'room_id',
        'asset_id',
        'title',
        'description',
        'urgency',
        'status',
        'verified_by',
        'verified_at',
        'rejected_by',
        'rejected_at',
        'rejection_reason',
        'reported_at',
        'completed_at',
    ];

    protected static function booted(): void
    {
        static::creating(function (DamageTicket $ticket): void {
            if (empty($ticket->ticket_number)) {
                $nextId = (static::withTrashed()->max('id') ?? 0) + 1;
                $ticket->ticket_number = 'TKT_'.str_pad((string) $nextId, 6, '0', STR_PAD_LEFT);
            }
            if (empty($ticket->reported_at)) {
                $ticket->reported_at = now();
            }
        });
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'verified_at' => 'datetime',
            'rejected_at' => 'datetime',
            'reported_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('Tiket Perbaikan')
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function rejector(): BelongsTo
    {
        return $this->belongsTo(User::class, 'rejected_by');
    }

    public function photos(): HasMany
    {
        return $this->hasMany(DamageTicketPhoto::class);
    }

    public function logs(): HasMany
    {
        return $this->hasMany(DamageTicketLog::class)->latest('logged_at');
    }

    public function maintenanceTask(): HasOne
    {
        return $this->hasOne(MaintenanceTask::class);
    }

    public function urgencyLabel(): string
    {
        return match ($this->urgency) {
            'darurat' => 'Darurat',
            'tinggi' => 'Tinggi',
            'sedang' => 'Sedang',
            default => 'Rendah',
        };
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'dilaporkan' => 'Dilaporkan',
            'diverifikasi' => 'Diverifikasi',
            'dalam_perbaikan' => 'Dalam Perbaikan',
            'selesai' => 'Selesai',
            'ditolak' => 'Ditolak',
            default => ucfirst((string) $this->status),
        };
    }

    public function reporterDisplayName(): string
    {
        $name = $this->reporter?->name ?: ($this->reporter_name ?: 'Warga Sekolah');

        if (! empty($this->reporter_unit)) {
            return $name.' ('.$this->reporter_unit.')';
        }

        return $name;
    }
}
