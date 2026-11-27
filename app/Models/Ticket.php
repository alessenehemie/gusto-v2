<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ticket extends Model
{
    public const UPDATED_AT = null;

    protected $table = 'tickets';

    protected $fillable = [
        'numero',
        'commande_id',
        'emis_par',
    ];

    protected function casts(): array
    {
        return [
            'numero' => 'integer',
            'created_at' => 'datetime',
        ];
    }

    public function commande(): BelongsTo
    {
        return $this->belongsTo(Commande::class, 'commande_id');
    }

    public function emisPar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'emis_par');
    }
}