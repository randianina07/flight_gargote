# Suivi — TP Webservices REST avec versions

**Binôme** : ETU004060 + ETU003912
**Classe / promotion** : P18A
**Dépôt Git** :(https://github.com/randianina07/flight_gargote.git)

> Remplissez ce fichier au fil du TP, après chaque partie. Il sera récupéré en fin de séance.
> Statuts possibles : `À faire` · `En cours` · `Fait` · `Bloqué`

---

## 1. Avancement

| Partie | Intitulé | Statut | Temps passé (min) | Commit (hash court) |
|--------|----------|--------|-------------------|---------------------|
| 0 | Préparation | `Fait`| 2h| init |
| 1 | Isoler le modèle | `Fait` | 30min |  |
| 2 | Première route API v1 | `Fait` | 30min | |
| 3 | Codes HTTP et erreurs JSON | `Fait` | 15min |ajout des codes http et erreurs JSON dans les fonctions du controller |
| 4 | POST, PUT, DELETE | `Fait` | | |
| 5 | Validation et format d'erreur v1 | À faire | | |
| 6 | Pourquoi versionner (exercice) | À faire | | |
| 7 | Version 2 | Fait | 1h | ajout de version 2 controller, routes |
| 8 | Dépréciation de la v1 | À faire | | |
| 9 | Documentation | Fait | 30min | ajout docs |
| 10 | Facultatif | À faire | | |

---

## 2. Preuves de fonctionnement

Collez, pour chaque partie terminée, la commande `curl` utilisée et les premières lignes de la réponse (code de statut compris).

### Partie 2 — `GET /api/v1/commandes`

```
(commande + réponse)
```

### Partie 3 — 404 JSON

```
(commande + réponse)
```

### Partie 4 — POST / PUT / DELETE

```
(commandes + codes de statut obtenus)
```

### Partie 5 — Validation (400)

```
(commande + réponse)
```

### Partie 7 — Liste v2 avec pagination et filtre

Commande :
```
curl -i "http://localhost:8000/api/v2/commandes?page=1&limite=5&statut=EN_ATTENTE"
```
Réponse attendue :
```
HTTP/1.1 200 OK
Content-Type: application/json

{
    "data": [
        {
            "id": 1,
            "montant": {
                "valeur": 15000,
                "devise": "MGA"
            },
            "date_commande": "2026-12-18"
        }
    ],
    "meta": {
        "page": 1,
        "limite": 5,
        "total": 1
    }
}
```

### Partie 8 — En-têtes de dépréciation sur la v1

```
(commande + en-têtes reçus)
```

---

## 3. Exercice de la partie 6 : classement des changements

| # | Changement | Compatible ou cassant | Justification (1 phrase) |
|---|------------|-----------------------|--------------------------|
| 1 | Ajouter le champ `email` | Compatible | Les anciens clients peuvent juste ignorer le nouveau champ |
| 2 | Renommer `date_cmd` en `date_commande` | Cassant | Les anciens clients utilisent date_cmd donc il ne sera plus trouvé si il est modifié |
| 3 | Passer `montant` à un objet `{valeur, devise}` | Cassant | Il y a changement de type et de structure des données |
| 4 | Ajouter le paramètre facultatif `?statut=` | Compatible | Les anciens requètes fonctionnent toujours même avec/sans |
| 5 | Entourer la liste d'un objet `{ "data": [...] }` | Cassant | Ne réponds plus directement du JSON |
| 6 | Renvoyer 404 au lieu d'une liste vide | Cassant | Le comportement et les codes renvoyés changent également pour les anciens clients |

---

## 4. Questions de réflexion

**Partie 2 — Que renvoie l'API quand la table est vide ? Est-ce du JSON valide ?**

L'API renvoie une liste vide avec le code 200. Oui c'est du JSON valide car une liste vide est une structure JSON autorisée

**Partie 7 — Pourquoi n'est-il pas nécessaire de dupliquer le SQL entre la v1 et la v2 ?**

Il n'est pas important de dupliquer le SQL entre la v1 et la v2 car les requêtes SQL se trouvent au niveau du modèle et il suffit juste d'y faire appel dans les controllers et de les utiliser comme demandé

**Partie 7 — Où modifier le code si une nouvelle règle de validation apparaît ? Combien de fichiers sont concernés ?**

Il faut modifier dans le modèle là où se trouve les règles de validation et ainsi la règle est appliquée aux controllers sans besoin de la dupliquer

**Partie 7 — Quel changement du cahier aurait pu être ajouté à la v1 sans la casser ? Pourquoi ne l'a-t-on pas fait ?**

On aurait pu ajouter un paramètre facultatif `?statut=` à la v1 sans la casser mais on ne l'a pas fait pour garder la v1 inchangé et réserver les nouvelles fonctionnalités à la v2

---

## 5. Test de non-régression de la v1

| Appel testé | Réponse identique avant/après la v2 ? (oui/non) | Si non, correction apportée |
|-------------|-----------------------------------------------|-----------------------------|
| Liste | | |
| Un élément | | |
| Élément inexistant (404) | | |
| Création | | |
| Validation (400) | | |
| Suppression | | |

---

## 6. Difficultés rencontrées

| Partie | Difficulté | Solution trouvée (ou question restée ouverte) |
|--------|------------|-----------------------------------------------|
| | | |
| | | |
| | | |

---

## 7. Usage de l'IA

L'IA est autorisée. Notez chaque usage significatif.

| Partie | Outil utilisé | Demande formulée (résumé) | Réponse utilisée telle quelle, adaptée ou rejetée ? | Vérification faite (test, lecture, curl) |
|--------|---------------|---------------------------|------------------------------------------------------|-------------------------------------------|
| | | | | |
| | | | | |
| | | | | |

Question : citez une proposition de l'IA que vous avez dû corriger, et expliquez l'erreur.

…

---

## 8. Répartition du travail dans le binôme

| Membre | Parties principalement réalisées | Parties relues ou testées pour l'autre |
|--------|----------------------------------|----------------------------------------|
| | | |
| | | |

---

## 9. Bilan

**Trois notions retenues :**

1. …
2. …
3. …

**Une chose à améliorer dans votre API si vous aviez deux heures de plus :**

…


