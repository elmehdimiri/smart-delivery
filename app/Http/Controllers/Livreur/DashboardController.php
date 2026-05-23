<?php

namespace App\Http\Controllers\Livreur;

use App\Http\Controllers\Controller;
use App\Models\DeliveryPosition;
use App\Models\Livraison;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $livreur = request()->user()->livreur;

        $baseQuery = Livraison::query()->where('livreur_id', $livreur->id);

        $stats = [
            'total' => (clone $baseQuery)->count(),
            'en_collecte' => (clone $baseQuery)->where('statut', 'en_collecte')->count(),
            'en_route' => (clone $baseQuery)->where('statut', 'en_route')->count(),
            'livree' => (clone $baseQuery)->where('statut', 'livree')->count(),
            'aujourdhui' => (clone $baseQuery)->whereDate('date_livraison', today())->count(),
            'derniere_position' => DeliveryPosition::query()
                ->where('livreur_id', $livreur->id)
                ->latest('recorded_at')
                ->first(),
        ];

        return view('livreur.dashboard', compact('stats'));
    }
}
