<?php

namespace App\Enums;

enum MoyenPaiement: string
{
    case Especes = 'especes';
    case Carte = 'carte';
    case MobileMoney = 'mobile_money';

    public function label(): string
    {
        return match ($this) {
            self::Especes => 'Espèces',
            self::Carte => 'Carte bancaire',
            self::MobileMoney => 'Mobile Money',
        };
    }
}