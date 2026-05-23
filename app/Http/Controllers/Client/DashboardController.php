<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $client = auth()->user()->client()->firstOrCreate();

        $colisQuery = $client->colis()
            ->with(['livraison.entreprise', 'livraison.livreur.user', 'livraison.deliveryPositions'])
            ->latest();

        $colis = (clone $colisQuery)->get();
        $activeStatuses = ['en_attente', 'collecte', 'en_route'];

        $notifications = Notification::query()
            ->where('user_id', auth()->id())
            ->latest('date_envoi')
            ->latest()
            ->limit(5)
            ->get();

        return view('client.dashboard', [
            'client' => $client,
            'stats' => [
                'total_colis' => $colis->count(),
                'en_cours' => $colis->whereIn('statut', $activeStatuses)->count(),
                'livres' => $colis->where('statut', 'livre')->count(),
                'notifications_non_lues' => Notification::where('user_id', auth()->id())->where('lu', false)->count(),
            ],
            'recentColis' => $colis->take(4),
            'notifications' => $notifications,
        ]);
    }
}
