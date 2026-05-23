<?php

namespace App\Http\Controllers\Entreprise;

use App\Http\Controllers\Controller;
use App\Models\Livraison;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $entreprise = request()->user()->entreprise;

        $baseQuery = Livraison::query()
            ->where('entreprise_id', $entreprise->id);

        $stats = [
            'total_livraisons' => (clone $baseQuery)->count(),
            'en_attente' => (clone $baseQuery)->where('statut', 'en_attente')->count(),
            'assignee' => (clone $baseQuery)->where('statut', 'assignee')->count(),
            'en_route' => (clone $baseQuery)->where('statut', 'en_route')->count(),
            'livree' => (clone $baseQuery)->where('statut', 'livree')->count(),
            'total_colis' => (clone $baseQuery)->withCount('colis')->get()->sum('colis_count'),
            'retards_predits' => (clone $baseQuery)->where('retard_predit', true)->count(),
        ];

        return view('entreprise.dashboard', compact('stats'));
    }
}
