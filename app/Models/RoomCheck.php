<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class RoomCheck extends Model
{
    use LogsActivity;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'monitoring_period_id',
        'room_id',
        'checked_by',
        'roof_condition',
        'wall_condition',
        'floor_condition',
        'door_window_condition',
        'electrical_condition',
        'ventilation_condition',
        'furniture_condition',
        'extra_components',
        'feasibility_score',
        'feasibility_status',
        'notes',
        'photo_path',
        'photo_paths',
        'checked_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'extra_components' => 'array',
            'photo_paths' => 'array',
            'feasibility_score' => 'decimal:2',
            'checked_at' => 'datetime',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('Monitoring Kondisi')
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function monitoringPeriod(): BelongsTo
    {
        return $this->belongsTo(MonitoringPeriod::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function checker(): BelongsTo
    {
        return $this->belongsTo(User::class, 'checked_by');
    }
}
