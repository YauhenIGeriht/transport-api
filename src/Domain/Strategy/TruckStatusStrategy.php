<?php

declare(strict_types=1);

namespace App\Domain\Strategy;

use App\Domain\Entity\Truck;
use App\Domain\Enum\FleetStatus;

/**
 * Strategy: Calculate status for a truck
 */
final readonly class TruckStatusStrategy implements FleetStatusStrategyInterface
{
    public function calculate(mixed $fleet): FleetStatus
    {
        if (!$fleet instanceof Truck) {
            throw new \InvalidArgumentException('Expected Truck instance');
        }

        return $fleet->isInService() 
            ? FleetStatus::DOWNTIME 
            : FleetStatus::FREE;
    }
}

