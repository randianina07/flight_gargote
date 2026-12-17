<?php

class CommandePresenterV2
{
    public static function presenter(array $commande): array
    {
        $resultat = [
            'id' => (int) $commande['id'],
            'numero' => $commande['numero'] ?? null,
            'client_id' => isset($commande['client_id'])
                ? (int) $commande['client_id']
                : null,

            'utilisateur_id' => isset($commande['utilisateur_id'])
                ? (int) $commande['utilisateur_id']
                : null,

            'statut_id' => isset($commande['statut_id'])
                ? (int) $commande['statut_id']
                : null,

            'statut_code' => $commande['statut_code'] ?? null,
            'statut_libelle' => $commande['statut_libelle'] ?? null,

            // Le modèle utilise "total", la v2 le présente comme un montant.
            'montant' => [
                'valeur' => (float) ($commande['total'] ?? 0),
                'devise' => 'MGA'
            ],

            // Le modèle utilise déjà date_commande.
            'date_commande' => $commande['date_commande'] ?? null,

            'commentaire' => $commande['commentaire'] ?? null
        ];

        // Informations supplémentaires présentes lors de la lecture d'une commande.
        if (isset($commande['lignes'])) {
            $resultat['lignes'] = $commande['lignes'];
        }

        if (isset($commande['client_nom'])) {
            $resultat['client_nom'] = $commande['client_nom'];
        }

        if (isset($commande['client_prenom'])) {
            $resultat['client_prenom'] = $commande['client_prenom'];
        }

        return $resultat;
    }
}