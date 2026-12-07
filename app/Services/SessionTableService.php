<?php

namespace App\Services;

use App\Models\TableRestaurant;
use Illuminate\Http\Request;

class SessionTableService
{
    public function recupererTableId(Request $request): ?int
    {
        return $request->session()->get('table_id');
    }

    public function enregistrer(Request $request, TableRestaurant $table): void
    {
        $request->session()->put([
            'table_id' => $table->id,
            'table_jeton' => $table->jeton_qr,
        ]);
    }

    public function vider(Request $request): void
    {
        $request->session()->forget([
            'table_id',
            'table_jeton',
        ]);
    }
}