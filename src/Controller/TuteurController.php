<?php

namespace App\Controller;

use App\Service\TuteurProvider;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class TuteurController extends AbstractController
{
    #[Route('/tuteurs', name: 'tuteur_index', methods: ['GET'])] 
public function index(Request $request, TuteurProvider $provider): Response
{
    $sort = $request->query->get('sort', 'nom');
    $dir = $request->query->get('dir', 'asc');
    $vue = $request->query->get('vue', 'tableau');
    $colonnesAutorisees = ['nom', 'entreprise', 'etudiants'];

    if (!in_array($sort, $colonnesAutorisees)) {
        $sort = 'nom';
    }

    if (!in_array($dir, ['asc', 'desc'])) {
        $dir = 'asc';
    }

    $tuteurs = $provider->findAll();

    usort($tuteurs, function ($t1, $t2) use ($sort, $dir) {

        if ($sort === 'etudiants') {
            $resultat = count($t1['etudiants']) <=> count($t2['etudiants']);
        } else {
            $resultat = strcmp($t1[$sort], $t2[$sort]);
        }

        return $dir === 'desc' ? -$resultat : $resultat;
    });

    return $this->render('tuteur/index.html.twig', [
    'tuteurs' => $tuteurs,
    'sort' => $sort,
    'dir' => $dir,
    'vue' => $vue,
    'competences' => \App\Controller\FormController::COMPETENCES,
]);
}
#[Route('/tuteurs/{id<\d+>}', name: 'tuteur_show', methods: ['GET'])]
public function show(int $id, TuteurProvider $provider): Response
{
    $tuteur = $provider->find($id);

    if ($tuteur === null) {
        throw $this->createNotFoundException('Tuteur introuvable');
    }

    return $this->render('tuteur/show.html.twig', [
    'tuteur' => $tuteur,
    'competences' => \App\Controller\FormController::COMPETENCES,
]);
}
}