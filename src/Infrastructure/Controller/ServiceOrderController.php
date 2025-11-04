<?php

declare(strict_types=1);

namespace App\Infrastructure\Controller;

use App\Application\Query\GetServiceOrdersQuery;
use App\Application\Query\GetServiceOrdersQueryHandler;
use App\Domain\Enum\OrderStatus;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Serializer\SerializerInterface;

#[Route('/api')]
class ServiceOrderController extends AbstractController
{
    public function __construct(
        private readonly GetServiceOrdersQueryHandler $getServiceOrdersQueryHandler,
        private readonly SerializerInterface $serializer
    ) {
    }

    #[Route('/orders', name: 'get_orders', methods: ['GET'])]
    public function getOrders(Request $request): JsonResponse
    {
        $status = $request->query->get('status');
        $page = (int) ($request->query->get('page', 1));
        $limit = (int) ($request->query->get('limit', 20));

        $query = new GetServiceOrdersQuery(
            statusFilter: $status ? OrderStatus::from($status) : null,
            page: $page,
            limit: $limit
        );

        $paginationResult = $this->getServiceOrdersQueryHandler->handle($query);

        $json = $this->serializer->serialize([
            'data' => $paginationResult->items,
            'meta' => [
                'total' => $paginationResult->total,
                'page' => $paginationResult->page,
                'limit' => $paginationResult->limit,
                'total_pages' => $paginationResult->totalPages,
                'filters' => [
                    'status' => $status,
                ],
            ],
        ], 'json', [
            'datetime_format' => 'c',
        ]);

        return new JsonResponse($json, Response::HTTP_OK, [], true);
    }
}
