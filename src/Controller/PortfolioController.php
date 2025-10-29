<?php

namespace App\Controller;

use App\Entity\User;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[Route('/portfolio')]
class PortfolioController extends AbstractController
{
    #[Route('/{id}', name: 'app_portfolio_show', methods: ['GET'])]
    public function show(User $user): Response
    {
        // On récupère toutes les relations de l'utilisateur
        $projets = $user->getProjets();
        $experiences = $user->getExperiences();
        $formations = $user->getFormations();

        return $this->render('portfolio/index.html.twig', [
            'user' => $user,
            'projets' => $projets,
            'experiences' => $experiences,
            'formations' => $formations,
        ]);
    }
}
