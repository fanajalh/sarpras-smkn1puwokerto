<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class MaintenanceTask extends Model
{
    use LogsActivity, SoftDeletes;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'damage_ticket_id',
        'assigned_by',
        'assignee_type',
        'technician_id',
        'vendor_name',
        'vendor_contact',
        'work_instructions',
        'due_date',
        'status',
        'progress_percent',
        'action_notes',
        'after_photo_path',
        'final_condition',
        'total_cost',
        'assigned_at',
        'started_at',
        'completed_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'due_date' => 'date',
            'progress_percent' => 'integer',
            'total_cost' => 'decimal:2',
            'assigned_at' => 'datetime',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('Pemeliharaan')
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function damageTicket(): BelongsTo
    {
        return $this->belongsTo(DamageTicket::class);
    }

    public function assigner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    public function technician(): BelongsTo
    {
        return $this->belongsTo(User::class, 'technician_id');
    }

    public function costs(): HasMany
    {
        return $this->hasMany(MaintenanceCost::class);
    }

    public function assigneeDisplayName(): string
    {
        if ($this->assignee_type === 'vendor') {
            return $this->vendor_name ?: 'Vendor Eksternal';
        }

        return $this->technician?->name ?? 'Teknisi Internal';
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'ditugaskan' => 'Menunggu',
            'dikerjakan' => 'Dalam Perbaikan',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
            default => ucfirst((string) $this->status),
        };
    }
}
