<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use App\Domain\Enum\FleetStatus;
use App\Domain\ValueObject\Uuid;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'trailers')]
#[ORM\HasLifecycleCallbacks]
class Trailer
{
    #[ORM\Id]
    #[ORM\Column(type: 'string', length: 36)]
    private string $id;

    #[ORM\Column(type: 'string', length: 50, unique: true)]
    private string $registrationNumber;

    #[ORM\Column(type: 'string', length: 100)]
    private string $type;

    #[ORM\Column(type: 'float')]
    private float $capacity;

    #[ORM\Column(type: 'boolean', options: ['default' => false])]
    private bool $inService;

    #[ORM\Column(type: 'datetime_immutable')]
    private \DateTimeImmutable $createdAt;

    #[ORM\Column(type: 'datetime_immutable')]
    private \DateTimeImmutable $updatedAt;

    public function __construct(
        Uuid $id,
        string $registrationNumber,
        string $type,
        float $capacity,
        bool $inService = false
    ) {
        $this->id = $id->getValue();
        $this->registrationNumber = $registrationNumber;
        $this->type = $type;
        $this->capacity = $capacity;
        $this->inService = $inService;
    }

    public function getId(): Uuid
    {
        return new Uuid($this->id);
    }

    public function getRegistrationNumber(): string
    {
        return $this->registrationNumber;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getCapacity(): float
    {
        return $this->capacity;
    }

    public function isInService(): bool
    {
        return $this->inService;
    }

    public function setInService(bool $inService): void
    {
        $this->inService = $inService;
    }

    public function getStatus(): FleetStatus
    {
        return $this->inService ? FleetStatus::DOWNTIME : FleetStatus::FREE;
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
