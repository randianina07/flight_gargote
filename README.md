# Gargote — Application de gestion

Application web de gestion d'une gargote réalisée en PHP avec FlightPHP, SQLite et une architecture MVC.

## 1. Fonctionnalités du projet

Le projet est développé en binôme.

### Membre 1 — Gestion commerciale
- Gestion des clients.
- Gestion des catégories de plats et boissons.
- Gestion des produits, de leurs prix et de leur disponibilité.
- Gestion des commandes et de leurs lignes.
- Recherche, filtres, tri et pagination.

### Membre 2 — Authentification et administration
- Inscription, connexion et déconnexion.
- Gestion des sessions et des rôles.
- Gestion des comptes et des permissions.
- Tableau de bord et statistiques.

## 2. Technologies

- PHP 8.3 ou supérieur.
- FlightPHP 3.
- SQLite.
- PDO avec l'extension `pdo_sqlite`.
- Composer.
- Bootstrap 5 pour les interfaces.
- HTML et JavaScript.

Bootstrap est chargé depuis le CDN officiel dans les pages qui l'utilisent. Une connexion Internet est donc nécessaire pour charger les styles Bootstrap, sauf si une copie complète de Bootstrap 5 est placée localement dans `public/css/`.

## 3. Prérequis

Vérifier que PHP, Composer et l'extension SQLite sont disponibles :

```bash
php -v
composer --version
php -m | grep -Ei 'pdo|sqlite'
```

La liste des modules PHP doit contenir au minimum `PDO` et `pdo_sqlite`.

Sur Ubuntu, si l'extension SQLite manque :

```bash
sudo apt update
sudo apt install php-sqlite3
```

Après installation, vérifier à nouveau :

```bash
php -m | grep -Ei 'pdo|sqlite'
```

## 4. Installation

Cloner le dépôt puis entrer dans son dossier :

```bash
git clone <URL_DU_DEPOT>
cd flight_gargote
```

Installer les dépendances PHP :

```bash
composer install
```

FlightPHP est installé dans `vendor/` par Composer. Le dossier `vendor/` n'est pas versionné dans Git.

## 5. Configuration de la base de données

La base SQLite utilisée par l'application se trouve ici :

```text
database/gargote.sqlite
```

Le fichier de structure est :

```text
database/schema.sql
```

Au démarrage, `app/bootstrap.php` exécute le schéma avec `CREATE TABLE IF NOT EXISTS`. Les tables manquantes sont donc créées automatiquement sans supprimer les données existantes.

Pour insérer les données commerciales de démonstration, exécuter depuis la racine du projet :

```bash
sqlite3 database/gargote.sqlite < database/seed.sql
```

La commande `sqlite3` est facultative si vous utilisez un outil graphique comme DBeaver : ouvrir `database/gargote.sqlite`, puis exécuter le contenu de `database/seed.sql`.

Les données de démonstration commerciales comprennent des catégories, des produits et des clients. Les comptes utilisateurs sont créés par le module d'authentification.

## 6. Démarrer l'application

Depuis la racine du projet :

```bash
php -S 127.0.0.1:8000 -t public public/index.php
```

Ouvrir ensuite :

- Application : http://127.0.0.1:8000/
- Inscription : http://127.0.0.1:8000/register
- Connexion : http://127.0.0.1:8000/login

Pour arrêter le serveur, revenir dans le terminal et appuyer sur `Ctrl + C`.

