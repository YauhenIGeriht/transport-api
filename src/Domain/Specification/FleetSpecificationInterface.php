<?php

declare(strict_types=1);

namespace App\Domain\Specification;

/**
 * Specification Pattern: Encapsulates business rules for fleet filtering
 */
interface FleetSpecificationInterface
{
    public function isSatisfiedBy(mixed $fleet): bool;
    
    public function and(FleetSpecificationInterface $other): FleetSpecificationInterface;
    
    public function or(FleetSpecificationInterface $other): FleetSpecificationInterface;
    
    public function not(): FleetSpecificationInterface;
}

