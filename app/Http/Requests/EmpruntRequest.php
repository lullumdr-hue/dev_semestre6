<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EmpruntRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'livre_id' => ['required', 'integer', 'exists:livres,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'livre_id.required' => 'Le livre à emprunter est obligatoire.',
            'livre_id.exists' => "Le livre sélectionné n'existe pas.",
        ];
    }
}
