<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\Role;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

#[Fillable(['nom', 'prenom', 'email', 'password', 'role', 'actif'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => Role::class,
            'actif' => 'boolean',
        ];
    }

    public function commandesServies(): HasMany
    {
        return $this->hasMany(Commande::class, 'serveur_id');
    }

    public function commandesPreparees(): HasMany
    {
        return $this->hasMany(Commande::class, 'cuisinier_id');
    }

    public function mouvementsStock(): HasMany
    {
        return $this->hasMany(MouvementStock::class, 'user_id');
    }

    public function paiementsEncaisses(): HasMany
    {
        return $this->hasMany(Paiement::class, 'encaisse_par');
    }

    public function paiementsAnnules(): HasMany
    {
        return $this->hasMany(Paiement::class, 'annule_par');
    }

    public function ticketsEmis(): HasMany
    {
        return $this->hasMany(Ticket::class, 'emis_par');
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class, 'user_id');
    }

    public function journauxAudit(): HasMany
    {
        return $this->hasMany(JournalAudit::class, 'user_id');
    }
}