<?php

namespace App\Services;

use App\Models\TableRestaurant;

class TableRestaurantService
{
    public function trouverParJeton(string $jeton): ?TableRestaurant
    {
        return TableRestaurant::where('jeton_qr', $jeton)->first();
    }

    public function trouverParId(int $id): ?TableRestaurant
    {
        return TableRestaurant::find($id);
    }
}