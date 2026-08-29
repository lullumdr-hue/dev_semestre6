<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LivreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $livreId = $this->route('livre')?->id;
        $isUpdate = $this->isMethod('put') || $this->isMethod('patch');
        $sometimes = $isUpdate ? 'sometimes' : 'required';

        return [
            'titre' => [$sometimes, 'required', 'string', 'max:255'],
            'auteur' => [$sometimes, 'required', 'string', 'max:255'],
            'isbn' => [
                $sometimes,
                'required',
                'string',
                'max:20',
                Rule::unique('livres', 'isbn')->ignore($livreId),
            ],
            'annee' => [
                $sometimes,
                'required',
                'integer',
                'min:1450',
                'max:' . (int) date('Y'),
            ],
            'quantite' => [$sometimes, 'required', 'integer', 'min:0'],
            'categorie_id' => [$sometimes, 'required', 'integer', 'exists:categories,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'titre.required' => 'Le titre du livre est obligatoire.',
            'auteur.required' => "Le nom de l'auteur est obligatoire.",
            'isbn.required' => "L'ISBN est obligatoire.",
            'isbn.unique' => 'Cet ISBN est déjà utilisé par un autre livre.',
            'annee.required' => "L'année de publication est obligatoire.",
            'annee.integer' => "L'année doit être un nombre entier.",
            'annee.min' => "L'année doit être supérieure ou égale à 1450.",
            'annee.max' => "L'année ne peut pas être postérieure à l'année en cours.",
            'quantite.required' => 'La quantité disponible est obligatoire.',
            'quantite.integer' => 'La quantité doit être un nombre entier.',
            'quantite.min' => 'La quantité ne peut pas être négative.',
            'categorie_id.required' => 'La catégorie est obligatoire.',
            'categorie_id.exists' => "La catégorie sélectionnée n'existe pas.",
        ];
    }
}
