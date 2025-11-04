<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Entity;

use App\Domain\Entity\Truck;
use App\Domain\Enum\FleetStatus;
use App\Domain\ValueObject\Uuid;
use PHPUnit\Framework\TestCase;

class TruckTest extends TestCase
{
    public function testTruckCreation(): void
    {
        $uuid = Uuid::generate();
        $truck = new Truck(
            $uuid,
            'TRK-001',
            'Actros',
            'Mercedes-Benz'
        );

        $this->assertEquals($uuid->getValue(), $truck->getId()->getValue());
        $this->assertEquals('TRK-001', $truck->getRegistrationNumber());
        $this->assertEquals('Actros', $truck->getModel());
        $this->assertEquals('Mercedes-Benz', $truck->getBrand());
        $this->assertFalse($truck->isInService());
    }

    public function testTruckStatusWhenNotInService(): void
    {
        $truck = new Truck(
            Uuid::generate(),
            'TRK-001',
            'Actros',
            'Mercedes-Benz',
            false
        );

        $this->assertEquals(FleetStatus::FREE, $truck->getStatus());
    }

    public function testTruckStatusWhenInService(): void
    {
        $truck = new Truck(
            Uuid::generate(),
            'TRK-001',
            'Actros',
            'Mercedes-Benz',
            true
        );

        $this->assertEquals(FleetStatus::DOWNTIME, $truck->getStatus());
    }

    public function testSetInService(): void
    {
        $truck = new Truck(
            Uuid::generate(),
            'TRK-001',
            'Actros',
            'Mercedes-Benz'
        );

        $truck->setInService(true);
        $this->assertTrue($truck->isInService());
        $this->assertEquals(FleetStatus::DOWNTIME, $truck->getStatus());
    }
}