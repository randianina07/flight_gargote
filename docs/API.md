# API REST — Gargote

## 1. Présentation

L'application Gargote expose les commandes sous forme de services REST JSON avec deux versions :

- **API v1** : première version, désormais dépréciée.
- **API v2** : version améliorée avec pagination, filtrage et format de réponse détaillé.

Base URL :

```text
http://localhost:8000
```

Les deux versions utilisent le même modèle `Commande` et la même base SQLite que l'application web.

## 2. Authentification

Les routes de commandes nécessitent une session utilisateur valide.

Pour les exemples `curl`, on utilise le cookie de session PHP :

```bash
export COOKIE="PHPSESSID=VOTRE_COOKIE"
```

Dans les exemples suivants, ajoutez :

```bash
-b "$COOKIE"
```

aux commandes `curl`.

## 3. API v1

Base :

```text
/api/v1/commandes
```

| Verbe | Route | Description | Succès | Erreurs possibles |
|---|---|---|---|---|
| GET | `/commandes` | Lister les commandes | 200 | 401, 500 |
| GET | `/commandes/{id}` | Consulter une commande | 200 | 401, 404 |
| POST | `/commandes` | Créer une commande | 201 | 400, 401 |
| PUT | `/commandes/{id}` | Modifier une commande | 200 | 400, 401, 404 |
| DELETE | `/commandes/{id}` | Supprimer une commande | 204 | 401, 404 |

### 3.1 Lister les commandes

```bash
curl -i -b "$COOKIE" \
http://localhost:8000/api/v1/commandes
```

Réponse indicative :

```json
[
  {
    "id": 1,
    "numero": "...",
    "client_id": 1,
    "total": 15000,
    "date_commande": "2026-12-18"
  }
]
```

La v1 conserve le format de données existant du projet.

### 3.2 Consulter une commande

```bash
curl -i -b "$COOKIE" \
http://localhost:8000/api/v1/commandes/1
```

Réponse : objet JSON représentant la commande.

Si elle n'existe pas :

```json
{
  "erreur": "Commande introuvable."
}
```

Code HTTP : `404`.

### 3.3 Créer une commande

```bash
curl -i -X POST \
http://localhost:8000/api/v1/commandes \
-b "$COOKIE" \
-H "Content-Type: application/json" \
-d '{
  "client_id": 1,
  "date_commande": "2026-12-18",
  "commentaire": "Commande de test",
  "lignes": []
}'
```

Le corps doit respecter les règles du modèle `Commande::creer()`, notamment la structure attendue pour les lignes de commande.

En cas de succès :

- Code HTTP : `201`
- En-tête `Location` : adresse de la nouvelle commande.
- Corps : commande créée.

### 3.4 Modifier une commande

```bash
curl -i -X PUT \
http://localhost:8000/api/v1/commandes/1 \
-b "$COOKIE" \
-H "Content-Type: application/json" \
-d '{
  "client_id": 1,
  "date_commande": "2026-12-18",
  "commentaire": "Commande modifiée",
  "lignes": []
}'
```

Code de succès : `200`.

Les règles de modification du modèle restent applicables.

### 3.5 Supprimer une commande

```bash
curl -i -X DELETE \
http://localhost:8000/api/v1/commandes/1 \
-b "$COOKIE"
```

Code de succès : `204`, sans corps de réponse.

La suppression respecte les règles métier existantes.

## 4. API v2

Base :

```text
/api/v2/commandes
```

| Verbe | Route | Description | Succès | Erreurs possibles |
|---|---|---|---|---|
| GET | `/commandes` | Lister les commandes | 200 | 400, 401, 500 |
| GET | `/commandes/{id}` | Consulter une commande | 200 | 401, 403, 404, 500 |
| POST | `/commandes` | Créer une commande | 201 | 400, 401, 500 |
| PUT | `/commandes/{id}` | Modifier une commande | 200 | 400, 401, 403, 404, 500 |
| DELETE | `/commandes/{id}` | Supprimer une commande | 204 | 400, 401, 403, 404, 500 |

### 4.1 Lister les commandes

```bash
curl -i -b "$COOKIE" \
"http://localhost:8000/api/v2/commandes?page=1&limite=5"
```

Réponse indicative :

