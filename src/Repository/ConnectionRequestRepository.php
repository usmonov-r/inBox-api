<?php

namespace App\Repository;

use App\Entity\ConnectionRequest;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ConnectionRequest>
 */
class ConnectionRequestRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ConnectionRequest::class);
    }

    public function findByReceiverAndStatus(int $myId) {
        return $this->createQueryBuilder('cr')
            ->where('cr.receiver = :me')
            ->andWhere('cr.status = :status')
            ->setParameter('me', $myId)
            ->setParameter('status', 'PENDING')
            ->orderBy('cr.id', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findByMySends(int $myId) {
        return $this->createQueryBuilder('cr')
            ->where('cr.sender = :me')
            ->andWhere('cr.status = :status')
            ->setParameter('me', $myId)
            ->setParameter('status', 'PENDING')
            ->orderBy('cr.id', 'DESC')
            ->getQuery()
            ->getResult();
    }

    //    /**
    //     * @return ConnectionRequest[] Returns an array of ConnectionRequest objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('c')
    //            ->andWhere('c.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('c.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?ConnectionRequest
    //    {
    //        return $this->createQueryBuilder('c')
    //            ->andWhere('c.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
