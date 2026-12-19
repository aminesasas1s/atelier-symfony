<?php
namespace App\Service;
use App\Repository\InterventionRepository;
use App\Repository\PieceRepository;
class StatistiquesAtelier
{
    public function __construct(
        private InterventionRepository $interventions,
        private PieceRepository $pieces,
    ) {
    }

    public function interventionsOuvertes(): int
    {
        return $this->interventions->countOuvertes();
    }

    public function piecesJamaisUtilisees(): int
    {
        return $this->pieces->countJamaisUtilisees();
    }
}