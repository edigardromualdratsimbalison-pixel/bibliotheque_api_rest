<?php

namespace App\Http\Controllers\Api;

use App\DTO\LivreDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLivreRequest;
use App\Http\Resources\LivreResource;
use App\Services\LivreService;
use Illuminate\Http\JsonResponse;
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
            return response()->json(['message' => 'Livre introuvable'], 404);
        }

        return new LivreResource($livre);
    }

    public function store(StoreLivreRequest $request): JsonResponse
    {
        $livre = $this->service->create(LivreDTO::fromArray($request->validated()));

        return (new LivreResource($livre))->response()->setStatusCode(201);
    }
}