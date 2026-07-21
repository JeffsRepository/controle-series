<?php

namespace App\DTOs;

class SerieData
{
    public function __construct(
        public readonly string $nome,
        public readonly int $seasonsQty,
        public readonly int $episodesPerSeason,
        public readonly ?string $coverPath = null
    ){
    }

    public static function fromArray(array $data): self
    {
        return new self(
            nome: $data['nome'],
            seasonsQty: (int) $data['seasonsQty'],
            episodesPerSeason: (int) $data['episodesPerSeason'],
            coverPath: $data['cover'] ?? null
        );
    }
}