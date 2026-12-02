<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, LogsActivity, Notifiable, SoftDeletes;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'nip',
        'username',
        'email',
        'phone',
        'department_id',
        'password',
        'is_active',
    ];

    /**
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('Pengguna')
            ->logOnly(['name', 'nip', 'username', 'email', 'phone', 'department_id', 'is_active'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function managedRooms(): HasMany
    {
        return $this->hasMany(Room::class, 'pic_user_id');
    }

    public function reportedTickets(): HasMany
    {
        return $this->hasMany(DamageTicket::class, 'reporter_id');
    }

    public function maintenanceTasks(): HasMany
    {
        return $this->hasMany(MaintenanceTask::class, 'technician_id');
    }

    public function budgetProposals(): HasMany
    {
        return $this->hasMany(BudgetProposal::class, 'proposer_id');
    }

    public function primaryRoleLabel(): string
    {
        $role = $this->getRoleNames()->first();

        return match ($role) {
            'waka_sarpras' => 'Waka Sarpras',
            'operator_sarpras' => 'Operator Sarpras',
            'teknisi' => 'Teknisi',
            'kepala_sekolah' => 'Kepala Sekolah',
            'pelapor' => 'Pelapor',
            default => 'Pengguna',
        };
    }
}
