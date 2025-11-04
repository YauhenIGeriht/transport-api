<?php

declare(strict_types=1);

namespace App\Application\Query;

use App\Application\DTO\Response\PaginationResult;
use App\Application\DTO\Response\ServiceOrderDTO;
use App\Domain\Repository\ServiceOrderRepositoryInterface;

final class GetServiceOrdersQueryHandler
{
    public function __construct(
        private readonly ServiceOrderRepositoryInterface $serviceOrderRepository
    ) {
    }

    public function handle(GetServiceOrdersQuery $query): PaginationResult
    {
        $ordersData = $this->serviceOrderRepository->findWithPagination(
            $query->statusFilter,
            $query->getOffset(),
            $query->limit
        );

        $result = [];
        foreach ($ordersData['items'] as $order) {
            $result[] = new ServiceOrderDTO(
                id: $order->getId()->getValue(),
                orderNumber: $order->getOrderNumber(),
                description: $order->getDescription(),
                status: $order->getStatus(),
                serviceTargetType: $order->getServiceTargetType(),
                serviceTargetId: $order->getServiceTargetId(),
                scheduledDate: $order->getScheduledDate(),
                completedDate: $order->getCompletedDate(),
                createdAt: $order->getCreatedAt(),
                updatedAt: $order->getUpdatedAt()
            );
        }

        return PaginationResult::create($result, $ordersData['total'], $query->page, $query->limit);
    }
}
