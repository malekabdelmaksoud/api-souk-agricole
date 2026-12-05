<?php

namespace App\Models;

use Database\Factories\AnnonceFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Annonce extends Model
{
    /** @use HasFactory<AnnonceFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'produit_id',
        'titre',
        'description',
        'prix',
        'quantite',
        'unite',
        'disponible',
        'date_recolte',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'prix' => 'integer',
            'quantite' => 'integer',
            'disponible' => 'boolean',
            'date_recolte' => 'date',
        ];
    }

    /**
     * Agriculteur propriétaire de l'annonce.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Produit agricole associé à l'annonce.
     */
    public function produit(): BelongsTo
    {
        return $this->belongsTo(Produit::class);
    }

    /**
     * Régions de production associées à l'annonce.
     */
    public function regions(): BelongsToMany
    {
        return $this->belongsToMany(Region::class)->withTimestamps();
    }
}
