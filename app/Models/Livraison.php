<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Livraison extends Model
{
    use HasFactory;

    protected $fillable = [
        'entreprise_id',
        'livreur_id',
        'point_collecte_id',
        'date_livraison',
        'statut',
        'distance',
        'distance_restante',
        'temps_estime',
        'temps_restant',
        'eta',
        'retard_predit',
        'delay_risk_level',
    ];

    protected function casts(): array
    {
        return [
            'date_livraison' => 'date',
            'eta' => 'datetime',
            'retard_predit' => 'boolean',
        ];
    }

    public function entreprise(): BelongsTo
    {
        return $this->belongsTo(Entreprise::class);
    }

    public function livreur(): BelongsTo
    {
        return $this->belongsTo(Livreur::class);
    }

    public function pointCollecte(): BelongsTo
    {
        return $this->belongsTo(PointCollecte::class);
    }

    public function colis(): HasMany
    {
        return $this->hasMany(Colis::class);
    }

    public function route(): HasOne
    {
        return $this->hasOne(Route::class);
    }

    public function deliveryPositions(): HasMany
    {
        return $this->hasMany(DeliveryPosition::class);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }
}
