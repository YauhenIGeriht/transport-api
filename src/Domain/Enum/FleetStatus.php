<?php

declare(strict_types=1);

namespace App\Domain\Enum;

enum FleetStatus: string
{
    case WORKS = 'works';
    case FREE = 'free';
    case DOWNTIME = 'downtime';
}