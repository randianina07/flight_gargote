# Suivi d'avancement du binôme : niveau 3, partie 1 (sécurité du compte et traçabilité)

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.
> L'usage de l'IA est autorisé. Chaque usage se déclare dans la section « Usage de l'IA » et chaque code généré doit être compris, testé et expliqué par les deux membres.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (user git) | randianina07 |
| ETU 1 (numéro étudiant du membre 1) | ETU004060 |
| Membre 2 (user git) | meltine-sun |
| ETU 2 (numéro étudiant du membre 2) | ETU003912 |
| Contexte choisi (gargote, papeterie, autre) | gargote |
| Nom du projet | gargote |
| Adresse du dépôt Git | https://github.com/randianina07/flight_gargote.git |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Prérequis : niveau 2 validé

- [X] Produits, commandes et lignes de commande fonctionnent, avec le total recalculé
- [X] Tri, recherche et filtres fonctionnent côté serveur
- [X] La suppression logique (`deleted_at`) fonctionne
- [X] Le tableau de bord, le profil et les retours à l'utilisateur sont en place
- [X] Le `README` et les scripts `schema.sql` et `seed.sql` sont à jour

**Points du niveau 2 encore fragiles à corriger avant de continuer :** …

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Mot de passe oublié | Terminé | 14/12/2026 |
| 2 | Vérification de l'adresse e-mail | Terminé | 14/12/2026 |
| 3 | Journal des actions sensibles | Terminé | 14/12/2026 |
| 4 | Historique des changements de statut des commandes | À faire | … |
| 5 | Tests de sécurité de la partie 1 | À faire | … |
| 6 | Jalon de la partie 1 | À faire | … |

---

## Étape 1 : Mot de passe oublié

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Page de demande de réinitialisation | [X] | 14/12/2026 | ETU003912 |
| Jeton aléatoire stocké avec une date d'expiration | [X] | 14/12/2026 | ETU003912 |
| Lien de réinitialisation envoyé (envoi réel ou simulé) | [X] | 14/12/2026 | ETU003912 |
| Page de saisie du nouveau mot de passe | [X] | 14/12/2026 | ETU003912 |
| Jeton à usage unique, invalidé après emploi | [X] | 14/12/2026 | ETU003912 |
| Message identique que le compte existe ou non | [X] | 14/12/2026 | ETU003912 |
| Limite du nombre de demandes par adresse ou par période | [X] | 14/12/2026 | ETU003912 |

**Choix à justifier :**

- Durée de validité du jeton et raison de ce choix : Jeton valable pendant 30 minutes. Cela laisse assez de temps à l'utilisateur de le changer mais elle ne reste pas non plus trop longtemps
- Jeton stocké en clair ou haché, avec la raison : Le jeton est stocké sous forme hachée dans la base de données. Cela permet de protéger le jeton si quelqu'un accède à la base de données
- Envoi réel d'e-mail ou envoi simulé (fichier de log, outil de test) : J'ai choisi un envoi simulé. Le lien de réinitialisation est enregistré dans le fichier php-errors.log. Cela permet de tester la fonction sans avoir besoin d'un vrai service d'envoi d'e-mails.

**Explication en 3 lignes : pourquoi le jeton doit expirer et ne servir qu'une fois :**

Le jeton doit expirer pour éviter qu'une personne utilise un ancien lien après un long moment.
Il doit servir une seule fois pour empêcher une deuxième utilisation du même lien.
Cela réduit le risque qu'une personne non autorisée accède au compte de l'utilisateur.

---

## Étape 2 : Vérification de l'adresse e-mail

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Champ de suivi de la vérification (par exemple `email_verified_at`) | [X] | 14/12/2026 | ETU003912 |
| Lien de vérification envoyé à l'inscription | [X] | 14/12/2026 | ETU003912 |
| Renvoi possible du lien | [X] | 14/12/2026 | ETU003912 |
| Accès limité tant que l'adresse n'est pas vérifiée | [X] | 14/12/2026 | ETU003912 |
| Changement d'adresse : nouvelle adresse vérifiée avant remplacement | [X] | 14/12/2026 | ETU003912 |
| Ancienne adresse conservée jusqu'à la confirmation | [X] | 14/12/2026 | ETU003912 |

**Règle retenue pour l'accès avant vérification (fonctions bloquées ou non) et justification :**

Tant que l'utilisateur n'a pas vérifié son adresse e-mail, il ne peut pas accéder aux fonctions principales de l'application.
Il peut seulement :Se connecter pour accéder à la page de vérification, demander un nouvel e-mail de vérification, modifier son adresse e-mail.
Cette règle permet de vérifier que l'adresse e-mail appartient bien à l'utilisateur. Elle évite aussi que des personnes utilisent de fausses adresses pour accéder aux fonctionnalités de l'application.

