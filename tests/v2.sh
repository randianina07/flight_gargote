#!/bin/bash

BASE="http://localhost:8000/api/v2"

if [ -z "$COOKIE" ]; then
    echo "Erreur : définis COOKIE avec ton cookie de session."
    exit 1
fi

tester() {
    NOM="$1"
    CODE_ATTENDU="$2"
    shift 2

    CODE=$(curl -sS -o "/tmp/v2_${NOM}.json" \
        -w "%{http_code}" \
        -b "$COOKIE" "$@")

    if [ "$CODE" = "$CODE_ATTENDU" ]; then
        echo "[OK] $NOM : HTTP $CODE"
    else
        echo "[ERREUR] $NOM : attendu $CODE_ATTENDU, obtenu $CODE"
        cat "/tmp/v2_${NOM}.json"
        return 1
    fi

    php -r '
        json_decode(file_get_contents($argv[1]));
        exit(json_last_error() === JSON_ERROR_NONE ? 0 : 1);
    ' "/tmp/v2_${NOM}.json" || {
        echo "[ERREUR] JSON invalide : $NOM"
        return 1
    }
}

tester liste 200 \
    "$BASE/commandes?page=1&limite=5"

tester filtre 200 \
    "$BASE/commandes?statut=EN_ATTENTE"

tester detail 200 \
    "$BASE/commandes/1"

tester introuvable 404 \
    "$BASE/commandes/999999"

tester post_invalide 400 \
    -X POST "$BASE/commandes" \
    -H "Content-Type: application/json" \
    -d 'invalid-json'

tester put_inexistant 404 \
    -X PUT "$BASE/commandes/999999" \
    -H "Content-Type: application/json" \
    -d '{}'

tester delete_inexistant 404 \
    -X DELETE "$BASE/commandes/999999"

echo "Tests v2 terminés."