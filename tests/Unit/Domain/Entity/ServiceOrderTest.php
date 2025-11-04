<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Entity;

use App\Domain\Entity\FleetSet;
use App\Domain\Entity\ServiceOrder;
use App\Domain\Entity\Trailer;
use App\Domain\Entity\Truck;
use App\Domain\Enum\OrderStatus;
use App\Domain\ValueObject\Uuid;
use PHPUnit\Framework\TestCase;

class ServiceOrderTest extends TestCase
{
    private Truck $truck;
    private Trailer $trailer;
    private FleetSet $fleetSet;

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
            25000.0
        );

        $this->fleetSet = new FleetSet(
            Uuid::generate(),
            $this->truck,
            $this->trailer,
            2
        );
    }

    public function testServiceOrderCreationForTruck(): void
    {
        $uuid = Uuid::generate();
        $scheduledDate = new \DateTimeImmutable('+1 day');

        $order = ServiceOrder::forTruck(
            $uuid,
            'SO-001',
            'Engine maintenance',
            OrderStatus::PENDING,
            $this->truck,
            $scheduledDate
        );

        $this->assertEquals($uuid->getValue(), $order->getId()->getValue());
        $this->assertEquals('SO-001', $order->getOrderNumber());
        $this->assertEquals('Engine maintenance', $order->getDescription());
        $this->assertEquals(OrderStatus::PENDING, $order->getStatus());
        $this->assertEquals('truck', $order->getServiceTargetType());
        $this->assertEquals($this->truck->getId()->getValue(), $order->getServiceTargetId());
        $this->assertNull($order->getCompletedDate());
    }

    public function testServiceOrderStatusCompletion(): void
    {
        $order = ServiceOrder::forTruck(
            Uuid::generate(),
            'SO-001',
            'Test',
            OrderStatus::PENDING,
            $this->truck,
            new \DateTimeImmutable()
        );

        $order->complete();

        $this->assertEquals(OrderStatus::COMPLETED, $order->getStatus());
        $this->assertInstanceOf(\DateTimeImmutable::class, $order->getCompletedDate());
    }

    public function testServiceOrderHasCorrectTargetType(): void
    {
        $truckOrder = ServiceOrder::forTruck(
            Uuid::generate(),
            'SO-001',
            'Test',
            OrderStatus::PENDING,
            $this->truck,
            new \DateTimeImmutable()
        );
        
        $this->assertEquals('truck', $truckOrder->getServiceTargetType());

        $trailerOrder = ServiceOrder::forTrailer(
            Uuid::generate(),
            'SO-002',
            'Test',
            OrderStatus::PENDING,
            $this->trailer,
            new \DateTimeImmutable()
        );
        
        $this->assertEquals('trailer', $trailerOrder->getServiceTargetType());
    }
}

