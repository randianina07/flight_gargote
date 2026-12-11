# Suivi d'avancement du binôme

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (nom, prénom) | randianina07 |
| ETU 1 (numéro étudiant du membre 1) | ETU004060 |
| Membre 2 (nom, prénom) | meltine-sun |
| ETU 2 (numéro étudiant du membre 2) | ETU003912 |
| Contexte choisi (gargote, papeterie, autre) | gargote |
| Nom du projet | gargote matsiro |
| Adresse du dépôt Git | https://github.com/randianina07/flight_gargote.git |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Organisation du binôme | `Terminé` | 07/12/2026 15:00 |
| 2 | Environnement installé | `Terminé` | 07/12/2026 15:30 |
| 3 | Premier « Hello » avec Flight | `Terminé`  | … |
| 4 | Cahier des charges lu et note de recherche commencée | À faire | … |
| 5 | Modèle de données et base SQLite | À faire | … |
| 6 | Première entité de bout en bout (clients) | À faire | … |
| 7 | Authentification et rôles | À faire | … |
| 8 | Maquettes et retours visuels | À faire | … |
| 9 | Jalon de fin de séance | À faire | … |

---

## Étape 1 : Organisation du binôme

- [X] Contexte et nom du projet choisis
- [X] Dépôt Git partagé créé, les deux membres y ont accès
- [X] `.gitignore` en place (au minimum `vendor/`)
- [X] Règles de travail écrites (branches, messages de commit)

**Répartition du travail pour cette étape :** Contexte , dépôt et .gitignore = randianina07
; règles : meltine-sun

**Difficultés rencontrées :** aucune difficulté majeure 

---

## Étape 2 : Environnement

- [X] PHP installé (version : 8.3.6)
- [X] Composer installé (version :2.7.1)
- [X] Extension `pdo_sqlite` présente (vérifiée avec `php -m`)
- [X] Environnement identique ou comparable chez les deux membres

**Difficultés rencontrées et solutions trouvées :** …

---

## Étape 3 : Premier « Hello » avec Flight

- [X] FlightPHP installé
- [X] Une première route répond dans le navigateur
- [ ] Choix de départ : minimal / squelette (barrer la mention inutile)
- [X] Le rôle de chaque dossier ou fichier principal est compris

**Explication, en 3 lignes, du chemin parcouru par une requête (navigateur, route, réponse) :**

…

---

## Étape 4 : Cahier des charges et note de recherche

- [X] Cahier des charges lu par les deux membres
- [X] Rôles et droits de chaque rôle définis (tableau ci-dessous)
- [ ] Réponses aux pistes de recherche commencées

**Droits par rôle :**

| Action | Visiteur | Utilisateur | Gestionnaire | Administrateur |
|---|---|---|---|---|
| Consulter les produits |oui |oui |oui | oui |
| Consulter les catégories |oui |oui |oui | oui |
| Gérer les clients | non | Partiel |oui | non |
| Gérer les produits | non | non |oui | non |
| Gérer les catégories | non | non |oui | non |
| Créer une commande | non |oui |oui | non |
| Modifier une commande | non |oui |oui | non |
| Annuler une commande | non | non |oui | non |
| Consulter les ventes | non | non |oui | oui |
| Consulter le tableau de bord | non | non |oui | oui |
| Gérer les comptes | non | non | non |oui |
| Attribuer les rôles | non | non | non |oui |
| Consulter le journal des actions | non | non | non |oui |
**Pistes de recherche traitées :**

| Piste | Réponse en 3 à 5 lignes | Source consultée |
|---|---|---|
| … | … | … |

---

## Étape 5 : Modèle de données et base SQLite

- [X] Attributs, types, clés et contraintes définis pour chaque entité
- [ ] Schéma du modèle dessiné (image ou fichier ajouté au dépôt)
- [X] Fichier `schema.sql` écrit
- [X] Fichier `seed.sql` avec des données de démonstration
- [X] Base SQLite créée à partir des scripts
- [X] Connexion PDO fonctionnelle

**Entités retenues et choix importants (clés, contraintes, suppression logique ou non) :**

…

**Difficultés rencontrées :** …

---

## Étape 6 : Première entité de bout en bout (clients)

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Liste | [X] | 08/12/2026 | ETU004060 |
| Pagination | [X] | 08/12/2026 | ETU004060 |
| Détail | [X] | 08/12/2026 | ETU004060 |
| Page 404 pour un identifiant inexistant | [X] | 08/12/2026 | ETU004060 |
| Formulaire de création avec validation côté serveur | [X] | 08/12/2026 | ETU004060 |
| Modification | [X] | 08/12/2026 | ETU004060 |
| Suppression avec confirmation | [ ] | … | ETU004060 |

**Choix techniques justifiés (organisation du code, gestion des erreurs, validation) :**

…

---

## Étape 7 : Authentification et rôles

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Inscription | [X] | 08/12/2026 | ETU3912|
| Connexion avec mot de passe haché | [X] | 08/12/2026 | ETU3912 |
| Déconnexion | [X] | 08/12/2026 | ETU3912 |
| Protection des pages selon le rôle | [X] | 08/12/2026 | ETU3912 |
| Contrôle des droits sur chaque route | [X] | 08/12/2026 | ETU3912 |

**Test de sécurité réalisé (exemple : changer l'identifiant dans l'adresse) et résultat :**

…

---

## Étape 8 : Maquettes et retours visuels

- [ ] Croquis ou maquettes des écrans principaux ajoutés au dépôt
- [ ] Messages de succès et d'erreur présents
- [ ] État « liste vide » présent
- [ ] Indicateur de chargement ou retour après une action

**Décisions de design prises (couleurs, polices, composants) :** …

---

## Étape 9 : Jalon de fin de séance

- [X] Dépôt Git propre, avec un historique de commits lisible
- [X] `README` expliquant comment installer et lancer le projet
- [X] Base SQLite créée par script
- [X] Liste des clients affichée depuis la base

**Adresse du dernier commit : …**

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| … | … | … | … | … |

---

## Répartition globale du travail

| Membre | Principales contributions |
|---|---|
| Membre 1 | … |
| Membre 2 | … |

---

## Bilan du binôme

**Points réussis :** …

**Difficultés principales du projet :** …

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** …

**Points à reprendre avec l'enseignant :** …
