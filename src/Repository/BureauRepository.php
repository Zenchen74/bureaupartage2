<?php

namespace App\Repository;

use App\Entity\Bureau;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Bureau>
 */
class BureauRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Bureau::class);
    }

    /**
     * Retourne les bureaux sans réservation pour la date donnée, avec leur salle chargée.
     *
     * @return Bureau[]
     */
    public function findDisponibles(\DateTimeImmutable $date): array
    {
        return $this->createQueryBuilder('b')
            ->addSelect('s')
            ->join('b.salle', 's')
            ->leftJoin('b.reservations', 'r', 'WITH', 'r.date = :date')
            ->andWhere('r.id IS NULL')
            ->setParameter('date', $date)
            ->orderBy('s.nom', 'ASC')
            ->addOrderBy('b.code', 'ASC')
            ->getQuery()
            ->getResult()
        ;
    }
}
