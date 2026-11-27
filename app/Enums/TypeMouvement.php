<?php

namespace App\Enums;

enum TypeMouvement: string
{
    case Entree = 'entree';
    case Sortie = 'sortie';
    case Perte = 'perte';

    public function label(): string
    {
        return match ($this) {
            self::Entree => 'Entrée de stock',
            self::Sortie => 'Sortie de stock',
            self::Perte => 'Perte / Casse',
        };
    }

    /**
     * Retourne +1 pour une entrée, -1 pour une sortie ou une perte.
     */
    public function facteurStock(): int
    {
        return match ($this) {
            self::Entree => 1,
            self::Sortie, self::Perte => -1,
        };
    }
}