```json
{
  "data": [
    {
      "id": 1,
      "numero": "...",
      "client_id": 1,
      "utilisateur_id": 1,
      "statut_id": 1,
      "statut_code": "EN_ATTENTE",
      "statut_libelle": "En attente",
      "montant": {
        "valeur": 15000,
        "devise": "MGA"
      },
      "date_commande": "2026-12-18",
      "commentaire": null
    }
  ],
  "meta": {
    "page": 1,
    "limite": 5,
    "total": 1
  }
}
```

### 4.2 Filtrer les commandes

```bash
curl -i -b "$COOKIE" \
"http://localhost:8000/api/v2/commandes?statut=EN_ATTENTE"
```

Le paramètre `statut` permet de filtrer les commandes par leur code de statut.

### 4.3 Consulter une commande

```bash
curl -i -b "$COOKIE" \
http://localhost:8000/api/v2/commandes/1
```

Réponse :

```json
{
  "data": {
    "id": 1,
    "montant": {
      "valeur": 15000,
      "devise": "MGA"
    },
    "date_commande": "2026-12-18"
  }
}
```

Les autres champs disponibles sont ceux produits par `CommandePresenterV2`.

### 4.4 Créer une commande

```bash
curl -i -X POST \
http://localhost:8000/api/v2/commandes \
-b "$COOKIE" \
-H "Content-Type: application/json" \
-d '{
  "client_id": 1,
  "date_commande": "2026-12-18",
  "commentaire": "Commande v2",
  "lignes": []
}'
```

En cas de succès :

- Code HTTP : `201`.
- En-tête `Location`.
- Réponse enveloppée dans `data`.

L'identifiant de l'utilisateur est récupéré depuis la session.

### 4.5 Modifier une commande

```bash
curl -i -X PUT \
http://localhost:8000/api/v2/commandes/1 \
-b "$COOKIE" \
-H "Content-Type: application/json" \
-d '{
  "client_id": 1,
  "date_commande": "2026-12-18",
  "commentaire": "Modification v2",
  "lignes": []
}'
```

Code de succès : `200`.

### 4.6 Supprimer une commande

```bash
curl -i -X DELETE \
http://localhost:8000/api/v2/commandes/1 \
-b "$COOKIE"
```

Code de succès : `204`, sans corps de réponse.

La suppression est réservée aux gestionnaires et administrateurs selon le contrôleur v2.

## 5. Format des erreurs v2

La v2 utilise un format d'erreur détaillé :

```json
{
  "erreur": {
    "code": "VALIDATION",
    "message": "Les données envoyées sont invalides.",
    "champs": {
      "commande": "Détail de l'erreur"
    }
  }
}
```

Principaux codes :

| Code | Signification |
|---|---|
| AUTHENTICATION | Utilisateur non connecté |
| FORBIDDEN | Accès interdit |
| NOT_FOUND | Commande introuvable |
| INVALID_JSON | Corps JSON invalide |
| VALIDATION | Données invalides |
| INVALID_OPERATION | Opération interdite par les règles métier |
| SERVER_ERROR | Erreur interne |

## 6. Différences entre v1 et v2

| Élément | v1 | v2 |
|---|---|---|
| Réponse de liste | Tableau JSON direct | Objet `data` et `meta` |
| Date | `date_commande` du modèle | `date_commande` |
| Montant | Valeur numérique brute | Objet avec `valeur` et `devise` |
| Pagination | Non disponible | `page` et `limite` |
| Filtre | Non disponible | `statut` |
| Erreurs | Message simple | Code, message et champs |
| Présentation | Présentateur v1 | Présentateur v2 |

## 7. Dépréciation de la v1

La version 1 est dépréciée.

Les réponses de la v1 contiennent les en-têtes :

```http
Deprecation: true
Sunset: Wed, 30 Jun 2027 23:59:59 GMT
Link: </api/v2>; rel="successor-version"
```

- Date de dépréciation : 18 décembre 2026.
- Date de retrait prévue : 30 juin 2027.
- Version de remplacement : API v2.

La v1 reste disponible pendant la période de transition.

## 8. Conseils de migration v1 vers v2

1. Remplacer `/api/v1` par `/api/v2`.
2. Lire les résultats dans la propriété `data`.
3. Lire les informations de pagination dans `meta`.
4. Adapter le traitement du montant à `{valeur, devise}`.
5. Adapter le traitement des erreurs au nouvel objet `erreur`.

## 9. Tests

Les scripts de vérification sont disponibles dans :

```text
tests/v1.sh
tests/v2.sh
```

Exécution :

```bash
./tests/v1.sh
./tests/v2.sh
```