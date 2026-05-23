<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Colis extends Model
{
    use HasFactory;

    protected $fillable = [
        'livraison_id',
        'client_id',
        'poids',
        'type',
        'description',
        'code_suivi',
        'statut',
    ];

    public function livraison(): BelongsTo
    {
        return $this->belongsTo(Livraison::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }
}
