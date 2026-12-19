<?php

namespace App\Repository;

use App\Entity\Personne;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Personne>
 */
class PersonneRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Personne::class);
    }

    /**
     * @return Personne[]
     */
    public function findAvecMachines(): array
    {
        return $this->createQueryBuilder('p')
            ->leftJoin('p.machines', 'm')
            ->addSelect('m')
            ->orderBy('p.nom', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findUneAvecMachinesEtInterventions(int $id): ?Personne
    {
        return $this->createQueryBuilder('p')
            ->leftJoin('p.machines', 'm')
            ->addSelect('m')
            ->leftJoin('m.interventions', 'i')
            ->addSelect('i')
            ->andWhere('p.id = :id')
            ->setParameter('id', $id)
            ->getQuery()
            ->getOneOrNullResult();
    }
}
