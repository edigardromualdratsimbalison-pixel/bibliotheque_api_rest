<?php

namespace App\Services;

use App\DTO\LivreDTO;
use App\Models\Livre;
use Illuminate\Database\Eloquent\Collection;

class LivreService
{
    public function all(): Collection
    {
        return Livre::all();
    }

    public function find(int $id): ?Livre
    {
        return Livre::find($id);
    }

    public function create(LivreDTO $dto): Livre
    {
        return Livre::create($dto->toArray());
    }
}