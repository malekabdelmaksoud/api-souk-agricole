<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\IndexAnnonceRequest;
use App\Http\Resources\AnnonceResource;
use App\Models\Annonce;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class AnnonceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(IndexAnnonceRequest $request): AnonymousResourceCollection
    {
        $perPage = (int) ($request->validated('per_page') ?? 10);

        $annonces = Annonce::with(['user', 'produit', 'regions'])
            ->when(
                $request->validated('produit'),
                fn (Builder $query, string $slug) => $query->whereHas('produit', fn (Builder $q) => $q->where('slug', $slug))
            )
            ->latest('id')
            ->paginate($perPage)
            ->withQueryString();

        return AnnonceResource::collection($annonces);
    }

    /**
     * Display the specified resource.
     */
    public function show(Annonce $annonce): AnnonceResource
    {
        return new AnnonceResource($annonce->load(['user', 'produit', 'regions']));
    }
}
