<?php

namespace App\Enums;

enum StatutCommande: string
{
    case Recue = 'recue';
    case Validee = 'validee';
    case EnCours = 'en_cours';
    case Prete = 'prete';
    case Servie = 'servie';
    case Payee = 'payee';
    case Refusee = 'refusee';
    case Annulee = 'annulee';

    public function label(): string
    {
        return match ($this) {
            self::Recue => 'Reçue',
            self::Validee => 'Validée',
            self::EnCours => 'En préparation',
            self::Prete => 'Prête',
            self::Servie => 'Servie',
            self::Payee => 'Payée',
            self::Refusee => 'Refusée',
            self::Annulee => 'Annulée',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::Recue => 'bg-amber-100 text-amber-800',
            self::Validee => 'bg-sky-100 text-sky-800',
            self::EnCours => 'bg-indigo-100 text-indigo-800',
            self::Prete => 'bg-emerald-100 text-emerald-800',
            self::Servie => 'bg-teal-100 text-teal-800',
            self::Payee => 'bg-green-100 text-green-800',
            self::Refusee => 'bg-rose-100 text-rose-800',
            self::Annulee => 'bg-slate-200 text-slate-700',
        };
    }

    /**
     * Vérifie si la transition vers un nouveau statut est valide.
     */
    public function peutPasserA(self $suivant): bool
    {
        return match ($this) {
            self::Recue => in_array($suivant, [self::Validee, self::Refusee, self::Annulee], true),
            self::Validee => in_array($suivant, [self::EnCours, self::Annulee], true),
            self::EnCours => $suivant === self::Prete,
            self::Prete => $suivant === self::Servie,
            self::Servie => $suivant === self::Payee,
            self::Payee, self::Refusee, self::Annulee => false,
        };
    }
}