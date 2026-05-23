<?php

namespace App\Http\Requests\Entreprise;

use Illuminate\Foundation\Http\FormRequest;

class StoreLivraisonRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'entreprise' && $this->user()->entreprise !== null;
    }

    public function rules(): array
    {
        return [
            'point_collecte_id' => ['required', 'exists:point_collectes,id'],
            'date_livraison' => ['nullable', 'date'],
            'livreur_id' => ['nullable', 'exists:livreurs,id'],
            'distance' => ['nullable', 'numeric', 'min:0'],
            'temps_estime' => ['nullable', 'integer', 'min:0'],
            'colis' => ['required', 'array', 'min:1'],
            'colis.*.client_id' => ['required', 'exists:clients,id'],
            'colis.*.poids' => ['nullable', 'numeric', 'min:0'],
            'colis.*.type' => ['nullable', 'string', 'max:255'],
            'colis.*.description' => ['nullable', 'string'],
        ];
    }
}
