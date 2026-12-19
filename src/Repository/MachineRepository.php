<?php

namespace App\Repository;

use App\Entity\Machine;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Machine>
 */
class MachineRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Machine::class);
    }

    /**
     * @return Machine[]
     */
    public function findAvecPersonneEtInterventions(): array
    {
        return $this->createQueryBuilder('m')
            ->leftJoin('m.personne', 'p')
            ->addSelect('p')
            ->leftJoin('m.interventions', 'i')
            ->addSelect('i')
            ->orderBy('m.serie', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
