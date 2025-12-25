<?php

namespace App\Repository;

use App\Entity\ConnectionRequest;
use App\Entity\Conversation;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method User|null find($id, $lockMode = null, $lockVersion = null)
 * @method User|null findOneBy(array $criteria, array $orderBy = null)
 * @method User[]    findAll()
 * @method User[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class UserRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, User::class);
    }

    public function findOneByEmail(string $email): ?User
    {
        return $this->findOneBy(['email' => $email]);
    }

    // Find users where no relationship exosts with me
    public function findSuggestions(int $myId)
    {
        $qb = $this->createQueryBuilder('u');

        return $qb
            ->leftJoin(
                ConnectionRequest::class, 'req',
                'WITH',
                '(req.sender = :me AND req.receiver = u) OR (req.sender = u AND req.receiver = :me)'
            )
            ->leftJoin(
                Conversation::class, 'conv',
                'WITH',
                ':me MEMBER OF conv.participants AND u MEMBER OF conv.participants'
            )

            ->where('u.id != :me')
            ->andWhere("req.id IS NULL OR req.status = 'DECLINED'")
            ->andWhere('conv.id IS NULL')

            ->setParameter('me', $myId)
            ->getQuery()
            ->getResult();
    }
    // /**
    //  * @return User[] Returns an array of User objects
    //  */
    /*
    public function findByExampleField($value)
    {
        return $this->createQueryBuilder('u')
            ->andWhere('u.exampleField = :val')
            ->setParameter('val', $value)
            ->orderBy('u.id', 'ASC')
            ->setMaxResults(10)
            ->getQuery()
            ->getResult()
        ;
    }
    */

    /*
    public function findOneBySomeField($value): ?User
    {
        return $this->createQueryBuilder('u')
            ->andWhere('u.exampleField = :val')
            ->setParameter('val', $value)
            ->getQuery()
            ->getOneOrNullResult()
        ;
    }
    */
}
