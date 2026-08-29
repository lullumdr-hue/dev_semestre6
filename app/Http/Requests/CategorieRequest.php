<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CategorieRequest extends FormRequest
{
    public function authorize(): bool
    {
        // L'autorisation fine est gérée par le middleware "role" sur les routes.
        return true;
    }

    public function rules(): array
    {
        $categorieId = $this->route('categorie')?->id;

        return [
            'nom' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categories', 'nom')->ignore($categorieId),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'nom.required' => 'Le nom de la catégorie est obligatoire.',
            'nom.string' => 'Le nom de la catégorie doit être une chaîne de caractères.',
            'nom.max' => 'Le nom de la catégorie ne doit pas dépasser 255 caractères.',
            'nom.unique' => 'Cette catégorie existe déjà.',
        ];
    }
}
