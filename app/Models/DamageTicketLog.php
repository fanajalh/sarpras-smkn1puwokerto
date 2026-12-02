<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DamageTicketLog extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'damage_ticket_id',
        'user_id',
        'event_type',
        'status_from',
        'status_to',
        'description',
        'metadata',
        'logged_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'metadata' => 'array',
            'logged_at' => 'datetime',
        ];
    }

    public function damageTicket(): BelongsTo
    {
        return $this->belongsTo(DamageTicket::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
