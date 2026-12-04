<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Asset extends Model
{
    use LogsActivity, SoftDeletes;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'inventory_code',
        'batch_code',
        'qr_token',
        'name',
        'category_id',
        'room_id',
        'department_id',
        'brand',
        'serial_number',
        'funding_source',
        'procurement_year',
        'acquisition_cost',
        'initial_condition',
        'current_condition',
        'status',
        'photo_path',
        'photo_paths',
        'specifications',
        'notes',
        'created_by',
    ];

    protected static function booted(): void
    {
        static::creating(function (Asset $asset): void {
            if (empty($asset->qr_token)) {
                $asset->qr_token = (string) Str::uuid();
            }
            if (empty($asset->inventory_code)) {
                $prefix = Setting::getValue('asset_code_prefix', 'AST-SMK1-');
                $nextNumber = (static::withTrashed()->max('id') ?? 0) + 1;
                $asset->inventory_code = $prefix.str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
            }
            if (empty($asset->current_condition)) {
                $asset->current_condition = $asset->initial_condition ?? 'baik';
            }
        });
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'procurement_year' => 'integer',
            'acquisition_cost' => 'decimal:2',
            'photo_paths' => 'array',
        ];
    }

    /**
     * @return list<string>
     */
    public function allPhotoPaths(): array
    {
        $paths = is_array($this->photo_paths) ? $this->photo_paths : [];
        if ($this->photo_path && ! in_array($this->photo_path, $paths, true)) {
            array_unshift($paths, $this->photo_path);
        }

        return array_values(array_filter($paths));
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('Inventaris Aset')
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function mutations(): HasMany
    {
        return $this->hasMany(AssetMutation::class)->latest('mutation_date');
    }

    public function assetChecks(): HasMany
    {
        return $this->hasMany(AssetCheck::class)->latest('checked_at');
    }

    public function damageTickets(): HasMany
    {
        return $this->hasMany(DamageTicket::class)->latest('reported_at');
    }

    public function conditionLabel(): string
    {
        return match ($this->current_condition) {
            'baik' => 'Baik',
            'rusak_ringan' => 'Rusak Ringan',
            'rusak_berat' => 'Rusak Berat',
            'hilang' => 'Hilang',
            default => ucfirst((string) $this->current_condition),
        };
    }

    public function fundingSourceLabel(): string
    {
        return match ($this->funding_source) {
            'bos' => 'BOS',
            'apbd' => 'APBD',
            'komite' => 'Komite',
            'hibah' => 'Hibah',
            default => 'Lainnya',
        };
    }
}