---

## Étape 3 : Journal des actions sensibles

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Table `AuditLog` ajoutée au schéma | [X] | 14/12/2026 | ETU003912 |
| Connexions échouées enregistrées | [X] | 14/12/2026 | ETU003912 |
| Suppressions (logiques et définitives) enregistrées | [X] | 14/12/2026 | ETU003912 |
| Changements de rôle enregistrés | [X] | 14/12/2026 | ETU003912 |
| Écran `/admin/journal` réservé à l'administrateur | [X] | 14/12/2026 | ETU003912 |
| Liste paginée avec filtre par action, utilisateur et date | [X] | 14/12/2026 | ETU003912 |
| Aucune donnée sensible écrite dans le journal (mots de passe, jetons) | [X] | 14/12/2026 | ETU003912 |

**Liste des actions journalisées et justification de chacune :**

| Action | Raison de la journaliser |
|---|---|
| Connexion échouée (`LOGIN_FAILED`) | Pour savoir quand quelqu'un essaie de se connecter sans succès. |
| Suppression logique (`USER_SOFT_DELETE`) | Pour garder une trace des utilisateurs désactivés. |
| Suppression définitive (`USER_HARD_DELETE`) | Pour savoir quel utilisateur a été définitivement supprimé et par qui. |
| Changement de rôle (`ROLE_CHANGED`) | Pour savoir qui a modifié les permissions d'un utilisateur. |
| Consultation du journal (`JOURNAL_VIEWED`) | Pour savoir qui consulte l'historique des actions sensibles. |

---

## Étape 4 : Historique des changements de statut des commandes

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Table d'historique (commande, ancien statut, nouveau statut, utilisateur, date) | [X] | 15/12/2026 | ETU004060 |
| Enregistrement automatique à chaque changement de statut | [X] | 15/12/2026 | ETU004060 |
| Affichage chronologique dans le détail d'une commande | [X] | 15/12/2026 | ETU004060 |
| Transitions de statut autorisées définies et contrôlées côté serveur | [X] | 15/12/2026 | ETU004060 |

**Transitions autorisées (à compléter) :**

| Statut de départ | Statuts possibles ensuite | Rôle autorisé |
|---|---|---|
| en attente | annulé , en préparation | GESTIONNAIRE, ADMINISTRATEUR |
| en préparation | annulé , terminé | GESTIONNAIRE, ADMINISTRATEUR |
| terminé | aucun | aucun |
| terminé | aucun | aucun |
---

## Étape 5 : Tests de sécurité de la partie 1

| Test | Résultat attendu | Résultat constaté |
|---|---|---|
| Jeton de réinitialisation expiré | Refusé avec un message clair | … |
| Jeton de réinitialisation déjà utilisé | Refusé | … |
| Demande de réinitialisation pour une adresse inconnue | Même message que pour une adresse connue | … |
| Plusieurs demandes rapprochées | Limite appliquée | … |
| Accès au journal avec un compte non administrateur | Refus (403) | … |
| Changement de statut non autorisé par un utilisateur | Refus | … |

**Autres tests réalisés :** …

---

## Étape 6 : Jalon de la partie 1

- [ ] Dépôt Git propre, avec un historique de commits lisible
- [ ] `README` à jour (installation, lancement, comptes de démonstration, méthode d'envoi des e-mails)
- [ ] `schema.sql` et `seed.sql` à jour
- [ ] Les trois fonctions (mot de passe oublié, vérification de l'e-mail, journal) présentables en démonstration

**Adresse du dernier commit : …**

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite | Vérification effectuée | Modifications apportées |
|---|---|---|---|---|
| Étape 1 | ChatGPT | Gestion des jetons sécurisés et de leur expiration | Test du lien et de son utilisation unique | Implémentation du jeton dans le code |
| Étape 2 | ChatGPT | Gestion de la vérification et du changement d'e-mail | Test des liens et des accès | Utilisation de `email_verified_at` et `pending_email` |
| Étape 3 | ChatGPT | Création du journal d'audit avec filtres et pagination | Vérification des accès et des actions enregistrées | Adaptation des repositories, services, contrôleurs et vues |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

…

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| … | … | … | … | … |

---

## Répartition du travail pour la partie 1

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU 1) | … |
| Membre 2 (ETU 2) | … |

---

## Bilan de la partie 1

**Points réussis :** …

**Difficultés principales :** …

**Notion de sécurité mieux comprise après cette partie, expliquée avec les mots du binôme :** …

**Points à reprendre avec l'enseignant :** …
