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
        return $this->interventions->compterOuvertes();
    }

    public function piecesJamaisUtilisees(): int
    {
        return $this->pieces->compterJamaisUtilisees();
    }
}