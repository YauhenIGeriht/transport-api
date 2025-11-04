<?php
declare(strict_types=1);

namespace App\Infrastructure\Repository;

use App\Domain\Entity\FleetSet;
use App\Domain\Repository\FleetSetRepositoryInterface;
use App\Domain\ValueObject\Uuid;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<FleetSet>
 */
class FleetSetRepository extends ServiceEntityRepository implements FleetSetRepositoryInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, FleetSet::class);
    }

    public function findAll(): array
    {
        return parent::findAll();
    }

    public function findById(Uuid $id): ?FleetSet
    {
        return $this->find($id->getValue());
    }

    public function save(FleetSet $fleetSet): void
    {
        $this->getEntityManager()->persist($fleetSet);
    }

    public function findWithPagination(?string $statusFilter, int $offset, int $limit): array
    {
        $qb = $this->createQueryBuilder('fs')
            ->leftJoin('fs.truck', 't')
            ->leftJoin('fs.trailer', 'tr')
            ->addSelect('t', 'tr'); // Eager loading to avoid N+1 problem

        if ($statusFilter !== null) {
            // Filter by status
            if ($statusFilter === 'downtime') {
                $qb->andWhere('t.inService = :inServiceTrue OR tr.inService = :inServiceTrue')
                   ->setParameter('inServiceTrue', true);
            } elseif ($statusFilter === 'free') {
                $qb->andWhere('t.inService = :inServiceFalse AND tr.inService = :inServiceFalse AND fs.driversCount = :driversZero')
                   ->setParameter('inServiceFalse', false)
                   ->setParameter('driversZero', 0);
            } elseif ($statusFilter === 'works') {
                $qb->andWhere('t.inService = :inServiceFalse AND tr.inService = :inServiceFalse AND fs.driversCount > :driversZero')
                   ->setParameter('inServiceFalse', false)
                   ->setParameter('driversZero', 0);
            }
        }

        $qb->orderBy('fs.createdAt', 'DESC');

        // Count total items
        $countQb = clone $qb;
        $total = (int) $countQb
            ->select('COUNT(fs.id)')
            ->getQuery()
            ->getSingleScalarResult();

        // Fetch items with pagination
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