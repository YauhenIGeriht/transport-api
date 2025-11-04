<?php

declare(strict_types=1);

namespace App\Domain\Specification;

final class AndSpecification extends AbstractFleetSpecification
{
    public function __construct(
        private readonly FleetSpecificationInterface $left,
        private readonly FleetSpecificationInterface $right
    ) {
    }

    public function isSatisfiedBy(mixed $fleet): bool
    {
        return $this->left->isSatisfiedBy($fleet) && $this->right->isSatisfiedBy($fleet);
    }
}
