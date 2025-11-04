<?php

declare(strict_types=1);

namespace App\Infrastructure\Controller;

use App\Application\DTO\Request\GetFleetsRequest;
use App\Application\Query\GetFleetsListQuery;
use App\Application\Query\GetFleetsListQueryHandler;
use App\Domain\Enum\FleetStatus;
use App\Domain\Enum\FleetType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Serializer\SerializerInterface;

#[Route('/api')]
final class FleetController extends AbstractController
{
    public function __construct(
        private readonly GetFleetsListQueryHandler $getFleetsListQueryHandler,
        private readonly SerializerInterface $serializer
    ) {
    }

    #[Route('/fleets', name: 'get_fleets', methods: ['GET'])]
    public function getFleets(Request $request): JsonResponse
    {
        $status = $request->query->get('status');
        $type = $request->query->get('type');
        $page = (int) ($request->query->get('page', 1));
        $limit = (int) ($request->query->get('limit', 20));

        $query = new GetFleetsListQuery(
            statusFilter: $status ? FleetStatus::from($status) : null,
            typeFilter: $type ? FleetType::from($type) : null,
            page: $page,
            limit: $limit
        );

        $paginationResult = $this->getFleetsListQueryHandler->handle($query);

        $json = $this->serializer->serialize([
            'data' => $paginationResult->items,
            'meta' => [
                'total' => $paginationResult->total,
                'page' => $paginationResult->page,
                'limit' => $paginationResult->limit,
                'total_pages' => $paginationResult->totalPages,
                'filters' => [
                    'status' => $status,
                    'type' => $type,
                ],
            ],
        ], 'json', [
            'datetime_format' => 'c',
        ]);

        return new JsonResponse($json, Response::HTTP_OK, [], true);
    }
}
