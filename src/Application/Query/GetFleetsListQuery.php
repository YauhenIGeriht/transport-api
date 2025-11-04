<?php

declare(strict_types=1);

namespace App\Application\Query;

use App\Domain\Enum\FleetStatus;
use App\Domain\Enum\FleetType;

final readonly class GetFleetsListQuery
{
    public function __construct(
        public ?FleetStatus $statusFilter = null,
        public ?FleetType $typeFilter = null,
        public int $page = 1,
        public int $limit = 20
    ) {
    }

    public function getOffset(): int
    {
        return ($this->page - 1) * $this->limit;
    }
}
