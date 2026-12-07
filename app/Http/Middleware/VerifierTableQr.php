<?php

namespace App\Http\Middleware;

use App\Services\TableRestaurantService;
use App\Services\SessionTableService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifierTableQr
{
    public function __construct(
        private TableRestaurantService $tableService,
        private SessionTableService $sessionService
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
     
        $jeton = $request->route('jeton');

        
        if ($jeton !== null) {

           
            $table = $this->tableService->trouverParJeton(
                (string) $jeton
            );

            // QR code invalide
            if (!$table) {
                $this->sessionService->vider($request);

                return $this->erreur(
                    'invalide',
                    'QR code invalide',
                    'Ce QR code est invalide ou ne correspond à aucune table. Veuillez scanner le QR code de votre table ou demander de l’aide à un serveur.',
                    404
                );
            }

        } else {

         
            $tableId = $this->sessionService->recupererTableId($request);

          
            if (!$tableId) {
                return $this->erreur(
                    'session_absente',
                    'Accès réservé aux tables',
                    'Veuillez scanner le QR code posé sur votre table pour consulter le menu et commander.',
                    403
                );
            }

            $table = $this->tableService->trouverParId($tableId);

          
            if (!$table) {
                $this->sessionService->vider($request);

                return $this->erreur(
                    'session_invalide',
                    'Table introuvable',
                    'La table associée à votre session n’existe plus. Veuillez rescanner le QR code de votre table.',
                    404
                );
            }
        }

  
        if (!$table->actif) {
            $this->sessionService->vider($request);

            return $this->erreur(
                'inactive',
                'Table temporairement inactive',
                "La table {$table->numero} est actuellement désactivée. Merci de contacter un membre de l’équipe.",
                403
            );
        }

    
        $this->sessionService->enregistrer($request, $table);

     
        $request->attributes->set('tableRestaurant', $table);

        return $next($request);
    }

    
    private function erreur(
        string $motif,
        string $titre,
        string $message,
        int $code
    ): Response {
        return response()->view('client.table-invalide', [
            'motif' => $motif,
            'titre' => $titre,
            'message' => $message,
        ], $code);
    }
}
