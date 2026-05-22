<?php

namespace App\Controller;

use App\Entity\Reservation;
use App\Form\RechercheDisponibiliteType;
use App\Repository\BureauRepository;
use App\Repository\ReservationRepository;
use App\Repository\TypeVeloRepository;
use App\Repository\VeloRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/reservation')]
final class ReservationController extends AbstractController
{
    #[Route('/', name: 'app_reservation_index', methods: ['GET'])]
    public function index(Request $request, BureauRepository $bureauRepository, TypeVeloRepository $typeVeloRepository): Response
    {
        $form = $this->createForm(RechercheDisponibiliteType::class, null, ['method' => 'GET']);
        $form->handleRequest($request);

        $bureauParSalle = [];
        $date = null;

        if ($form->isSubmitted() && $form->isValid()) {
            $date = \DateTimeImmutable::createFromInterface($form->get('date')->getData());
            $bureaux = $bureauRepository->findDisponibles($date);

            foreach ($bureaux as $bureau) {
                $salleId = $bureau->getSalle()->getId();
                $bureauParSalle[$salleId]['salle'] = $bureau->getSalle();
                $bureauParSalle[$salleId]['bureaux'][] = $bureau;


                if ($form->isSubmitted() && $form->isValid()) {
                    $date = \DateTimeImmutable::createFromInterface($form->get('date')->getData());
                    $typeVelo = $typeVeloRepository->findDisponibles($date);

                    foreach ($velos as $velo) {
                        $veloIdId = $bureau->getVelo()->getId();
                        $typeVeloPourVelo[$typeVeloId]['velo'] = $typeVelo->getVelo();
                        $typeVeloPourVelo[$veloId]['type de Velo'][] = $typeVelo;
            }
        }

        return $this->render('reservation/index.html.twig', [
            'form' => $form,
            'bureauParSalle' => $bureauParSalle,
            'date' => $date,
        ]);
    }

    #[Route('/reserver/{bureauId}/{date}', name: 'app_reservation_reserver', methods: ['POST'])]
    public function reserver(
        int $bureauId,
        string $date,
        BureauRepository $bureauRepository,
        ReservationRepository $reservationRepository,
        EntityManagerInterface $em,
    ): Response {
        $bureau = $bureauRepository->find($bureauId);
        if (!$bureau) {
            throw $this->createNotFoundException('Bureau introuvable.');
        }

        $dateReservation = \DateTimeImmutable::createFromFormat('Y-m-d', $date);
        if (!$dateReservation) {
            throw $this->createNotFoundException('Date invalide.');
        }

        $user = $this->getUser();

        if ($reservationRepository->findOneBy(['bureau' => $bureau, 'date' => $dateReservation])) {
            $this->addFlash('danger', 'Ce bureau est déjà réservé pour cette date.');

            return $this->redirectToRoute('app_reservation_index');
        }

        if ($reservationRepository->findOneBy(['user' => $user, 'date' => $dateReservation])) {
            $this->addFlash('danger', 'Vous avez déjà réservé un bureau pour cette date.');

            return $this->redirectToRoute('app_reservation_index');
        }

        $reservation = new Reservation();
        $reservation->setBureau($bureau);
        $reservation->setUser($user);
        $reservation->setDate($dateReservation);

        $em->persist($reservation);
        $em->flush();

        $this->addFlash('success', sprintf(
            'Bureau %s réservé pour le %s.',
            $bureau->getCode(),
            $dateReservation->format('d/m/Y')
        ));

        return $this->redirectToRoute('app_reservation_mes_reservations');
    }

    #[Route('/mes-reservations', name: 'app_reservation_mes_reservations', methods: ['GET'])]
    public function mesReservations(ReservationRepository $reservationRepository): Response
    {
        return $this->render('reservation/mes_reservations.html.twig', [
            'reservations' => $reservationRepository->findAVenirPourUser($this->getUser()),
        ]);
    }

    #[Route('/{id}/annuler', name: 'app_reservation_annuler', methods: ['POST'])]
    public function annuler(Request $request, Reservation $reservation, EntityManagerInterface $em): Response
    {
        if ($reservation->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException('Vous ne pouvez pas annuler cette réservation.');
        }

        if (!$this->isCsrfTokenValid('annuler'.$reservation->getId(), $request->getPayload()->getString('_token'))) {
            $this->addFlash('danger', 'Token invalide.');

            return $this->redirectToRoute('app_reservation_mes_reservations');
        }

        $em->remove($reservation);
        $em->flush();

        $this->addFlash('success', 'Réservation annulée.');

        return $this->redirectToRoute('app_reservation_mes_reservations');
    }
}
