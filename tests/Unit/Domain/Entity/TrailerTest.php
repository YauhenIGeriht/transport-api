<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Entity;

use App\Domain\Entity\Trailer;
use App\Domain\Enum\FleetStatus;
use App\Domain\ValueObject\Uuid;
use PHPUnit\Framework\TestCase;

class TrailerTest extends TestCase
{
    public function testTrailerCreation(): void
    {
        $uuid = Uuid::generate();
        $trailer = new Trailer(
            $uuid,
            'TRL-001',
            'Refrigerated',
            25000.0
        );

        $this->assertEquals($uuid->getValue(), $trailer->getId()->getValue());
        $this->assertEquals('TRL-001', $trailer->getRegistrationNumber());
        $this->assertEquals('Refrigerated', $trailer->getType());
        $this->assertEquals(25000.0, $trailer->getCapacity());
        $this->assertFalse($trailer->isInService());
    }

    public function testTrailerStatusWhenNotInService(): void
    {
        $trailer = new Trailer(
            Uuid::generate(),
            'TRL-001',
            'Flatbed',
            28000.0,
            false
        );

        $this->assertEquals(FleetStatus::FREE, $trailer->getStatus());
    }

    public function testTrailerStatusWhenInService(): void
    {
        $trailer = new Trailer(
            Uuid::generate(),
            'TRL-001',
            'Container',
            30000.0,
            true
        );

        $this->assertEquals(FleetStatus::DOWNTIME, $trailer->getStatus());
    }

    public function testSetInService(): void
    {
        $trailer = new Trailer(
            Uuid::generate(),
            'TRL-001',
            'Tanker',
            22000.0
        );

        $trailer->setInService(true);
        $this->assertTrue($trailer->isInService());
        $this->assertEquals(FleetStatus::DOWNTIME, $trailer->getStatus());
    }
}

