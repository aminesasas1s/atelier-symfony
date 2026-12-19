<?php
namespace App\Service;
use App\Entity\Intervention;
use Doctrine\ORM\EntityManagerInterface;
class ClotureIntervention
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private Notificateur $notificateur
    ) {
    }
    public function cloturer(Intervention $intervention): void
    {
        // 1. Changer le statut
        $intervention->setStatut('clos');
        // 2. Enregistrer dans la base de données
        $this->entityManager->persist($intervention);
        $this->entityManager->flush();
        // 3. Récupérer la machine et son propriétaire
        $machine = $intervention->getMachine();
        $personne = $machine->getPersonne();
        // 4. Préparer le message
        $message = 'Votre machine ' . $machine->getSerie()
            . ' est réparée.';
        // 5. Prévenir le propriétaire
        $this->notificateur->prevenir($personne, $message);
    }
}
