<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\HasAnnonceValidationMessages;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateAnnonceRequest extends FormRequest
{
    use HasAnnonceValidationMessages;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('annonce')) ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'produit_id' => ['sometimes', 'required', 'integer', 'exists:produits,id'],
            'titre' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['sometimes', 'required', 'string', 'min:10'],
            'prix' => ['sometimes', 'required', 'integer', 'min:1'],
            'quantite' => ['sometimes', 'required', 'integer', 'min:1'],
            'unite' => ['sometimes', 'required', 'string', 'max:50'],
            'disponible' => ['sometimes', 'boolean'],
            'date_recolte' => ['sometimes', 'required', 'date'],
            'regions' => ['sometimes', 'array'],
            'regions.*' => ['integer', 'exists:regions,id'],
        ];
    }
}
