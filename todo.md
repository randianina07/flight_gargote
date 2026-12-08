# TODO — Projet de gestion d'une gargote

> **Organisation :** travail en binôme.  
> **Membre 1 :** gestion commerciale (clients, catégories, produits, commandes).  
> **Membre 2 :** authentification, administration, rôles, tableau de bord et suivi.  
> Les tâches marquées **[COMMUN]** doivent être réalisées et validées par les deux membres.

---

# 0. Règles de collaboration

- [ ] Créer le dépôt Git du projet et ajouter les deux membres.
- [ ] Définir la technologie utilisée, l'architecture du projet et les conventions de nommage.
- [ ] Créer une branche Git par fonctionnalité ou par membre.
- [ ] Faire des commits réguliers avec des messages explicites.
- [ ] Ne pas modifier simultanément les mêmes fichiers sans coordination.
- [ ] Faire une revue du code de l'autre membre avant l'intégration.
- [ ] Tester ensemble chaque fonctionnalité intégrée.
- [ ] Mettre à jour ce fichier TODO à chaque tâche terminée.

## Répartition générale

| Domaine | Responsable principal | Collaboration |
|---|---|---|
| Clients | Membre 1 | Membre 2 pour les permissions |
| Catégories | Membre 1 | Membre 2 pour les permissions |
| Produits / plats | Membre 1 | Membre 2 pour les permissions |
| Commandes et lignes de commande | Membre 1 | Membre 2 pour les utilisateurs et statistiques |
| Connexion / déconnexion | Membre 2 | Membre 1 pour l'intégration |
| Comptes et rôles | Membre 2 | Membre 1 pour les tests d'accès |
| Autorisations | Membre 2 | Les deux définissent la matrice |
| Tableau de bord | Membre 2 | Membre 1 fournit les règles et données commerciales |
| Journal des actions | Membre 2 | Membre 1 identifie les opérations commerciales à tracer |
| Base de données, maquettes, intégration et démonstration | Les deux | Validation commune |

---

# 1. Travail commun — à faire avant le développement

## 1.1 Compréhension du projet
- [ ] **[COMMUN]** Décrire le fonctionnement réel de la gargote : accueil du client, prise de commande, préparation, paiement et clôture.
- [ ] **[COMMUN]** Définir les utilisateurs de l'application : visiteur, employé, gestionnaire et administrateur.
- [ ] **[COMMUN]** Définir précisément les fonctionnalités incluses dans la première version.
- [ ] **[COMMUN]** Lister les règles métier qui restent à décider.

## 1.2 Règles de gestion à valider
- [ ] **[COMMUN]** Décider si une commande peut être enregistrée sans client identifié (client de passage).
- [ ] **[COMMUN]** Définir les statuts d'une commande : en attente, en préparation, terminée, annulée.
- [ ] **[COMMUN]** Décider à quel moment une commande peut être modifiée ou annulée.
- [ ] **[COMMUN]** Décider si le paiement est suivi dans l'application et, si oui, définir ses modes et son statut.
- [ ] **[COMMUN]** Décider si le stock des ingrédients est inclus dans le projet ou reporté à une évolution.
- [ ] **[COMMUN]** Décider si les suppressions sont logiques (désactivation/archivage) ou définitives.

