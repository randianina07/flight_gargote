# Flight Gargote — Installation et lancement

## 1. Prérequis

Installer les éléments suivants :

- PHP 8.x
- Composer
- SQLite
- Extension PHP `pdo_sqlite`

Vérifier les installations :

```bash
php -v
composer --version
php -m | grep -i sqlite
```

## 2. Installation du projet

Se placer à la racine

Installer les dépendances :

```bash
composer install
```

Générer l'autoload :

```bash
composer dump-autoload
```

## 3. Initialisation de la base de données

Créer les tables :

```bash
sqlite3 database/gargote.sqlite < database/schema.sql
```

Insérer les utilisateurs de test :

```bash
sqlite3 database/gargote.sqlite < database/seed.sql
```

Vérifier les utilisateurs :

```bash
sqlite3 database/gargote.sqlite "SELECT id, nom, prenom, email, role FROM users;"
```

## 4. Lancement du serveur

Depuis la racine du projet :

```bash
php -S localhost:8000 -t public
```

Ouvrir dans le navigateur :

```text
http://localhost:8000
```

Pages disponibles :

- Inscription : `http://localhost:8000/register`
- Connexion : `http://localhost:8000/login`
- Tableau de bord : `http://localhost:8000/dashboard`

## 5. Vérification de la syntaxe PHP

Pour vérifier les fichiers PHP :

```bash
find app public -name "*.php" -exec php -l {} \;
```

## 6. Réinitialiser la base de données

**Attention : cette commande supprime les données existantes.**

```bash
rm -f database/gargote.sqlite
sqlite3 database/gargote.sqlite < database/schema.sql
sqlite3 database/gargote.sqlite < database/seed.sql
```

## Mot de passe oublier :
Pour avoir le lien de réinitialisation qui est écrit pour le moment dans php-errors.log voici le commande
```bash
tail -n 30 php-errors.log
```
