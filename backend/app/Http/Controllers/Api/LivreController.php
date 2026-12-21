<?php

namespace App\Http\Controllers\Api;

use App\DTO\LivreDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLivreRequest;
use App\Http\Requests\UpdateLivreRequest;
use App\Http\Resources\LivreResource;
use App\Services\LivreService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class LivreController extends Controller
{
    public function __construct(private LivreService $service) {}

    public function index(): AnonymousResourceCollection
    {
        return LivreResource::collection($this->service->all());
    }

    public function show(int $id): JsonResponse|LivreResource
    {
        $livre = $this->service->find($id);

        if (! $livre) {
            return $this->introuvable();
        }

        return new LivreResource($livre);
    }

    public function store(StoreLivreRequest $request): JsonResponse
    {
        $livre = $this->service->create(LivreDTO::fromArray($request->validated()));

        return (new LivreResource($livre))->response()->setStatusCode(201);
    }

    public function update(UpdateLivreRequest $request, int $id): JsonResponse|LivreResource
    {
        $livre = $this->service->find($id);

        if (! $livre) {
            return $this->introuvable();
        }

        return new LivreResource($this->service->update($livre, $request->validated()));
    }

    public function destroy(int $id): JsonResponse|Response
    {
        $livre = $this->service->find($id);

        if (! $livre) {
            return $this->introuvable();
        }

        $this->service->delete($livre);

        return response()->noContent();
    }

    private function introuvable(): JsonResponse
    {
        return response()->json(['message' => 'Livre introuvable'], 404);
    }
}