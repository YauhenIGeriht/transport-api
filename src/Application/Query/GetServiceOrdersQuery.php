<?php

declare(strict_types=1);

namespace App\Application\Query;

final class GetServiceOrdersQuery
{
    public function __construct(
        public readonly ?string $statusFilter = null,
        public readonly int $page = 1,
        public readonly int $limit = 20
    ) {
    }

    public function getOffset(): int
    {
        return ($this->page - 1) * $this->limit;
    }
}