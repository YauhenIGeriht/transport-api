<?php

declare(strict_types=1);

namespace App\Domain\Strategy;

use App\Domain\Entity\FleetSet;
use App\Domain\Enum\FleetStatus;

/**
 * Strategy: Calculate status for a fleet set
 */
final readonly class FleetSetStatusStrategy implements FleetStatusStrategyInterface
{
    public function calculate(mixed $fleet): FleetStatus
    {
        if (!$fleet instanceof FleetSet) {
            throw new \InvalidArgumentException('Expected FleetSet instance');
        }

        if ($fleet->getTruck()->isInService() || $fleet->getTrailer()->inService) {
            return FleetStatus::DOWNTIME;
        }

        return $fleet->getDriversCount() > 0 
            ? FleetStatus::WORKS 
            : FleetStatus::FREE;
    }
}

