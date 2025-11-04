<?php
declare(strict_types=1);

namespace App\Infrastructure\Repository;

use App\Domain\Entity\Trailer;
use App\Domain\Repository\TrailerRepositoryInterface;
use App\Domain\ValueObject\Uuid;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Trailer>
 */
class TrailerRepository extends ServiceEntityRepository implements TrailerRepositoryInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Trailer::class);
    }

    public function findAll(): array
    {
        return parent::findAll();
    }

    public function findById(Uuid $id): ?Trailer
    {
        return $this->find($id->getValue());
    }

    public function save(Trailer $trailer): void
    {
        $this->getEntityManager()->persist($trailer);
    }

    public function findWithPagination(?string $statusFilter, int $offset, int $limit): array
    {
        $qb = $this->createQueryBuilder('t');

        if ($statusFilter !== null) {
            // Filter by status based on inService field
            if ($statusFilter === 'downtime') {
                $qb->andWhere('t.inService = :inService')
                   ->setParameter('inService', true);
            } elseif ($statusFilter === 'free') {
                $qb->andWhere('t.inService = :inService')
                   ->setParameter('inService', false);
            }
            // 'works' status is not applicable to individual trailers
        }

        $qb->orderBy('t.createdAt', 'DESC');

        // Count total items
        $countQb = clone $qb;
        $total = (int) $countQb
            ->select('COUNT(t.id)')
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