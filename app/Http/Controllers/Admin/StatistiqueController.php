<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Entreprise;
use App\Models\Livraison;
use App\Models\Livreur;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class StatistiqueController extends Controller
{
    public function index(): View
    {
        $totalLivraisons = max(Livraison::count(), 1);

        $byStatus = Livraison::query()
            ->selectRaw('statut, count(*) as total')
            ->groupBy('statut')
            ->pluck('total', 'statut');

        $lastSevenDays = collect(range(6, 0))
            ->map(function ($daysAgo) {
                $date = Carbon::today()->subDays($daysAgo);

                return [
                    'label' => $date->format('d/m'),
                    'total' => Livraison::whereDate('created_at', $date)->count(),
                    'distance' => round((float) Livraison::whereDate('created_at', $date)->sum('distance'), 1),
                ];
            });

        $topLivreurs = Livreur::query()
            ->with('user')
            ->withCount(['livraisons as livrees_count' => fn ($query) => $query->where('statut', 'livree')])
            ->orderByDesc('livrees_count')
            ->limit(5)
            ->get();

        $topEntreprises = Entreprise::query()
            ->withCount('livraisons')
            ->orderByDesc('livraisons_count')
            ->limit(5)
            ->get();

        return view('admin.statistiques.index', [
            'byStatus' => $byStatus,
            'lastSevenDays' => $lastSevenDays,
            'topLivreurs' => $topLivreurs,
            'topEntreprises' => $topEntreprises,
            'deliveredPercent' => round((Livraison::where('statut', 'livree')->count() / $totalLivraisons) * 100),
            'pendingPercent' => round((Livraison::whereIn('statut', ['en_attente', 'assignee', 'en_collecte', 'en_route'])->count() / $totalLivraisons) * 100),
            'retardsPredits' => Livraison::where('retard_predit', true)->count(),
            'averageTime' => round((float) Livraison::whereNotNull('temps_estime')->avg('temps_estime'), 1),
            'averageDistance' => round((float) Livraison::whereNotNull('distance')->avg('distance'), 1),
            'etaAccuracy' => round((float) Livraison::where('statut', 'livree')->where('retard_predit', false)->count() / max(Livraison::where('statut', 'livree')->count(), 1) * 100),
            'completionRate' => round((float) Livraison::where('statut', 'livree')->count() / $totalLivraisons * 100),
        ]);
    }
}
