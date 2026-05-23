<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function show(): View
    {
        $user = auth()->user();
        $client = $user->client()->firstOrCreate();
        $client->load(['colis.livraison']);

        return view('client.profile.show', [
            'user' => $user,
            'client' => $client,
            'totalDeliveries' => $client->colis->pluck('livraison_id')->unique()->count(),
            'latestActivity' => Notification::where('user_id', $user->id)
                ->latest('date_envoi')
                ->limit(5)
                ->get(),
        ]);
    }
}
