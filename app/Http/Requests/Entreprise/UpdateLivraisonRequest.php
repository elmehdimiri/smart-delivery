<?php

namespace App\Http\Requests\Entreprise;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateLivraisonRequest extends FormRequest
{
    public function authorize(): bool
    {
        $livraison = $this->route('livraison');

        return $this->user()?->role === 'entreprise'
            && $this->user()->entreprise !== null
            && $livraison?->entreprise_id === $this->user()->entreprise->id;
    }

    public function rules(): array
    {
        return [
            'point_collecte_id' => ['required', 'exists:point_collectes,id'],
            'date_livraison' => ['nullable', 'date'],
            'livreur_id' => ['nullable', 'exists:livreurs,id'],
            'statut' => ['required', Rule::in(['en_attente', 'assignee', 'en_collecte', 'en_route', 'livree', 'annulee'])],
            'distance' => ['nullable', 'numeric', 'min:0'],
            'temps_estime' => ['nullable', 'integer', 'min:0'],
            'eta' => ['nullable', 'date'],
            'retard_predit' => ['nullable', 'boolean'],
            'colis' => ['nullable', 'array'],
            'colis.*.id' => ['required_with:colis', 'exists:colis,id'],
            'colis.*.client_id' => ['required_with:colis', 'exists:clients,id'],
            'colis.*.poids' => ['nullable', 'numeric', 'min:0'],
            'colis.*.type' => ['nullable', 'string', 'max:255'],
            'colis.*.description' => ['nullable', 'string'],
        ];
    }
}
