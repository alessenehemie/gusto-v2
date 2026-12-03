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
            $table = TableRestaurant::where('jeton_qr', (string) $jeton)->first();

            if (! $table) {
                $this->viderSessionTable($request);

                return response()->view('client.table-invalide', [
                    'motif' => 'invalide',
                    'titre' => 'QR code invalide',
                    'message' => 'Ce QR code est invalide ou ne correspond à aucune table. Veuillez scanner le QR code de votre table ou demander de l’aide à un serveur.',
                ], 404);
            }
        } elseif ($request->session()->has('table_id')) {
            $table = TableRestaurant::find($request->session()->get('table_id'));

            if (! $table) {
                $this->viderSessionTable($request);

                return response()->view('client.table-invalide', [
                    'motif' => 'session_invalide',
                    'titre' => 'Table introuvable',
                    'message' => 'La table associée à votre session n’existe plus. Veuillez rescanner le QR code de votre table.',
                ], 404);
            }
        } else {
            return response()->view('client.table-invalide', [
                'motif' => 'session_absente',
                'titre' => 'Accès réservé aux tables',
                'message' => 'Veuillez scanner le QR code posé sur votre table pour consulter le menu et commander.',
            ], 403);
        }

        if (! $table->actif) {
            $this->viderSessionTable($request);

            return response()->view('client.table-invalide', [
                'motif' => 'inactive',
                'titre' => 'Table temporairement inactive',
                'message' => "La table {$table->numero} est actuellement désactivée. Merci de contacter un membre de l’équipe.",
            ], 403);
        }

        $request->session()->put([
            'table_id' => $table->id,
            'table_jeton' => $table->jeton_qr,
        ]);

        $request->attributes->set('tableRestaurant', $table);

        return $next($request);
    }

    private function viderSessionTable(Request $request): void
    {
        $request->session()->forget([
            'table_id',
            'table_jeton',
        ]);
    }
}