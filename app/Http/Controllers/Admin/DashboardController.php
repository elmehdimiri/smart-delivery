<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Colis;
use App\Models\Entreprise;
use App\Models\Livraison;
use App\Models\Livreur;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $stats = [
            'users' => User::count(),
            'entreprises' => Entreprise::count(),
            'livreurs' => Livreur::count(),
            'clients' => Client::count(),
            'livraisons' => Livraison::count(),
            'en_attente' => Livraison::where('statut', 'en_attente')->count(),
            'en_route' => Livraison::where('statut', 'en_route')->count(),
            'livree' => Livraison::where('statut', 'livree')->count(),
            'retards_predits' => Livraison::where('retard_predit', true)->count(),
            'colis' => Colis::count(),
        ];

        $recentLivraisons = Livraison::with(['entreprise', 'livreur.user', 'pointCollecte'])
            ->latest()
            ->limit(6)
            ->get();

        $latestUsers = User::latest()
            ->limit(6)
            ->get();

        $statusDistribution = Livraison::query()
            ->selectRaw('statut, count(*) as total')
            ->groupBy('statut')
            ->pluck('total', 'statut');

        return view('admin.dashboard', compact('stats', 'recentLivraisons', 'latestUsers', 'statusDistribution'));
    }
}
