<?php

declare(strict_types=1);

namespace App\Domain\Factory;

use App\Domain\Entity\FleetSet;
use App\Domain\Entity\Trailer;
use App\Domain\Entity\Truck;
use App\Domain\ValueObject\Uuid;

final readonly class FleetSetFactory
{
    public function create(
        Truck $truck,
        Trailer $trailer,
        int $driversCount = 0
    ): FleetSet {
        return new FleetSet(
            Uuid::generate(),
            $truck,
            $trailer,
            $driversCount
        );
    }

    public function createFromExisting(
        string $id,
        Truck $truck,
        Trailer $trailer,
        int $driversCount
    ): FleetSet {
        return new FleetSet(
            new Uuid($id),
            $truck,
            $trailer,
            $driversCount
        );
    }
}

