<?php

namespace App\DataFixtures;

use App\Entity\Intervention;
use App\Entity\Machine;
use App\Entity\Personne;
use App\Entity\Piece;
use App\Entity\User;
use App\Factory\InterventionFactory;
use App\Factory\MachineFactory;
use App\Factory\PersonneFactory;
use App\Factory\PieceFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(private UserPasswordHasherInterface $hasher)
    {
    }

    public function load(ObjectManager $manager): void
    {
        // --- Personnes ---
        $nadia = new Personne();
        $nadia->setNom('Nadia');
        $nadia->setTelephone('0600000001');
        $manager->persist($nadia);

        $karim = new Personne();
        $karim->setNom('Karim');
        $karim->setTelephone('0600000002');
        $manager->persist($karim);

        // --- Machines ---
        $a12 = new Machine();
        $a12->setSerie('A12')->setMarque('Lenovo')->setPersonne($nadia);
        $manager->persist($a12);

        $c19 = new Machine();
        $c19->setSerie('C19')->setMarque('HP')->setPersonne($nadia);
        $manager->persist($c19);

        $b07 = new Machine();
        $b07->setSerie('B07')->setMarque('Dell')->setPersonne($karim);
        $manager->persist($b07);

        // --- Pièces ---
        $ecran = (new Piece())->setNom('Ecran 14 pouces');
        $ssd = (new Piece())->setNom('Disque SSD 256 Go');
        $nappe = (new Piece())->setNom("Nappe d'écran");
        $batterie = (new Piece())->setNom('Batterie 45 Wh');
        foreach ([$ecran, $ssd, $nappe, $batterie] as $p) {
            $manager->persist($p);
        }

        // --- Interventions (ordre 1 à 5 du sujet) ---
        $i1 = new Intervention();
        $i1->setMachine($a12)->setDescription('Disque lent')->setStatut('clos')->addPiece($ssd);
        $manager->persist($i1);

        $i2 = new Intervention();
        $i2->setMachine($a12)->setDescription('Ecran noir')->setStatut('recu')
           ->addPiece($ecran)->addPiece($nappe);
        $manager->persist($i2);

        $i3 = new Intervention();
        $i3->setMachine($c19)->setDescription('Disque plein')->setStatut('clos')->addPiece($ssd);
        $manager->persist($i3);

        $i4 = new Intervention();
        $i4->setMachine($b07)->setDescription('Batterie faible')->setStatut('clos')->addPiece($batterie);
        $manager->persist($i4);

        $i5 = new Intervention();
        $i5->setMachine($c19)->setDescription('Clavier bloque')->setStatut('en_cours');
        $manager->persist($i5);

        // --- Comptes ---
        $test = new User();
        $test->setEmail('test@example.com');
        $test->setRoles(['ROLE_USER']);
        $test->setPassword($this->hasher->hashPassword($test, 'password'));
        $manager->persist($test);

        $tech = new User();
        $tech->setEmail('technicien@example.com');
        $tech->setRoles(['ROLE_TECHNICIEN', 'ROLE_USER']);
        $tech->setPassword($this->hasher->hashPassword($tech, 'password'));
        $manager->persist($tech);

        // UN SEUL flush pour les données connues
        $manager->flush();

        // --- Données en série (Foundry) ---
        foreach (PersonneFactory::createMany(5) as $personne) {
            foreach (MachineFactory::createMany(2, ['personne' => $personne]) as $machine) {
                InterventionFactory::createMany(3, ['machine' => $machine]);
            }
        }
        PieceFactory::createMany(6);
    }
}