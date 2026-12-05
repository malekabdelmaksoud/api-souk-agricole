<?php

use App\Models\Annonce;
use App\Models\Produit;
use App\Models\Region;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

function soukAnnoncePayload(array $overrides = []): array
{
    $produit = Produit::first() ?? Produit::factory()->create();
    $region = Region::first() ?? Region::factory()->create();

    return array_merge([
        'produit_id' => $produit->id,
        'titre' => 'Huile d\'olive extra vierge de Sfax',
        'description' => 'Première pression à froid, récolte fraîche de la saison.',
        'prix' => 25,
        'quantite' => 100,
        'unite' => 'litre',
        'disponible' => true,
        'date_recolte' => '2026-11-15',
        'regions' => [$region->id],
    ], $overrides);
}

test('lists annonces with pagination and expected json structure', function () {
    $user = User::factory()->create();
    $produit = Produit::factory()->create();
    $region = Region::factory()->create();

    $annonce = Annonce::factory()->create([
        'user_id' => $user->id,
        'produit_id' => $produit->id,
    ]);
    $annonce->regions()->attach($region);

    $this->getJson('/api/annonces')
        ->assertOk()
        ->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'titre',
                    'description',
                    'prix',
                    'quantite',
                    'unite',
                    'disponible',
                    'date_recolte',
                    'agriculteur' => ['id', 'name', 'email'],
                    'produit' => ['id', 'nom', 'slug'],
                    'regions' => [
                        '*' => ['id', 'nom', 'slug'],
                    ],
                    'created_at',
                    'updated_at',
                ],
            ],
            'links',
            'meta',
        ]);
});

test('filters annonces by parent produit slug', function () {
    $user = User::factory()->create();
    $olives = Produit::factory()->create(['nom' => 'Olives', 'slug' => 'olives']);
    $dattes = Produit::factory()->create(['nom' => 'Dattes', 'slug' => 'dattes']);

    $annonceOlives = Annonce::factory()->create([
        'user_id' => $user->id,
        'produit_id' => $olives->id,
        'titre' => 'Olives Chemlali',
    ]);
    Annonce::factory()->create([
        'user_id' => $user->id,
        'produit_id' => $dattes->id,
        'titre' => 'Dattes Deglet Nour',
    ]);

    $this->getJson('/api/annonces?produit=olives')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', $annonceOlives->id)
        ->assertJsonPath('data.0.produit.slug', 'olives');
});

test('lists produits with annonces_count and handles 404 on unknown resources', function () {
    $produit = Produit::factory()->create(['nom' => 'Amandes', 'slug' => 'amandes']);
    Annonce::factory()->count(2)->create(['produit_id' => $produit->id]);

    $this->getJson('/api/produits')
        ->assertOk()
        ->assertJsonPath('data.0.slug', 'amandes')
        ->assertJsonPath('data.0.annonces_count', 2);

    $this->getJson("/api/produits/{$produit->id}")
        ->assertOk()
        ->assertJsonPath('data.annonces_count', 2);

    $this->getJson('/api/annonces/999999')
        ->assertNotFound()
        ->assertJsonStructure(['message']);

    $this->getJson('/api/produits/999999')
        ->assertNotFound()
        ->assertJsonStructure(['message']);
});

test('returns 401 when creating an annonce without token', function () {
    $this->postJson('/api/annonces', soukAnnoncePayload())
        ->assertUnauthorized();
});

test('returns 403 when updating or deleting another user annonce', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $annonce = Annonce::factory()->create(['user_id' => $owner->id]);

    Sanctum::actingAs($otherUser);

    $this->putJson("/api/annonces/{$annonce->id}", [
        'titre' => 'Modification non autorisée',
        'prix' => -5,
    ])->assertForbidden();

    $this->deleteJson("/api/annonces/{$annonce->id}")
        ->assertForbidden();
});

test('returns 422 with french messages when creating annonce with invalid data', function () {
    Sanctum::actingAs(User::factory()->create());

    $response = $this->postJson('/api/annonces', [
        'prix' => 0,
        'quantite' => 0,
    ]);

    $response->assertUnprocessable()
        ->assertJsonValidationErrors([
            'produit_id',
            'titre',
            'description',
            'prix',
            'quantite',
            'unite',
            'date_recolte',
        ]);

    expect($response->json('errors.prix.0'))->toContain('au moins égal à 1');
});

test('creates an annonce with valid data and syncs regions in database', function () {
    $user = User::factory()->create();
    $produit = Produit::factory()->create();
    $region1 = Region::factory()->create();
    $region2 = Region::factory()->create();

    Sanctum::actingAs($user);

    $payload = soukAnnoncePayload([
        'produit_id' => $produit->id,
        'titre' => 'Dattes Deglet Nour bio de Tozeur',
        'regions' => [$region1->id, $region2->id],
    ]);

    $response = $this->postJson('/api/annonces', $payload);

    $response->assertCreated()
        ->assertJsonPath('data.titre', 'Dattes Deglet Nour bio de Tozeur')
        ->assertJsonPath('data.agriculteur.id', $user->id)
        ->assertJsonPath('data.produit.id', $produit->id)
        ->assertJsonCount(2, 'data.regions');

    $annonceId = $response->json('data.id');

    $this->assertDatabaseHas('annonces', [
        'id' => $annonceId,
        'user_id' => $user->id,
        'produit_id' => $produit->id,
        'titre' => 'Dattes Deglet Nour bio de Tozeur',
    ]);

    $this->assertDatabaseHas('annonce_region', [
        'annonce_id' => $annonceId,
        'region_id' => $region1->id,
    ]);

    $this->assertDatabaseHas('annonce_region', [
        'annonce_id' => $annonceId,
        'region_id' => $region2->id,
    ]);
});

test('allows owner to update and delete own annonce', function () {
    $owner = User::factory()->create();
    $region = Region::factory()->create();
    $annonce = Annonce::factory()->create(['user_id' => $owner->id]);

    Sanctum::actingAs($owner);

    $this->putJson("/api/annonces/{$annonce->id}", [
        'titre' => 'Titre mis à jour',
        'prix' => 40,
        'regions' => [$region->id],
    ])->assertOk()
        ->assertJsonPath('data.titre', 'Titre mis à jour')
        ->assertJsonPath('data.prix', 40)
        ->assertJsonCount(1, 'data.regions');

    $this->deleteJson("/api/annonces/{$annonce->id}")
        ->assertNoContent();

    $this->assertDatabaseMissing('annonces', ['id' => $annonce->id]);
});

test('issues sanctum token on login, rejects invalid credentials, and revokes on logout', function () {
    $user = User::factory()->create([
        'email' => 'salah@example.com',
        'password' => bcrypt('password'),
    ]);

    $this->postJson('/api/login', [
        'email' => 'salah@example.com',
        'password' => 'wrong-password',
    ])->assertUnprocessable()
        ->assertJsonValidationErrors(['email']);

    $loginResponse = $this->postJson('/api/login', [
        'email' => 'salah@example.com',
        'password' => 'password',
    ])->assertCreated()
        ->assertJsonStructure([
            'token',
            'token_type',
            'user' => ['id', 'name', 'email'],
        ]);

    $token = $loginResponse->json('token');

    $this->withHeader('Authorization', 'Bearer '.$token)
        ->postJson('/api/logout')
        ->assertNoContent();

    expect($user->tokens()->count())->toBe(0);

    app('auth')->forgetGuards();

    $this->withHeader('Authorization', 'Bearer '.$token)
        ->postJson('/api/annonces', soukAnnoncePayload())
        ->assertUnauthorized();
});
