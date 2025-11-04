<?php

declare(strict_types=1);

namespace App\Domain\Repository;

use App\Domain\Entity\FleetSet;
use App\Domain\ValueObject\Uuid;

interface FleetSetRepositoryInterface
{
    /**
     * @return FleetSet[]
     */
    public function findAll(): array;

    public function findById(Uuid $id): ?FleetSet;

    public function save(FleetSet $fleetSet): void;

    /**
     * @return array{items: FleetSet[], total: int}
     */
    public function findWithPagination(?string $statusFilter, int $offset, int $limit): array;
}