<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\HomeType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[Route('/home')]
final class HomeController extends AbstractController
{
    #[Route(name: 'app_home')]
    public function index(Request $request): Response
    {
        $form = $this->createForm(HomeType::class);
        $form->handleRequest($request);
        $user = $this->getUser();

        if ($form->isSubmitted() && $form->isValid()) {
            $data = $form->getData();
            $selectedUser = $data['user'];

            return $this->redirectToRoute('app_portfolio_show', ['id' => $selectedUser->getId()]);
        }

        return $this->render('home/index.html.twig', [
            'user' => $user,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_home_show', methods: ['GET'])]
    public function show(User $user): Response
    {
       return $this->render('home/show.html.twig', [
            'user' => $user,
        ]);
    }
}
