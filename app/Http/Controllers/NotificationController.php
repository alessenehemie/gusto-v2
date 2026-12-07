<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $destinataire = $request->query('destinataire');

        $query = Notification::query()
            ->with(['commande.tableRestaurant'])
            ->where('lue', false)
            ->orderByDesc('id');

        if ($destinataire) {
            $query->where('destinataire', $destinataire);
        }

        $notifications = $query->limit(20)->get();

        $items = $notifications->map(function (Notification $n) {
            $title = match ($n->type) {
                'commande_recue'    => 'Commande reçue',
                'nouvelle_commande' => 'Nouvelle commande',
                'commande_prete'    => 'Commande prête',
                'alerte_stock'      => 'Alerte stock bas',
                'alerte_peremption' => 'Alerte péremption',
                default             => 'Notification',
            };

            return [
                'id'    => $n->id,
                'title' => $title,
                'body'  => $n->message,
                'time'  => $n->created_at?->diffForHumans() ?? '',
            ];
        })->values();

        return response()->json([
            'count' => $items->count(),
            'items' => $items,
        ]);
    }

    public function markAsRead(Notification $notification): JsonResponse
    {
        $notification->update(['lue' => true]);

        return response()->json(['ok' => true]);
    }

    public function markAllAsRead(Request $request): JsonResponse
    {
        $destinataire = $request->input('destinataire') ?? $request->query('destinataire');

        $query = Notification::query()->where('lue', false);

        if ($destinataire) {
            $query->where('destinataire', $destinataire);
        }

        $query->update(['lue' => true]);

        return response()->json([
            'ok'    => true,
            'count' => 0,
            'items' => [],
        ]);
    }
}