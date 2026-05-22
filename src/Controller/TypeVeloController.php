<?php

namespace App\Controller;

use App\Entity\TypeVelo;
use App\Form\TypeVeloType;
use App\Repository\TypeVeloRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/type/velo')]
final class TypeVeloController extends AbstractController
{
    #[Route(name: 'app_type_velo_index', methods: ['GET'])]
    public function index(TypeVeloRepository $typeVeloRepository): Response
    {
        return $this->render('type_velo/index.html.twig', [
            'type_velos' => $typeVeloRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_type_velo_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $typeVelo = new TypeVelo();
        $form = $this->createForm(TypeVeloType::class, $typeVelo);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($typeVelo);
            $entityManager->flush();

            return $this->redirectToRoute('app_type_velo_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('type_velo/new.html.twig', [
            'type_velo' => $typeVelo,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_type_velo_show', methods: ['GET'])]
    public function show(TypeVelo $typeVelo): Response
    {
        return $this->render('type_velo/show.html.twig', [
            'type_velo' => $typeVelo,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_type_velo_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, TypeVelo $typeVelo, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(TypeVeloType::class, $typeVelo);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_type_velo_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('type_velo/edit.html.twig', [
            'type_velo' => $typeVelo,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_type_velo_delete', methods: ['POST'])]
    public function delete(Request $request, TypeVelo $typeVelo, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$typeVelo->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($typeVelo);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_type_velo_index', [], Response::HTTP_SEE_OTHER);
    }
}
