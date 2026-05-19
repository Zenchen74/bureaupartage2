<?php

namespace App\Repository;

use App\Entity\Reservation;
use App\Entity\Salle;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Reservation>
 */
class ReservationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Reservation::class);
    }

    /**
     * Réservations à venir (aujourd'hui inclus) pour un utilisateur, triées par date.
     *
     * @return Reservation[]
     */
    public function findAVenirPourUser(User $user): array
    {
        return $this->createQueryBuilder('r')
            ->addSelect('b', 's')
            ->join('r.bureau', 'b')
            ->join('b.salle', 's')
            ->andWhere('r.user = :user')
            ->andWhere('r.date >= :today')
            ->setParameter('user', $user)
            ->setParameter('today', new \DateTimeImmutable('today'))
            ->orderBy('r.date', 'ASC')
            ->getQuery()
            ->getResult()
        ;
    }

    /**
     * Toutes les réservations d'une salle, triées par date.
     *
     * @return Reservation[]
     */
    public function findBySalleSortedByDate(Salle $salle): array
    {
        return $this->createQueryBuilder('r')
            ->addSelect('b', 'u')
            ->join('r.bureau', 'b')
            ->join('r.user', 'u')
            ->andWhere('b.salle = :salle')
            ->setParameter('salle', $salle)
            ->orderBy('r.date', 'ASC')
            ->getQuery()
            ->getResult()
        ;
    }
}
