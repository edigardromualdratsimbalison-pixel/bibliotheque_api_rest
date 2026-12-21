<?php

namespace App\DTO;

class LivreDTO
{
    public function __construct(
        public string $titre,
        public string $auteur,
        public float $prix,
        public int $quantite,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self($data['titre'], $data['auteur'], (float) $data['prix'], (int) $data['quantite']);
    }

    public function toArray(): array
    {
        return [
            'titre'    => $this->titre,
            'auteur'   => $this->auteur,
            'prix'     => $this->prix,
            'quantite' => $this->quantite,
        ];
    }
}