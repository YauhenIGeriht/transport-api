<?php

declare(strict_types=1);

namespace App\Domain\Strategy;

use App\Domain\Enum\FleetStatus;

/**
 * Strategy Pattern: Different algorithms for calculating fleet status
 */
interface FleetStatusStrategyInterface
{
    public function calculate(mixed $fleet): FleetStatus;
}

