<?php

namespace App\Controller;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class FormController extends AbstractController

{
    // Constante des compétences
    public const COMPETENCES = [
        'web' => 'Développement web',
        'java' => 'Java',
        'devops' => 'DevOps',
        'cyber' => 'Cybersécurité',
        'data' => 'Data / IA',
    ];

    // Constante des civilités
    public const CIVILITES = [
        'M' => 'M.',
        'Mme' => 'Mme',
    ];

    // Constante des secteurs
    public const SECTEURS = [
        'banque' => 'Banque / Assurance',
        'industrie' => 'Industrie',
        'sante' => 'Santé',
        'numerique' => 'Services numériques',
        'administration' => 'Administration',
    ];

    // Constante des langues
    public const LANGUES = [
        'fr' => 'Français',
        'en' => 'Anglais',
        'es' => 'Espagnol',
        'de' => 'Allemand',
        'br' => 'Breton',
    ];



    // Question 1 : afficher le formulaire
    #[Route('/tuteur/nouveau', name: 'tuteur_nouveau', methods: ['GET'])]
    public function nouveau(): Response
    {
       
        return $this->render('form/nouveau.html.twig', [
    'civilites' => self::CIVILITES,
    'secteurs' => self::SECTEURS,
    'competences' => self::COMPETENCES,
    'langues' => self::LANGUES,
    'valeurs' => [],
    'erreurs' => [],
]);
    }

    // Question 17 à 20 : enregistrer et vérifier les données
    #[Route('/tuteur/enregistrer', name: 'tuteur_enregistrer', methods: ['POST'])]
    public function enregistrer(Request $request): Response
    {
        // Récupération des données
        $nom = trim($request->request->get('nom', ''));
        $civilite = $request->request->get('civilite', '');
        $prenom = trim($request->request->get('prenom', ''));
        $email = $request->request->get('email', '');
        $secteur = $request->request->get('secteur', '');

        $competences = $request->request->all('competences');
        $langues = $request->request->all('langues');

        $nombre = $request->request->get('nombre', '');
        $date = $request->request->get('date', '');
        $commentaire = $request->request->get('commentaire', '');

        // Tableau des erreurs
        $erreurs = [];

        // Vérifier le nom et le prénom
        if ($nom == '') {
            $erreurs[] = "Le nom est obligatoire.";
        }

        if ($prenom == '') {
            $erreurs[] = "Le prénom est obligatoire.";
        }

        // Vérifier l'email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = "L'email est invalide.";
        }

        // Vérifier la civilité
        if (!in_array($civilite, ['M', 'Mme'])) {
            $erreurs[] = "La civilité est invalide.";
        }

        // Vérifier le secteur
        if (!in_array($secteur, ['banque', 'industrie', 'sante', 'numerique', 'administration'])) {
            $erreurs[] = "Le secteur est invalide.";
        }

        // Vérifier les compétences
        if (count($competences) == 0) {
            $erreurs[] = "Vous devez choisir au moins une compétence.";
        }

        foreach ($competences as $competence) {
            if (!in_array($competence, ['web', 'java', 'devops', 'cyber', 'data'])) {
                $erreurs[] = "Une compétence est invalide.";
                break;
            }
        }

        // Vérifier le nombre de stagiaires
        $nombreEntier = filter_var($nombre, FILTER_VALIDATE_INT);

        if ($nombreEntier === false || $nombreEntier < 1 || $nombreEntier > 5) {
            $erreurs[] = "Le nombre doit être un entier entre 1 et 5.";
        }

        // Si des erreurs existent, réafficher le formulaire
         if (count($erreurs) > 0) {

    $valeurs = [
        'nom' => $nom,
        'prenom' => $prenom,
        'email' => $email,
        'civilite' => $civilite,
        'secteur' => $secteur,
        'competences' => $competences,
        'langues' => $langues,
        'nombre' => $nombre,
        'date' => $date,
        'commentaire' => $commentaire,
    ];

    return $this->render('form/nouveau.html.twig', [
        'civilites' => self::CIVILITES,
        'secteurs' => self::SECTEURS,
        'competences' => self::COMPETENCES,
        'langues' => self::LANGUES,
        'valeurs' => $valeurs,
        'erreurs' => $erreurs,
    ]);
}
        // Préparer le tableau HTML
        // Afficher un message de succès
   $this->addFlash('success', "Le tuteur $prenom $nom a bien été enregistré.");

