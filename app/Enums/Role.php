<?php

namespace App\Enums;

enum Role: string
{
    case Admin = 'admin';
    case Serveur = 'serveur';
    case Cuisinier = 'cuisinier';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Administrateur',
            self::Serveur => 'Serveur',
            self::Cuisinier => 'Cuisinier',
        };
    }

    public function dashboardRoute(): string
    {
        return match ($this) {
            self::Admin => 'admin.dashboard',
            self::Serveur => 'serveur.commandes.index',
            self::Cuisinier => 'cuisine.commandes.index',
        };
    }
}