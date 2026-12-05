<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\HasAnnonceValidationMessages;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreAnnonceRequest extends FormRequest
{
    use HasAnnonceValidationMessages;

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
            'produit_id' => ['required', 'integer', 'exists:produits,id'],
            'titre' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'min:10'],
            'prix' => ['required', 'integer', 'min:1'],
            'quantite' => ['required', 'integer', 'min:1'],
            'unite' => ['required', 'string', 'max:50'],
            'disponible' => ['sometimes', 'boolean'],
            'date_recolte' => ['required', 'date'],
            'regions' => ['sometimes', 'array'],
            'regions.*' => ['integer', 'exists:regions,id'],
        ];
    }
}
