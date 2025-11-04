<?php

declare(strict_types=1);

namespace App\Domain\Specification;

final class NotSpecification extends AbstractFleetSpecification
{
    public function __construct(
        private readonly FleetSpecificationInterface $spec
    ) {
    }

    public function isSatisfiedBy(mixed $fleet): bool
    {
        return !$this->spec->isSatisfiedBy($fleet);
    }
}
