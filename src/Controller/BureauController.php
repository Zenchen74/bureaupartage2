<?php

namespace App\Controller;

use App\Entity\Bureau;
use App\Form\BureauType;
use App\Repository\BureauRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/bureau')]
final class BureauController extends AbstractController
{
    #[Route('/', name: 'app_bureau_index', methods: ['GET'])]
    public function index(BureauRepository $bureauRepository): Response
    {
        return $this->render('bureau/index.html.twig', [
            'bureaux' => $bureauRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_bureau_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $bureau = new Bureau();
        $form = $this->createForm(BureauType::class, $bureau);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($bureau);
            $em->flush();

            $this->addFlash('success', 'Bureau créé avec succès.');

            return $this->redirectToRoute('app_bureau_index');
        }

        return $this->render('bureau/new.html.twig', [
            'bureau' => $bureau,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_bureau_show', methods: ['GET'])]
    public function show(Bureau $bureau): Response
    {
        return $this->render('bureau/show.html.twig', [
            'bureau' => $bureau,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_bureau_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Bureau $bureau, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(BureauType::class, $bureau);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();

            $this->addFlash('success', 'Bureau modifié avec succès.');

            return $this->redirectToRoute('app_bureau_index');
        }

        return $this->render('bureau/edit.html.twig', [
            'bureau' => $bureau,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_bureau_delete', methods: ['POST'])]
    public function delete(Request $request, Bureau $bureau, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete'.$bureau->getId(), $request->getPayload()->getString('_token'))) {
            $em->remove($bureau);
            $em->flush();

            $this->addFlash('success', 'Bureau supprimé.');
        }

        return $this->redirectToRoute('app_bureau_index');
    }
}
