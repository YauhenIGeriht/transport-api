<?php

declare(strict_types=1);

namespace App\Domain\Specification;

/**
 * Abstract Specification with composite operations
 */
abstract class AbstractFleetSpecification implements FleetSpecificationInterface
{
    abstract public function isSatisfiedBy(mixed $fleet): bool;

    public function and(FleetSpecificationInterface $other): FleetSpecificationInterface
    {
        return new AndSpecification($this, $other);
    }

    public function or(FleetSpecificationInterface $other): FleetSpecificationInterface
    {
        return new OrSpecification($this, $other);
    }

    public function not(): FleetSpecificationInterface
    {
        return new NotSpecification($this);
    }
}
