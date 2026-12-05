<?php

namespace App\Http\Requests\Api;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class IndexAnnonceRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'produit' => ['nullable', 'string', 'exists:produits,slug'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:50'],
        ];
    }

    /**
     * Messages de validation en français.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'produit.string' => 'Le filtre produit doit être une chaîne de caractères.',
            'produit.exists' => 'Le produit demandé est introuvable.',
            'per_page.integer' => 'Le paramètre per_page doit être un entier.',
            'per_page.min' => 'Le paramètre per_page doit être au moins égal à 1.',
            'per_page.max' => 'Le paramètre per_page ne peut pas dépasser 50.',
        ];
    }
}
