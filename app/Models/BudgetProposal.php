<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class BudgetProposal extends Model
{
    use LogsActivity, SoftDeletes;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'proposal_number',
        'fiscal_year',
        'proposal_type',
        'department_id',
        'proposer_id',
        'room_id',
        'asset_id',
        'title',
        'description',
        'volume',
        'unit',
        'estimated_unit_cost',
        'estimated_total_cost',
        'planned_funding_source',
        'priority',
        'status',
        'approved_amount',
        'revision_notes',
        'reviewed_by',
        'reviewed_at',
        'approved_by',
        'approved_at',
        'realized_at',
    ];

    protected static function booted(): void
    {
        static::creating(function (BudgetProposal $proposal): void {
            if (empty($proposal->fiscal_year)) {
                $proposal->fiscal_year = (int) date('Y');
            }
            if (empty($proposal->proposal_number)) {
                $nextId = (static::withTrashed()->max('id') ?? 0) + 1;
                $proposal->proposal_number = 'USL-'.$proposal->fiscal_year.'-'.str_pad((string) $nextId, 2, '0', STR_PAD_LEFT);
            }
        });
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'fiscal_year' => 'integer',
            'volume' => 'decimal:2',
            'estimated_unit_cost' => 'decimal:2',
            'estimated_total_cost' => 'decimal:2',
            'approved_amount' => 'decimal:2',
            'reviewed_at' => 'datetime',
            'approved_at' => 'datetime',
            'realized_at' => 'datetime',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('Usulan Anggaran')
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function proposer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'proposer_id');
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function typeLabel(): string
    {
        return match ($this->proposal_type) {
            'pengadaan_baru' => 'Pengadaan Baru',
            'rehabilitasi_ruang' => 'Rehabilitasi',
            'penggantian_aset' => 'Penggantian Aset',
            default => ucfirst((string) $this->proposal_type),
        };
    }

    public function priorityLabel(): string
    {
        return match ($this->priority) {
            'P1' => 'P1 - Mendesak',
            'P2' => 'P2 - Penting',
            default => 'P3 - Penunjang',
        };
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'diajukan' => 'Diajukan',
            'direview' => 'Direview',
            'disetujui' => 'Disetujui',
            'ditolak' => 'Ditolak',
            'direalisasikan' => 'Direalisasikan',
            default => ucfirst((string) $this->status),
        };
    }
}
