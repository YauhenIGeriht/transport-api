<?php

declare(strict_types=1);

namespace App\Domain\Specification;

use App\Domain\Entity\FleetSet;
use App\Domain\Entity\Trailer;
use App\Domain\Entity\Truck;

/**
 * Specification: Fleet is operational (not in service)
 */
final class OperationalFleetSpecification extends AbstractFleetSpecification
{
    public function isSatisfiedBy(mixed $fleet): bool
    {
        return match (true) {
            $fleet instanceof FleetSet => !$fleet->getTruck()->isInService() && !$fleet->getTrailer()->isInService(),
            $fleet instanceof Truck => !$fleet->isInService(),
            $fleet instanceof Trailer => !$fleet->isInService(),
            default => false,
        };
    }
}
