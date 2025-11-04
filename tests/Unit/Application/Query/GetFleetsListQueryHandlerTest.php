<?php

declare(strict_types=1);

namespace App\Tests\Unit\Application\Query;

use App\Application\DTO\Response\FleetListItemDTO;
use App\Application\Query\GetFleetsListQuery;
use App\Application\Query\GetFleetsListQueryHandler;
use App\Domain\Entity\FleetSet;
use App\Domain\Entity\Trailer;
use App\Domain\Entity\Truck;
use App\Domain\Enum\FleetStatus;
use App\Domain\Enum\FleetType;
use App\Domain\Repository\FleetSetRepositoryInterface;
use App\Domain\Repository\TrailerRepositoryInterface;
use App\Domain\Repository\TruckRepositoryInterface;
use App\Domain\ValueObject\Uuid;
use PHPUnit\Framework\TestCase;

class GetFleetsListQueryHandlerTest extends TestCase
{
    private TruckRepositoryInterface $truckRepository;
    private TrailerRepositoryInterface $trailerRepository;
    private FleetSetRepositoryInterface $fleetSetRepository;
    private GetFleetsListQueryHandler $handler;

    protected function setUp(): void
    {
        $this->truckRepository = $this->createMock(TruckRepositoryInterface::class);
        $this->trailerRepository = $this->createMock(TrailerRepositoryInterface::class);
        $this->fleetSetRepository = $this->createMock(FleetSetRepositoryInterface::class);

        $this->handler = new GetFleetsListQueryHandler(
            $this->truckRepository,
            $this->trailerRepository,
            $this->fleetSetRepository
        );
    }

    public function testHandlerIsInstantiable(): void
    {
        $this->assertInstanceOf(GetFleetsListQueryHandler::class, $this->handler);
    }
}
