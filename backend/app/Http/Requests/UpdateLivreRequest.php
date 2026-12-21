<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLivreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // PUT : tous les champs sont obligatoires. PATCH : seuls les champs envoyés sont validés.
        $presence = $this->isMethod('PUT') ? 'required' : 'sometimes';

        return [
            'titre'    => [$presence, 'string', 'max:255'],
            'auteur'   => [$presence, 'string', 'max:150'],
            'prix'     => [$presence, 'numeric', 'min:0'],
            'quantite' => [$presence, 'integer', 'min:0'],
        ];
    }
}