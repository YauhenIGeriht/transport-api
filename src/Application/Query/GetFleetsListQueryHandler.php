<?php

declare(strict_types=1);

namespace App\Application\Query;

use App\Application\DTO\Response\FleetListItemDTO;
use App\Application\DTO\Response\PaginationResult;
use App\Domain\Entity\FleetSet;
use App\Domain\Entity\Trailer;
use App\Domain\Entity\Truck;
use App\Domain\Enum\FleetType;
use App\Domain\Repository\FleetSetRepositoryInterface;
use App\Domain\Repository\TrailerRepositoryInterface;
use App\Domain\Repository\TruckRepositoryInterface;

final readonly class GetFleetsListQueryHandler
{
    public function __construct(
        private TruckRepositoryInterface $truckRepository,
        private TrailerRepositoryInterface $trailerRepository,
        private FleetSetRepositoryInterface $fleetSetRepository
    ) {
    }

    public function handle(GetFleetsListQuery $query): PaginationResult
    {
        $items = [];
        $total = 0;

        $statusFilter = $query->statusFilter?->value;

        match ($query->typeFilter) {
            FleetType::TRUCK => $this->addTrucks($items, $total, $statusFilter, $query),
            FleetType::TRAILER => $this->addTrailers($items, $total, $statusFilter, $query),
            FleetType::FLEET_SET => $this->addFleetSets($items, $total, $statusFilter, $query),
            null => $this->addAllTypes($items, $total, $statusFilter, $query),
        };

        return PaginationResult::create($items, $total, $query->page, $query->limit);
    }

    private function addTrucks(array &$items, int &$total, ?string $statusFilter, GetFleetsListQuery $query): void
    {
        $data = $this->truckRepository->findWithPagination($statusFilter, $query->getOffset(), $query->limit);
        
        foreach ($data['items'] as $truck) {
            $items[] = $this->createTruckDTO($truck);
        }
        
        $total += $data['total'];
    }

    private function addTrailers(array &$items, int &$total, ?string $statusFilter, GetFleetsListQuery $query): void
    {
        $data = $this->trailerRepository->findWithPagination($statusFilter, $query->getOffset(), $query->limit);
        
        foreach ($data['items'] as $trailer) {
            $items[] = $this->createTrailerDTO($trailer);
        }
        
        $total += $data['total'];
    }

    private function addFleetSets(array &$items, int &$total, ?string $statusFilter, GetFleetsListQuery $query): void
    {
        $data = $this->fleetSetRepository->findWithPagination($statusFilter, $query->getOffset(), $query->limit);
        
        foreach ($data['items'] as $fleetSet) {
            $items[] = $this->createFleetSetDTO($fleetSet);
        }
        
        $total += $data['total'];
    }

    private function addAllTypes(array &$items, int &$total, ?string $statusFilter, GetFleetsListQuery $query): void
    {
        $this->addTrucks($items, $total, $statusFilter, $query);
        $this->addTrailers($items, $total, $statusFilter, $query);
        $this->addFleetSets($items, $total, $statusFilter, $query);
    }

    private function createTruckDTO(Truck $truck): FleetListItemDTO
    {
        return new FleetListItemDTO(
            id: $truck->getId()->getValue(),
            type: 'truck',
            status: $truck->getStatus(),
            details: [
                'registration_number' => $truck->getRegistrationNumber(),
                'brand' => $truck->getBrand(),
                'model' => $truck->getModel(),
                'in_service' => $truck->isInService(),
            ],
            createdAt: $truck->getCreatedAt(),
            updatedAt: $truck->getUpdatedAt()
        );
    }

    private function createTrailerDTO(Trailer $trailer): FleetListItemDTO
    {
        return new FleetListItemDTO(
            id: $trailer->getId()->getValue(),
            type: 'trailer',
            status: $trailer->getStatus(),
            details: [
                'registration_number' => $trailer->getRegistrationNumber(),
                'type' => $trailer->getType(),
                'capacity' => $trailer->getCapacity(),
                 'in_service' => $trailer->isInService(),
            ],
            createdAt: $trailer->getCreatedAt(),
            updatedAt: $trailer->getUpdatedAt()
        );
    }

    private function createFleetSetDTO(FleetSet $fleetSet): FleetListItemDTO
    {
        return new FleetListItemDTO(
            id: $fleetSet->getId()->getValue(),
            type: 'fleet_set',
            status: $fleetSet->getStatus(),
            details: [
                'truck_id' => $fleetSet->getTruck()->getId()->getValue(),
                'truck_registration' => $fleetSet->getTruck()->getRegistrationNumber(),
                'trailer_id' => $fleetSet->getTrailer()->getId()->getValue(),
                'trailer_registration' => $fleetSet->getTrailer()->getRegistrationNumber(),
                'drivers_count' => $fleetSet->getDriversCount(),
                'is_operational' => $fleetSet->isOperational(),
            ],
            createdAt: $fleetSet->getCreatedAt(),
            updatedAt: $fleetSet->getUpdatedAt()
        );
    }
}
