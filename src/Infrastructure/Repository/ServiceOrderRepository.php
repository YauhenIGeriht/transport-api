<?php
declare(strict_types=1);

namespace App\Infrastructure\Repository;

use App\Domain\Entity\ServiceOrder;
use App\Domain\Repository\ServiceOrderRepositoryInterface;
use App\Domain\ValueObject\Uuid;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ServiceOrder>
 */
class ServiceOrderRepository extends ServiceEntityRepository implements ServiceOrderRepositoryInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ServiceOrder::class);
    }

    public function findAll(): array
    {
        return parent::findAll();
    }

    public function findById(Uuid $id): ?ServiceOrder
    {
        return $this->find($id->getValue());
    }

    public function save(ServiceOrder $order): void
    {
        $this->getEntityManager()->persist($order);
    }

    public function findWithPagination(?string $statusFilter, int $offset, int $limit): array
    {
        $qb = $this->createQueryBuilder('so')
            ->leftJoin('so.truck', 't')
            ->leftJoin('so.trailer', 'tr')
            ->leftJoin('so.fleetSet', 'fs')
            ->addSelect('t', 'tr', 'fs');

        if ($statusFilter !== null) {
            $qb->andWhere('so.status = :status')
               ->setParameter('status', $statusFilter);
        }

        $qb->orderBy('so.scheduledDate', 'DESC');

        $countQb = clone $qb;
        $total = (int) $countQb
            ->select('COUNT(so.id)')
            ->getQuery()
            ->getSingleScalarResult();

        $items = $qb
            ->setFirstResult($offset)
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();

        return [
            'items' => $items,
            'total' => $total,
        ];
    }
}