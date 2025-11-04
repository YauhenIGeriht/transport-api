<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use App\Domain\Enum\FleetStatus;
use App\Domain\ValueObject\Uuid;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'fleet_sets')]
#[ORM\HasLifecycleCallbacks]
class FleetSet
{
    #[ORM\Id]
    #[ORM\Column(type: 'string', length: 36)]
    private string $id;

    #[ORM\ManyToOne(targetEntity: Truck::class)]
    #[ORM\JoinColumn(name: 'truck_id', referencedColumnName: 'id', nullable: false)]
    private Truck $truck;

    #[ORM\ManyToOne(targetEntity: Trailer::class)]
    #[ORM\JoinColumn(name: 'trailer_id', referencedColumnName: 'id', nullable: false)]
    private Trailer $trailer;

    #[ORM\Column(type: 'integer', options: ['default' => 0])]
    private int $driversCount;

    #[ORM\Column(type: 'datetime_immutable')]
    private \DateTimeImmutable $createdAt;

    #[ORM\Column(type: 'datetime_immutable')]
    private \DateTimeImmutable $updatedAt;

    public function __construct(
        Uuid $id,
        Truck $truck,
        Trailer $trailer,
        int $driversCount = 0
    ) {
        if ($driversCount < 0 || $driversCount > 2) {
            throw new \InvalidArgumentException('Driver count must be between 0 and 2');
        }

        $this->id = $id->getValue();
        $this->truck = $truck;
        $this->trailer = $trailer;
        $this->driversCount = $driversCount;
    }

    public function getId(): Uuid
    {
        return new Uuid($this->id);
    }

    public function getTruck(): Truck
    {
        return $this->truck;
    }

    public function getTrailer(): Trailer
    {
        return $this->trailer;
    }

    public function getDriversCount(): int
    {
        return $this->driversCount;
    }

    public function setDriversCount(int $driversCount): void
    {
        if ($driversCount < 0 || $driversCount > 2) {
            throw new \InvalidArgumentException('Driver count must be between 0 and 2');
        }

        $this->driversCount = $driversCount;
    }

    public function getStatus(): FleetStatus
    {
        if ($this->truck->isInService() || $this->trailer->isInService()) {
            return FleetStatus::DOWNTIME;
        }

        return $this->driversCount > 0 ? FleetStatus::WORKS : FleetStatus::FREE;
    }

    public function isOperational(): bool
    {
        return !$this->truck->isInService() && !$this->trailer->isInService();
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): \DateTimeImmutable
    {
        return $this->updatedAt;
    }

    #[ORM\PrePersist]
    public function onPrePersist(): void
    {
        $this->createdAt = new \DateTimeImmutable();
        $this->updatedAt = new \DateTimeImmutable();
    }

    #[ORM\PreUpdate]
    public function onPreUpdate(): void
    {
        $this->updatedAt = new \DateTimeImmutable();
    }
}