## 1.3 Conception et livrables communs
- [ ] **[COMMUN]** Concevoir le MCD puis le MLD.
- [ ] **[COMMUN]** Définir les entités imposées : User, Customer, Category, Product, Order et OrderLine.
- [ ] **[COMMUN]** Définir pour chaque entité les attributs, types, clés primaires, clés étrangères et contraintes.
- [ ] **[COMMUN]** Définir les relations : un client peut passer plusieurs commandes ; une commande contient plusieurs lignes ; chaque ligne concerne un produit ; une catégorie regroupe plusieurs produits.
- [ ] **[COMMUN]** Définir comment identifier l'utilisateur qui a enregistré une commande.
- [ ] **[COMMUN]** Réaliser le diagramme de cas d'utilisation.
- [ ] **[COMMUN]** Réaliser le diagramme de classes ou le schéma demandé par l'enseignant.
- [ ] **[COMMUN]** Dessiner les maquettes des écrans avant de les développer.
- [ ] **[COMMUN]** Définir le menu et les routes de l'application.
- [ ] **[COMMUN]** Préparer le script SQL de création de la base.
- [ ] **[COMMUN]** Préparer un jeu de données de démonstration cohérent.
- [ ] **[COMMUN]** Rédiger les réponses aux pistes de recherche du cahier des charges (3 à 5 lignes par piste, avec au moins une source fiable).
- [ ] **[COMMUN]** Justifier les choix techniques : outils, méthodes et bibliothèques.

---

# 2. Membre 1 — Gestion commerciale

## Objectif et responsabilité
Le Membre 1 développe les fonctionnalités utilisées au quotidien dans la gargote : gestion des clients, des catégories, des plats et boissons, et enregistrement des commandes.

## 2.1 Module Clients
- [ ] Créer la page de liste des clients.
- [ ] Afficher les informations utiles : nom, téléphone et adresse (selon les champs retenus).
- [ ] Ajouter la pagination.
- [ ] Ajouter la recherche par nom ou téléphone.
- [ ] Ajouter les filtres et le tri utiles.
- [ ] Créer le formulaire d'ajout d'un client.
- [ ] Valider les champs obligatoires et le format des données.
- [ ] Créer le formulaire de modification d'un client.
- [ ] Créer la fiche détaillée d'un client.
- [ ] Afficher les commandes associées à ce client, si cette information est prévue.
- [ ] Ajouter une confirmation avant suppression.
- [ ] Gérer le cas d'un client inexistant.
- [ ] Empêcher une suppression qui rendrait incohérentes les commandes historiques.
- [ ] Afficher les états de chargement, les erreurs, les succès et les listes vides.

## 2.2 Module Catégories
- [ ] Créer la liste des catégories (ex. plats, boissons, desserts).
- [ ] Créer le formulaire d'ajout d'une catégorie.
- [ ] Créer le formulaire de modification d'une catégorie.
- [ ] Afficher le détail d'une catégorie si nécessaire.
- [ ] Ajouter une confirmation avant suppression.
- [ ] Empêcher ou gérer la suppression d'une catégorie encore utilisée par des produits.
- [ ] Valider les champs et empêcher les doublons selon la règle retenue.

## 2.3 Module Produits / plats
- [ ] Créer la liste des produits.
- [ ] Afficher le nom, la catégorie, la description, le prix et la disponibilité.
- [ ] Ajouter la pagination, la recherche, les filtres et le tri.
- [ ] Créer le formulaire d'ajout d'un produit.
- [ ] Créer le formulaire de modification d'un produit.
- [ ] Créer la fiche détaillée d'un produit.
- [ ] Valider le prix (valeur positive ou nulle selon la règle décidée) et les champs obligatoires.
- [ ] Permettre de marquer un produit disponible ou indisponible.
- [ ] Ajouter une confirmation avant suppression ou désactivation.
- [ ] Préserver le prix historique des produits déjà commandés dans les anciennes commandes.

