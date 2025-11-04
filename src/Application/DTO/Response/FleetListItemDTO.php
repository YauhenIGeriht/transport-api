<?php

declare(strict_types=1);

namespace App\Application\DTO\Response;

use App\Domain\Enum\FleetStatus;

final readonly class FleetListItemDTO
{
    public function __construct(
        public string $id,
        public string $type,
        public FleetStatus $status,
        public array $details,
        public ?\DateTimeImmutable $createdAt = null,
        public ?\DateTimeImmutable $updatedAt = null
    ) {
    }
}

