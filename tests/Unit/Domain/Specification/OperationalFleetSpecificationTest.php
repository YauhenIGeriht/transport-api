<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Specification;

use App\Domain\Entity\FleetSet;
use App\Domain\Entity\Trailer;
use App\Domain\Entity\Truck;
use App\Domain\Specification\OperationalFleetSpecification;
use App\Domain\ValueObject\Uuid;
use PHPUnit\Framework\TestCase;

final class OperationalFleetSpecificationTest extends TestCase
{
    private OperationalFleetSpecification $spec;

    protected function setUp(): void
    {
        $this->spec = new OperationalFleetSpecification();
    }

    public function testSatisfiedByOperationalTruck(): void
    {
        $truck = new Truck(
            Uuid::generate(),
            'TRK-001',
            'Actros',
            'Mercedes-Benz',
            false
        );

        $this->assertTrue($this->spec->isSatisfiedBy($truck));
    }

    public function testNotSatisfiedByTruckInService(): void
    {
        $truck = new Truck(
            Uuid::generate(),
            'TRK-001',
            'Actros',
            'Mercedes-Benz',
            true
        );

        $this->assertFalse($this->spec->isSatisfiedBy($truck));
    }

    public function testSatisfiedByOperationalFleetSet(): void
    {
        $truck = new Truck(Uuid::generate(), 'TRK-001', 'Actros', 'Mercedes-Benz', false);
        $trailer = new Trailer(Uuid::generate(), 'TRL-001', 'Refrigerated', 25000.0, false);
        $fleetSet = new FleetSet(Uuid::generate(), $truck, $trailer, 2);

        $this->assertTrue($this->spec->isSatisfiedBy($fleetSet));
    }

    public function testNotSatisfiedByFleetSetWithTruckInService(): void
    {
        $truck = new Truck(Uuid::generate(), 'TRK-001', 'Actros', 'Mercedes-Benz', true);
        $trailer = new Trailer(Uuid::generate(), 'TRL-001', 'Refrigerated', 25000.0, false);
        $fleetSet = new FleetSet(Uuid::generate(), $truck, $trailer, 2);

        $this->assertFalse($this->spec->isSatisfiedBy($fleetSet));
    }

    public function testSpecificationComposition(): void
    {
        $truck1 = new Truck(Uuid::generate(), 'TRK-001', 'Actros', 'Mercedes-Benz', false);
        $truck2 = new Truck(Uuid::generate(), 'TRK-002', 'TGX', 'MAN', true);

        // Test NOT operator
        $notSpec = $this->spec->not();
        $this->assertFalse($notSpec->isSatisfiedBy($truck1));
        $this->assertTrue($notSpec->isSatisfiedBy($truck2));
    }
}

