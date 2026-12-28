<?php

namespace App\Controller;

use App\Service\TuteurProvider;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class SujetController extends AbstractController
{
    #[Route('/sujets', name: 'sujet_index', methods: ['GET'])]
   public function index(Request $request, TuteurProvider $provider): Response
{
    $tuteurs = $provider->findAll();

    $sujets = [];

    foreach ($tuteurs as $tuteur) {
        foreach ($tuteur['etudiants'] as $etudiant) {
            $sujets[] = [
                'sujet' => $etudiant['sujet'],
                'etudiant' => $etudiant['prenom'] . ' ' . $etudiant['nom'],
                'tuteur' => $tuteur['prenom'] . ' ' . $tuteur['nom'],
                'entreprise' => $tuteur['entreprise'],
                'tuteur_id' => $tuteur['id'],
            ];
        }
    }

    // Récupérer les entreprises sans doublons
    $entreprises = array_unique(array_column($tuteurs, 'entreprise'));

    // Récupérer l'entreprise choisie dans l'URL
    $entreprise = $request->query->get('entreprise', '');

    // Filtrer les sujets si une entreprise est choisie
    if ($entreprise !== '') {
        $sujetsFiltres = [];

        foreach ($sujets as $sujet) {
            if ($sujet['entreprise'] === $entreprise) {
                $sujetsFiltres[] = $sujet;
            }
        }

        $sujets = $sujetsFiltres;
    }

    return $this->render('sujet/index.html.twig', [
        'sujets' => $sujets,
        'entreprises' => $entreprises,
        'entreprise' => $entreprise,
    ]);
}
}