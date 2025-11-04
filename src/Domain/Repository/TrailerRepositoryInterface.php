<?php

declare(strict_types=1);

namespace App\Domain\Repository;

use App\Domain\Entity\Trailer;
use App\Domain\ValueObject\Uuid;

interface TrailerRepositoryInterface
{
    /**
     * @return Trailer[]
     */
    public function findAll(): array;

    public function findById(Uuid $id): ?Trailer;

    public function save(Trailer $trailer): void;

    /**
     * @return array{items: Trailer[], total: int}
     */
    public function findWithPagination(?string $statusFilter, int $offset, int $limit): array;
}