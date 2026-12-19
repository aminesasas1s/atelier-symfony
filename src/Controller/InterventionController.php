<?php

namespace App\Controller;

use App\Entity\Intervention;
use App\Repository\InterventionRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class InterventionController extends AbstractController
{
    #[Route('/', name: 'accueil')]
    public function accueil(): Response
    {
        return $this->redirectToRoute('interventions_index');
    }

    #[Route('/interventions', name: 'interventions_index')]
    public function index(Request $request, InterventionRepository $interventions): Response
    {
        $mot = trim($request->query->getString('q'));

        return $this->render('intervention/index.html.twig', [
            'interventions' => $interventions->chercherOuvertes($mot),
            'q' => $mot,
        ]);
    }
    #[Route('/interventions/{id}', name: 'interventions_show', requirements: ['id' => '\d+'])]
    public function show(int $id, InterventionRepository $interventions ): Response {
    $intervention = $interventions->findOneWithDetails($id);
    if (!$intervention) {
        throw $this->createNotFoundException('Intervention introuvable');
    }
    return $this->render('intervention/show.html.twig', ['intervention' => $intervention,]);
}
}