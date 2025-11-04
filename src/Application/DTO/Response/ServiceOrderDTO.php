<?php

declare(strict_types=1);

namespace App\Application\DTO\Response;

use App\Domain\Enum\OrderStatus;

final readonly class ServiceOrderDTO
{
    public function __construct(
        public string $id,
        public string $orderNumber,
        public string $description,
        public OrderStatus $status,
        public string $serviceTargetType,
        public string $serviceTargetId,
        public \DateTimeImmutable $scheduledDate,
        public ?\DateTimeImmutable $completedDate = null,
        public ?\DateTimeImmutable $createdAt = null,
        public ?\DateTimeImmutable $updatedAt = null
    ) {
    }
}

