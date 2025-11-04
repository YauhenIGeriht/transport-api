<?php

declare(strict_types=1);

namespace App\Application\Builder;

/**
 * Builder Pattern with PHP 8.4 Property Hooks
 * Fluent interface for building query criteria
 */
final class QueryCriteriaBuilder
{
    private ?string $statusFilter = null;
    private ?string $typeFilter = null;
    private int $page = 1;
    private int $limit = 20;
    private array $orderBy = [];

    public function withStatus(?string $status): self
    {
        $this->statusFilter = $status;
        return $this;
    }

    public function withType(?string $type): self
    {
        $this->typeFilter = $type;
        return $this;
    }

    public function withPage(int $page): self
    {
        $this->page = max(1, $page);
        return $this;
    }

    public function withLimit(int $limit): self
    {
        $this->limit = max(1, min(100, $limit));
        return $this;
    }

    public function orderBy(string $field, string $direction = 'DESC'): self
    {
        $this->orderBy[$field] = $direction;
        return $this;
    }

    public ?string $status {
        get => $this->statusFilter;
    }

    public ?string $type {
        get => $this->typeFilter;
    }

    public int $currentPage {
        get => $this->page;
    }

    public int $itemsPerPage {
        get => $this->limit;
    }

    public int $offset {
        get => ($this->page - 1) * $this->limit;
    }

    public array $ordering {
        get => $this->orderBy;
    }

    public static function create(): self
    {
        return new self();
    }
}
