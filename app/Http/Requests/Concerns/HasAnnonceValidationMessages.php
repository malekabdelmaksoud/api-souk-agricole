<?php

namespace App\Http\Requests\Concerns;

trait HasAnnonceValidationMessages
{
    /**
     * Messages de validation en français pour les annonces.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'produit_id.required' => 'Le produit est obligatoire.',
            'produit_id.integer' => 'L\'identifiant du produit doit être un entier.',
            'produit_id.exists' => 'Le produit sélectionné est introuvable.',
            'titre.required' => 'Le titre de l\'annonce est obligatoire.',
            'titre.string' => 'Le titre doit être une chaîne de caractères.',
            'titre.max' => 'Le titre ne peut pas dépasser 255 caractères.',
            'description.required' => 'La description est obligatoire.',
            'description.string' => 'La description doit être une chaîne de caractères.',
            'description.min' => 'La description doit contenir au moins 10 caractères.',
            'prix.required' => 'Le prix est obligatoire.',
            'prix.integer' => 'Le prix doit être un entier.',
            'prix.min' => 'Le prix doit être au moins égal à 1.',
            'quantite.required' => 'La quantité est obligatoire.',
            'quantite.integer' => 'La quantité doit être un entier.',
            'quantite.min' => 'La quantité doit être au moins égal à 1.',
            'unite.required' => 'L\'unité de mesure est obligatoire.',
            'unite.string' => 'L\'unité doit être une chaîne de caractères.',
            'unite.max' => 'L\'unité ne peut pas dépasser 50 caractères.',
            'disponible.boolean' => 'La disponibilité doit être un booléen.',
            'date_recolte.required' => 'La date de récolte est obligatoire.',
            'date_recolte.date' => 'La date de récolte doit être une date valide.',
            'regions.array' => 'Les régions doivent être envoyées sous forme de tableau d\'identifiants.',
            'regions.*.integer' => 'Chaque identifiant de région doit être un entier.',
            'regions.*.exists' => 'Une ou plusieurs régions sélectionnées sont introuvables.',
        ];
    }

    /**
     * Noms lisibles des attributs en français.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'produit_id' => 'produit',
            'titre' => 'titre',
            'description' => 'description',
            'prix' => 'prix',
            'quantite' => 'quantité',
            'unite' => 'unité',
            'disponible' => 'disponibilité',
            'date_recolte' => 'date de récolte',
            'regions' => 'régions',
        ];
    }
}
