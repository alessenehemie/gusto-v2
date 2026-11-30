<?php

namespace App\Http\Middleware;

use App\Models\TableRestaurant;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifierTableQr
{
    public function handle(Request $request, Closure $next): Response
    {
        $jeton = $request->route('jeton');

        if ($jeton !== null) {
            $table = TableRestaurant::where('jeton_qr', $jeton)->first();
        } elseif ($request->session()->has('table_id')) {
            $table = TableRestaurant::find($request->session()->get('table_id'));
        } else {
            $table = null;
        }

        if (! $table || ! $table->actif) {
            abort(404, 'Table introuvable ou inactive.');
        }

        session([
            'table_id' => $table->id,
            'table_jeton' => $table->jeton_qr,
        ]);

        return $next($request);
    }
}