## 2.4 Module Commandes
- [ ] Créer la liste des commandes.
- [ ] Afficher pour chaque commande : numéro, date, client, montant total et statut.
- [ ] Ajouter la pagination, la recherche, les filtres (date, statut, client) et le tri.
- [ ] Créer le formulaire de nouvelle commande.
- [ ] Sélectionner un client existant ou appliquer la règle retenue pour un client de passage.
- [ ] Ajouter plusieurs produits dans une même commande.
- [ ] Saisir la quantité de chaque produit.
- [ ] Vérifier que la quantité est strictement positive.
- [ ] Enregistrer dans OrderLine le produit, la quantité et le prix unitaire appliqué au moment de la commande.
- [ ] Calculer automatiquement le sous-total de chaque ligne.
- [ ] Calculer automatiquement le total de la commande.
- [ ] Vérifier les calculs côté serveur ; ne pas faire confiance uniquement aux montants envoyés par le navigateur.
- [ ] Empêcher le double envoi du formulaire.
- [ ] Créer la page de détail d'une commande avec toutes ses lignes.
- [ ] Permettre à l'Utilisateur de modifier une commande uniquement si son statut le permet.
- [ ] Permettre au Gestionnaire d'annuler une commande selon les règles définies.
- [ ] Mettre à jour et afficher les statuts : en attente, en préparation, terminée, annulée.
- [ ] Afficher un message clair après création, modification ou annulation.

## 2.5 Tests et vérifications du Membre 1
- [ ] Tester l'ajout, la modification, l'affichage et la suppression d'un client.
- [ ] Tester les recherches, filtres, tris et pagination des clients.
- [ ] Tester l'ajout, la modification et la suppression des catégories.
- [ ] Tester l'ajout, la modification, l'indisponibilité et la suppression des produits.
- [ ] Tester une commande avec un seul produit.
- [ ] Tester une commande avec plusieurs produits.
- [ ] Vérifier manuellement les sous-totaux et le total calculé.
- [ ] Tester les quantités invalides, les produits indisponibles et les formulaires incomplets.
- [ ] Tester les changements de statut et l'annulation.
- [ ] Tester les identifiants inexistants et les erreurs de serveur.
- [ ] Vérifier avec le Membre 2 que les rôles ne peuvent pas exécuter les opérations interdites.

## 2.6 Livrables du Membre 1
- [ ] Code source des modules Clients, Catégories, Produits et Commandes.
- [ ] Pages et formulaires correspondants.
- [ ] Validations et règles métier de ces modules.
- [ ] Données de démonstration commerciales : clients, catégories, produits et commandes.
- [ ] Courte documentation expliquant les fonctionnalités et règles métier développées.

---

# 3. Membre 2 — Authentification, administration et tableau de bord

## Objectif et responsabilité
Le Membre 2 développe la sécurité de l'application, les comptes utilisateurs, les rôles et permissions, le profil, les statistiques et le journal des actions.

## 3.1 Module Authentification
- [X] Créer la page de connexion.
- [X] Créer la page d'inscription uniquement si l'inscription est prévue dans le projet.
- [ ] Définir si les comptes sont créés librement ou uniquement par l'Administrateur.
- [X] Vérifier les identifiants côté serveur.
- [X] Stocker les mots de passe sous forme de hachage sécurisé ; ne jamais les enregistrer en clair.
- [X] Mettre en place la session ou le mécanisme de jeton retenu.
- [X] Mettre en place la déconnexion.
- [X] Empêcher l'accès aux pages privées sans connexion.
- [X] Prévoir des messages d'erreur compréhensibles sans afficher de détails techniques sensibles.
- [ ] Gérer les états de chargement et les erreurs de formulaire.
- [ ] Réaliser la réinitialisation du mot de passe par e-mail si le niveau avancé est retenu.

## 3.2 Module Rôles et autorisations
- [X] Créer les rôles Visiteur, Utilisateur, Gestionnaire et Administrateur.
- [ ] Mettre en place une vérification des permissions côté serveur pour chaque route et chaque action protégée.
- [ ] Adapter le menu, les pages et les boutons visibles selon le rôle connecté.
- [ ] Visiteur : autoriser uniquement la consultation des informations publiques, par exemple le menu, les produits disponibles et les prix.
- [ ] Utilisateur : autoriser la consultation et la gestion des clients et commandes dans les limites fixées par la matrice des droits.
- [ ] Gestionnaire : autoriser la gestion des clients, catégories, produits, commandes et la consultation du suivi commercial.
- [ ] Administrateur : autoriser la gestion des comptes, des rôles et des droits.
- [ ] Interdire à l'Administrateur les opérations commerciales si la séparation des responsabilités est conservée.
- [ ] Tester les routes directement, même lorsque le bouton correspondant est masqué dans l'interface.

