<?php

namespace App\Controller;

use App\Entity\Experience;
use App\Form\ExperienceType;
use App\Entity\ExperienceCompetence;
use App\Repository\ExperienceRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[IsGranted('ROLE_USER')]
#[Route('/experience')]
final class ExperienceController extends AbstractController
{
    #[Route(name: 'app_experience_index', methods: ['GET'])]
    public function index(ExperienceRepository $experienceRepository): Response
    {
        return $this->render('experience/index.html.twig', [
            'experiences' => $experienceRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_experience_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $experience = new Experience(); 
        $form = $this->createForm(ExperienceType::class, $experience);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($experience);
            $entityManager->flush();

            $selectedCompetences = $form->get('competences')->getData();
            foreach ($selectedCompetences as $competence) {
                $ec = new ExperienceCompetence();
                $ec->setExperience($experience);
                $ec->setCompetence($competence);
                $entityManager->persist($ec);
            }

            $entityManager->flush();

            return $this->redirectToRoute('app_experience_index');
        }

        return $this->render('experience/new.html.twig', [
            'form' => $form->createView(),
        ]);

    }

    #[Route('/{id}', name: 'app_experience_show', methods: ['GET'])]
    public function show(Experience $experience): Response
    {
        return $this->render('experience/show.html.twig', [
            'experience' => $experience,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_experience_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Experience $experience, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(ExperienceType::class, $experience);

        $existingCompetences = $experience->getExperienceCompetences()->map(fn($ec) => $ec->getCompetence());
        $form->get('competences')->setData($existingCompetences);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            foreach ($experience->getExperienceCompetences() as $ec) {
                $entityManager->remove($ec);
            }
            $entityManager->flush();

            $selectedCompetences = $form->get('competences')->getData();
            foreach ($selectedCompetences as $competence) {
                $ec = new ExperienceCompetence();
                $ec->setExperience($experience);
                $ec->setCompetence($competence);
                $entityManager->persist($ec);
            }

            $entityManager->flush();

            return $this->redirectToRoute('app_experience_index');
        }

        return $this->render('experience/edit.html.twig', [
            'experience' => $experience,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}', name: 'app_experience_delete', methods: ['POST'])]
    public function delete(Request $request, Experience $experience, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$experience->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($experience);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_experience_index', [], Response::HTTP_SEE_OTHER);
    }
}
