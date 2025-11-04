<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Factory;

use App\Domain\Entity\Trailer;
use App\Domain\Entity\Truck;
use App\Domain\Factory\FleetSetFactory;
use App\Domain\ValueObject\Uuid;
use PHPUnit\Framework\TestCase;

final class FleetSetFactoryTest extends TestCase
{
    private FleetSetFactory $factory;
    private Truck $truck;
    private Trailer $trailer;

    protected function setUp(): void
    {
        $this->factory = new FleetSetFactory();
        $this->truck = new Truck(
            Uuid::generate(),
            'TRK-001',
            'Actros',
            'Mercedes-Benz'
        );
        $this->trailer = new Trailer(
            Uuid::generate(),
            'TRL-001',
            'Refrigerated',
            25000.0
        );
    }

    public function testCreateGeneratesNewFleetSet(): void
    {
        $fleetSet = $this->factory->create($this->truck, $this->trailer, 2);

        $this->assertNotNull($fleetSet->getId());
        $this->assertEquals($this->truck, $fleetSet->getTruck());
        $this->assertEquals($this->trailer, $fleetSet->getTrailer());
        $this->assertEquals(2, $fleetSet->getDriversCount());
    }

    public function testCreateFromExistingUsesProvidedId(): void
    {
        $id = Uuid::generate()->getValue();
        $fleetSet = $this->factory->createFromExisting($id, $this->truck, $this->trailer, 1);

        $this->assertEquals($id, $fleetSet->getId()->getValue());
    }
}