## 3.3 Module Gestion des utilisateurs
- [ ] Créer la liste des utilisateurs.
- [ ] Afficher le nom, l'adresse e-mail, le rôle et le statut du compte.
- [ ] Créer un compte utilisateur.
- [ ] Modifier les informations d'un compte.
- [ ] Attribuer ou modifier un rôle.
- [ ] Activer ou désactiver un compte.
- [ ] Encadrer la suppression d'un compte afin de préserver les commandes historiques.
- [ ] Empêcher la désactivation accidentelle du dernier Administrateur.
- [ ] Afficher des messages de confirmation et d'erreur.
- [ ] Réserver toutes ces opérations au rôle Administrateur.

## 3.4 Module Profil et paramètres
- [ ] Créer la page de profil.
- [ ] Afficher les informations du compte connecté.
- [ ] Permettre la modification des informations personnelles autorisées.
- [ ] Permettre le changement de mot de passe.
- [ ] Demander le mot de passe actuel ou une vérification supplémentaire lorsque nécessaire.
- [ ] Afficher un message après la modification du profil ou du mot de passe.

## 3.5 Module Tableau de bord
- [ ] Définir avec le Membre 1 la définition exacte d'une vente et du chiffre d'affaires.
- [ ] Afficher le nombre de commandes sur une période.
- [ ] Afficher le chiffre d'affaires sur une période.
- [ ] Afficher le montant moyen d'une commande si pertinent.
- [ ] Afficher les produits les plus vendus.
- [ ] Ajouter des filtres par jour, semaine et mois.
- [ ] Ajouter au moins un graphique adapté aux données.
- [ ] Exclure ou traiter explicitement les commandes annulées dans les calculs.
- [ ] Vérifier les résultats avec un jeu de données dont les totaux sont connus.
- [ ] Réserver le tableau de bord commercial au Gestionnaire, selon la matrice des droits.

## 3.6 Journal des actions — niveau avancé
- [ ] Définir avec le Membre 1 les opérations commerciales importantes à tracer.
- [ ] Prévoir l'entité AuditLog si le niveau avancé est réalisé.
- [ ] Enregistrer l'utilisateur, l'action, la date et les informations utiles.
- [ ] Tracer les actions sensibles : création/modification/désactivation de compte, changement de rôle et opérations importantes.
- [ ] Créer une page de consultation du journal réservée à l'Administrateur.
- [ ] Ne jamais enregistrer les mots de passe, jetons ou autres secrets dans le journal.

## 3.7 Tests et vérifications du Membre 2
- [ ] Tester la connexion et la déconnexion.
- [ ] Tester l'inscription si elle est activée.
- [ ] Vérifier qu'un utilisateur déconnecté ne peut pas ouvrir une page privée.
- [ ] Tester chaque rôle avec un compte de démonstration.
- [ ] Vérifier qu'un Visiteur ne peut pas créer de commande ni consulter les données privées.
- [ ] Vérifier qu'un Utilisateur ne peut pas gérer les produits, les catégories ou les comptes.
- [ ] Vérifier qu'un Gestionnaire ne peut pas attribuer des rôles.
- [ ] Vérifier que seul l'Administrateur peut gérer les comptes et les permissions.
- [ ] Tester la modification du profil et du mot de passe.
- [ ] Vérifier les statistiques avec des données de test connues.
- [ ] Vérifier que les routes protégées refusent les requêtes non autorisées.

## 3.8 Livrables du Membre 2
- [ ] Code source de l'authentification et de la gestion des sessions ou jetons.
- [ ] Code source des rôles et permissions.
- [ ] Pages de gestion des utilisateurs et du profil.
- [ ] Tableau de bord et graphiques.
- [ ] Journal des actions si le niveau avancé est réalisé.
- [ ] Comptes de démonstration pour les quatre rôles (le Visiteur peut être un accès sans connexion).
- [ ] Courte documentation expliquant l'authentification, les droits et les indicateurs.

