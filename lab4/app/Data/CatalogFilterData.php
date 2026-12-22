<?php

namespace App\Data;

final readonly class CatalogFilterData
{
    public function __construct(
        public ?string $q, public ?string $category, public ?string $operation,
        public string $sort, public int $page, public int $perPage,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            $data['q'] ?? null, $data['category'] ?? null, $data['operation'] ?? null,
            $data['sort'] ?? 'newest', (int) ($data['page'] ?? 1), (int) ($data['per_page'] ?? 9)
        );
    }
}
