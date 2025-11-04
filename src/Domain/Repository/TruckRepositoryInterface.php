<?php

declare(strict_types=1);

namespace App\Domain\Repository;

use App\Domain\Entity\Truck;
use App\Domain\ValueObject\Uuid;

interface TruckRepositoryInterface
{
    /**
     * @return Truck[]
     */
    public function findAll(): array;

    public function findById(Uuid $id): ?Truck;

    public function save(Truck $truck): void;

    /**
     * @return array{items: Truck[], total: int}
     */
    public function findWithPagination(?string $statusFilter, int $offset, int $limit): array;
}