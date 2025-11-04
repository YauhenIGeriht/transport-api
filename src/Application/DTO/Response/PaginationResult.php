<?php

declare(strict_types=1);

namespace App\Application\DTO\Response;

final readonly class PaginationResult
{
    /**
     * @param array<mixed> $items
     */
    public function __construct(
        public array $items,
        public int $total,
        public int $page,
        public int $limit,
        public int $totalPages
    ) {
    }

    public static function create(array $items, int $total, int $page, int $limit): self
    {
        $totalPages = (int) ceil($total / $limit);

        return new self($items, $total, $page, $limit, $totalPages);
    }
}

