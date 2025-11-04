<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Entity;

use App\Domain\Entity\FleetSet;
use App\Domain\Entity\Truck;
use App\Domain\Entity\Trailer;
use App\Domain\Enum\FleetStatus;
use App\Domain\Exception\InvalidDriverCountException;
use App\Domain\ValueObject\Uuid;
use PHPUnit\Framework\TestCase;

class FleetSetTest extends TestCase
{
    private Truck $truck;
    private Trailer $trailer;

    protected function setUp(): void
    {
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
            25000
        );
    }

    public function testFleetSetCreation(): void
    {
        $uuid = Uuid::generate();
        $fleetSet = new FleetSet($uuid, $this->truck, $this->trailer, 1);

        $this->assertEquals($uuid->getValue(), $fleetSet->getId()->getValue());
        $this->assertEquals(1, $fleetSet->getDriversCount());
        $this->assertTrue($fleetSet->isOperational());
    }

    public function testFleetSetStatusWithDriversAndOperational(): void
    {
        $fleetSet = new FleetSet(Uuid::generate(), $this->truck, $this->trailer, 2);
        $this->assertEquals(FleetStatus::WORKS, $fleetSet->getStatus());
    }

    public function testFleetSetStatusWithoutDrivers(): void
    {
        $fleetSet = new FleetSet(Uuid::generate(), $this->truck, $this->trailer, 0);
        $this->assertEquals(FleetStatus::FREE, $fleetSet->getStatus());
    }

    public function testFleetSetStatusWhenTruckInService(): void
    {
        $this->truck->setInService(true);
        $fleetSet = new FleetSet(Uuid::generate(), $this->truck, $this->trailer, 2);

        $this->assertEquals(FleetStatus::DOWNTIME, $fleetSet->getStatus());
        $this->assertFalse($fleetSet->isOperational());
    }

    public function testFleetSetStatusWhenTrailerInService(): void
    {
        $this->trailer->setInService(true);
        $fleetSet = new FleetSet(Uuid::generate(), $this->truck, $this->trailer, 2);

        $this->assertEquals(FleetStatus::DOWNTIME, $fleetSet->getStatus());
        $this->assertFalse($fleetSet->isOperational());
    }

    public function testInvalidDriverCountThrowsException(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        new FleetSet(Uuid::generate(), $this->truck, $this->trailer, 3);
    }

    public function testNegativeDriverCountThrowsException(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        new FleetSet(Uuid::generate(), $this->truck, $this->trailer, -1);
    }
}