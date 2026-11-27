<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JournalAudit extends Model
{
    public const UPDATED_AT = null;

    protected $table = 'journal_audit';

    protected $fillable = [
        'user_id',
        'action',
        'entite',
        'entite_id',
        'avant',
        'apres',
        'adresse_ip',
    ];

    protected function casts(): array
    {
        return [
            'entite_id' => 'integer',
            'avant' => 'array',
            'apres' => 'array',
            'created_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}