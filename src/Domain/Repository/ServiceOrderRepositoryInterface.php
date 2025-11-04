<?php

declare(strict_types=1);

namespace App\Domain\Repository;

use App\Domain\Entity\ServiceOrder;
use App\Domain\ValueObject\Uuid;

interface ServiceOrderRepositoryInterface
{
    /**
     * @return ServiceOrder[]
     */
    public function findAll(): array;

    public function findById(Uuid $id): ?ServiceOrder;

    public function save(ServiceOrder $order): void;

    /**
     * @return array{items: ServiceOrder[], total: int}
     */
    public function findWithPagination(?string $statusFilter, int $offset, int $limit): array;
}