---

# 4. Intégration et validation finale — les deux membres

## 4.1 Intégration
- [ ] **[COMMUN]** Intégrer les modules du Membre 1 et du Membre 2 dans la même application.
- [ ] **[COMMUN]** Vérifier que les noms de routes, les formats de données et les réponses API sont cohérents.
- [ ] **[COMMUN]** Vérifier que les contrôles d'accès fonctionnent sur toutes les pages et toutes les actions.
- [ ] **[COMMUN]** Vérifier qu'une commande créée apparaît dans la liste des commandes et dans le tableau de bord selon les règles retenues.
- [ ] **[COMMUN]** Vérifier que les références entre clients, commandes et lignes de commande sont correctes.
- [ ] **[COMMUN]** Corriger les erreurs d'intégration.

## 4.2 Tests de démonstration exigés
- [ ] **[COMMUN]** S'inscrire ou utiliser un compte créé par l'Administrateur, selon le choix retenu.
- [ ] **[COMMUN]** Se connecter avec les différents rôles.
- [ ] **[COMMUN]** Créer un client.
- [ ] **[COMMUN]** Créer ou consulter des produits et catégories.
- [ ] **[COMMUN]** Enregistrer une commande contenant plusieurs produits.
- [ ] **[COMMUN]** Filtrer une liste.
- [ ] **[COMMUN]** Tenter une action interdite et vérifier que l'accès est refusé.
- [ ] **[COMMUN]** Supprimer ou désactiver un élément avec confirmation.
- [ ] **[COMMUN]** Consulter le tableau de bord.

## 4.3 Livrables finaux
- [ ] **[COMMUN]** Dépôt Git contenant le code source et un README clair.
- [ ] **[COMMUN]** Script SQL du schéma de base de données.
- [ ] **[COMMUN]** Jeu de données de démonstration.
- [ ] **[COMMUN]** Maquettes des interfaces.
- [ ] **[COMMUN]** Application fonctionnelle.
- [ ] **[COMMUN]** Note de recherche : réponse courte à chaque piste du cahier des charges, avec les sources consultées.
- [ ] **[COMMUN]** Préparer la présentation orale : chacun doit savoir expliquer l'ensemble du projet, pas seulement son module.

---

# 5. Ordre de réalisation recommandé

| Ordre | Tâche | Responsable |
|---|---|---|
| 1 | Analyse du besoin, règles métier et maquettes | Les deux |
| 2 | MCD, MLD et script SQL initial | Les deux |
| 3 | Authentification et rôles | Membre 2 |
| 4 | Gestion des clients | Membre 1 |
| 5 | Gestion des catégories et produits | Membre 1 |
| 6 | Gestion des commandes et lignes de commande | Membre 1 |
| 7 | Gestion des utilisateurs et profil | Membre 2 |
| 8 | Tableau de bord et statistiques | Membre 2 |
| 9 | Journal des actions et réinitialisation par e-mail | Membre 2, si niveau avancé |
| 10 | Intégration, tests, documentation et démonstration | Les deux |

## Priorités par niveau du cahier des charges

- **Niveau 1 — Socle obligatoire :** inscription/connexion, rôles, gestion des clients (liste, détail, formulaire et suppression).
- **Niveau 2 — Complet :** produits, commandes, tri, recherche, filtres, tableau de bord et profil.
- **Niveau 3 — Avancé :** mot de passe oublié par e-mail, historique, corbeille et journal des actions.

> **Important :** les rôles définissent les droits dans l'application ; les Membres 1 et 2 définissent qui développe chaque module. Même si chacun a un responsable principal, les deux membres doivent participer à la conception, aux tests et à la démonstration.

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

