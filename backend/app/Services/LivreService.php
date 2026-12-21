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

        public function update(Livre $livre, array $data): Livre
    {
        $livre->update($data);

        return $livre;
    }

    public function delete(Livre $livre): void
    {
        $livre->delete();
    }
}