    // Rediriger vers la liste des tuteurs
    return $this->redirectToRoute('tuteur_index');
    }
    // Question 22 : afficher le formulaire de recherche
    #[Route('/search_tuteur', methods: ['GET'])]
    public function rechercher(): Response
    {
        // Générer les cases à cocher des compétences
        $cases = '';

        foreach (self::COMPETENCES as $code => $libelle) {
            $cases .= "<label>
                <input type=\"checkbox\" name=\"competences[]\" value=\"$code\">
                $libelle
            </label><br>";
        }

        // Générer les options des langues
        $optionsLangues = '';

        foreach (self::LANGUES as $code => $libelle) {
            $optionsLangues .= "<option value=\"$code\">$libelle</option>";
        }

        // Afficher le formulaire
        $html = '
        <!DOCTYPE html>
        <html lang="fr">
        <head>
            <meta charset="UTF-8">
            <title>Recherche de tuteurs</title>

            <style>
                body {
                    font-family: Arial, sans-serif;
                    margin: 30px;
                }

                label {
                    display: inline-block;
                    width: 200px;
                    margin-bottom: 10px;
                }

                input, select {
                    margin-bottom: 10px;
                    padding: 5px;
                }

                button {
                    padding: 8px 15px;
                    cursor: pointer;
                }
            </style>
        </head>

        <body>
            <h1>Recherche de tuteurs</h1>

            <form action="/verify" method="get">

                <label>Nom :</label>
                <input type="text" name="nom">
                <br><br>

                <label>Compétences :</label><br>
                ' . $cases . '

                <br>

                <label>Langues :</label>
                <select name="langues[]" multiple size="5">
                    ' . $optionsLangues . '
                </select>

                <br><br>

                <button type="submit">Rechercher</button>

            </form>
        </body>
        </html>';

        return new Response($html);
    }

    // Questions 22 et 23 : vérifier les critères de recherche
    #[Route('/verify', methods: ['GET'])]
    public function verify(Request $request): Response
    {
        // Tableau des tuteurs
        $tuteurs = [
            [
                'nom' => 'Johnson',
                'prenom' => 'Paul',
                'competences' => ['java', 'devops'],
                'langues' => ['fr', 'en']
            ],
            [
                'nom' => 'Walberg',
                'prenom' => 'Mark',
                'competences' => ['web', 'cyber'],
                'langues' => ['en']
            ],
            [
                'nom' => 'Le Gall',
                'prenom' => 'Maëlle',
                'competences' => ['data', 'java', 'cyber'],
                'langues' => ['fr', 'br', 'en']
            ],
        ];

        // Récupérer les critères de recherche
        $nom = $request->query->get('nom', '');
        $competencesRecherchees = $request->query->all('competences');
        $languesRecherchees = $request->query->all('langues');

        // Tableau des résultats
        $resultats = '';

        // Parcourir les tuteurs
        foreach ($tuteurs as $tuteur) {

            // Vérifier le nom
            if ($nom != '' && stripos($tuteur['nom'], $nom) === false) {
                continue;
            }

            // Vérifier les compétences
            $competencesManquantes = array_diff(
                $competencesRecherchees,
                $tuteur['competences']
            );

            if (count($competencesManquantes) > 0) {
                continue;
            }

            // Vérifier les langues
            $languesCommunes = array_intersect(
                $languesRecherchees,
                $tuteur['langues']
            );

            if (count($languesRecherchees) > 0 && count($languesCommunes) == 0) {
                continue;
            }

            // Afficher le tuteur correspondant
            $resultats .= '<p>';
            $resultats .= 'Nom : ' . htmlspecialchars($tuteur['nom']) . '<br>';
            $resultats .= 'Prénom : ' . htmlspecialchars($tuteur['prenom']) . '<br>';

            $resultats .= 'Compétences : ';

            foreach ($tuteur['competences'] as $competence) {
                $resultats .= htmlspecialchars(self::COMPETENCES[$competence]) . ' ';
            }

            $resultats .= '<br>Langues : ';

            foreach ($tuteur['langues'] as $langue) {
                $resultats .= htmlspecialchars(self::LANGUES[$langue]) . ' ';
            }

            $resultats .= '</p><hr>';
        }

        // Afficher le résultat
        if ($resultats == '') {
            $resultats = 'Aucun tuteur ne correspond à votre recherche.';
        }

        return new Response('<h1>Résultats de recherche</h1>' . $resultats);
    }
}
