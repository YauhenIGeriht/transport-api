<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use App\Domain\Enum\OrderStatus;
use App\Domain\ValueObject\Uuid;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'service_orders')]
#[ORM\HasLifecycleCallbacks]
class ServiceOrder
{
    #[ORM\Id]
    #[ORM\Column(type: 'string', length: 36)]
    private string $id;

    #[ORM\Column(type: 'string', length: 50, unique: true)]
    private string $orderNumber;

    #[ORM\Column(type: 'text')]
    private string $description;

    #[ORM\Column(type: 'string', length: 20)]
    private string $status;

    #[ORM\ManyToOne(targetEntity: Truck::class)]
    #[ORM\JoinColumn(name: 'truck_id', referencedColumnName: 'id', nullable: true)]
    private ?Truck $truck = null;

    #[ORM\ManyToOne(targetEntity: Trailer::class)]
    #[ORM\JoinColumn(name: 'trailer_id', referencedColumnName: 'id', nullable: true)]
    private ?Trailer $trailer = null;

    #[ORM\ManyToOne(targetEntity: FleetSet::class)]
    #[ORM\JoinColumn(name: 'fleet_set_id', referencedColumnName: 'id', nullable: true)]
    private ?FleetSet $fleetSet = null;

    #[ORM\Column(type: 'datetime_immutable')]
    private \DateTimeImmutable $scheduledDate;

    #[ORM\Column(type: 'datetime_immutable', nullable: true)]
    private ?\DateTimeImmutable $completedDate = null;

    #[ORM\Column(type: 'datetime_immutable')]
    private \DateTimeImmutable $createdAt;

    #[ORM\Column(type: 'datetime_immutable')]
    private \DateTimeImmutable $updatedAt;

    private function __construct(
        Uuid $id,
        string $orderNumber,
        string $description,
        OrderStatus $status,
        \DateTimeImmutable $scheduledDate
    ) {
        $this->id = $id->getValue();
        $this->orderNumber = $orderNumber;
        $this->description = $description;
        $this->status = $status->value;
        $this->scheduledDate = $scheduledDate;
    }

    public static function forTruck(
        Uuid $id,
        string $orderNumber,
        string $description,
        OrderStatus $status,
        Truck $truck,
        \DateTimeImmutable $scheduledDate
    ): self {
        $order = new self($id, $orderNumber, $description, $status, $scheduledDate);
        $order->truck = $truck;
        return $order;
    }

    public static function forTrailer(
        Uuid $id,
        string $orderNumber,
        string $description,
        OrderStatus $status,
        Trailer $trailer,
        \DateTimeImmutable $scheduledDate
    ): self {
        $order = new self($id, $orderNumber, $description, $status, $scheduledDate);
        $order->trailer = $trailer;
        return $order;
    }

    public static function forFleetSet(
        Uuid $id,
        string $orderNumber,
        string $description,
        OrderStatus $status,
        FleetSet $fleetSet,
        \DateTimeImmutable $scheduledDate
    ): self {
        $order = new self($id, $orderNumber, $description, $status, $scheduledDate);
        $order->fleetSet = $fleetSet;
        return $order;
    }

    public function getId(): Uuid
    {
        return new Uuid($this->id);
    }

    public function getOrderNumber(): string
    {
        return $this->orderNumber;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getStatus(): OrderStatus
    {
        return OrderStatus::from($this->status);
    }

    public function setStatus(OrderStatus $status): void
    {
        $this->status = $status->value;
    }

    public function getTruck(): ?Truck
    {
        return $this->truck;
    }

    public function getTrailer(): ?Trailer
    {
        return $this->trailer;
    }

    public function getFleetSet(): ?FleetSet
    {
        return $this->fleetSet;
    }

    public function getScheduledDate(): \DateTimeImmutable
    {
        return $this->scheduledDate;
    }

    public function getCompletedDate(): ?\DateTimeImmutable
    {
        return $this->completedDate;
    }

    public function complete(): void
    {
        $this->status = OrderStatus::COMPLETED->value;
        $this->completedDate = new \DateTimeImmutable();
    }

    public function getServiceTargetType(): string
    {
        if ($this->truck !== null) {
            return 'truck';
        }

        if ($this->trailer !== null) {
            return 'trailer';
        }

        if ($this->fleetSet !== null) {
            return 'fleet_set';
        }

        throw new \LogicException('Service order must have at least one target');
    }

    public function getServiceTargetId(): string
    {
        if ($this->truck !== null) {
            return $this->truck->getId()->getValue();
        }

        if ($this->trailer !== null) {
            return $this->trailer->getId()->getValue();
        }

        if ($this->fleetSet !== null) {
            return $this->fleetSet->getId()->getValue();
        }

        throw new \LogicException('Service order must have at least one target');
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
