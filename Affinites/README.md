# Projet Affinités

## 1. Présentation du projet

Affinités est une application web de rencontres développée avec Symfony. Elle permet de consulter des profils, d'envoyer des cœurs et de découvrir des profils selon certains critères.

## 2. Installation et lancement

Le projet utilise Docker, Symfony, PHP et MySQL.

Depuis le dossier contenant le fichier `docker-compose.yml`, exécuter :

```bash
docker compose up -d --build
```

Entrer dans le conteneur PHP :

```bash
docker compose exec app bash
```

Se placer dans le dossier Symfony :

```bash
cd /var/www/Affinites
```

Installer les dépendances :

```bash
composer install
```

Exécuter les migrations Doctrine :

```bash
php bin/console doctrine:migrations:migrate
```

Charger les profils de démonstration :

```bash
php bin/console app:charger-profils
```

L'application est accessible à l'adresse :

http://localhost:8000/profils

phpMyAdmin est accessible à l'adresse :

http://localhost:8081

## 3. Routes de l'application

| Méthode | URL | Fonction |
|---|---|---|
| ANY | `/_error/{code}.{_format}` | Route interne de gestion des erreurs Symfony |
| ANY | `/coeur` | Route de base du contrôleur Coeur |
| POST | `/profils/{id}/coeur` | Envoyer un cœur |
| GET | `/mes-coeurs` | Consulter ses cœurs |
| POST | `/coeurs/{id}/retirer` | Retirer un cœur |
| GET | `/profils` | Liste des profils |
| GET | `/profils/{id}` | Détails d'un profil |
| GET / POST | `/profils/nouveau` | Créer un profil |
| GET / POST | `/profils/{id}/modifier` | Modifier un profil |
| GET | `/decouvrir` | Découvrir des profils |
| GET | `/demo/connexion` | Choisir un profil |
| POST | `/demo/connexion/{id}` | Se connecter avec un profil |
| POST | `/demo/deconnexion` | Se déconnecter |
| GET | `/statistiques` | Consulter les statistiques |

## 4. Choix effectués

- Les entités principales sont `Profil` et `Coeur`.
- Un cœur possède un émetteur et un destinataire : deux relations ManyToOne vers l'entité `Profil`.
- Un même profil ne peut pas envoyer deux fois un cœur au même destinataire.
- La connexion est simulée par le choix d'un profil et l'utilisation de la session Symfony.
- La découverte des profils propose des filtres, notamment par ville et par âge.
- Les statistiques présentent le nombre de profils actifs, le nombre de cœurs et les données par ville.

