<?php

class DashboardService
{
    public const PERIODES = ['jour', 'semaine', 'mois'];

    private const MOIS = [
        1 => 'janvier', 'février', 'mars', 'avril', 'mai', 'juin',
        'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'
    ];

    private const JOURS = [
        1 => 'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche'
    ];

    private const JOURS_COURTS = [
        1 => 'Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim'
    ];

    private DashboardRepository $repository;

    public function __construct(DashboardRepository $repository)
    {
        $this->repository = $repository;
    }

    public function calculerPeriode(?string $type, ?string $date): array
    {
        $type = in_array($type, self::PERIODES, true) ? $type : 'mois';

        $reference = DateTimeImmutable::createFromFormat('!Y-m-d', (string) $date);
        $erreurs = DateTimeImmutable::getLastErrors();

        if ($reference === false || ($erreurs && ($erreurs['warning_count'] > 0 || $erreurs['error_count'] > 0))) {
            $reference = new DateTimeImmutable('today');
        }

        switch ($type) {
            case 'jour':
                $debut = $reference;
                $fin = $debut->modify('+1 day');
                $libelle = self::JOURS[(int) $debut->format('N')] . ' ' . $this->dateLongue($debut);
                break;

            case 'semaine':
                $debut = $reference->modify('-' . ((int) $reference->format('N') - 1) . ' days');
                $fin = $debut->modify('+7 days');
                $dernierJour = $fin->modify('-1 day');
                $libelle = 'Semaine du ' . $this->dateLongue($debut) . ' au ' . $this->dateLongue($dernierJour);
                break;

            default: // mois
                $debut = $reference->modify('first day of this month');
                $fin = $debut->modify('first day of next month');
                $libelle = ucfirst(self::MOIS[(int) $debut->format('n')]) . ' ' . $debut->format('Y');
                break;
        }

        return [
            'type' => $type,
            'date' => $reference->format('Y-m-d'),
            'debut' => $debut,
            'fin' => $fin,
            'libelle' => $libelle,
            'precedente' => $debut->modify('-1 day')->format('Y-m-d'),
            'suivante' => $fin->format('Y-m-d'),
        ];
    }

    public function statistiques(array $periode, int $limiteProduits = 5): array
    {
        $debut = $periode['debut']->format('Y-m-d');
        $fin = $periode['fin']->format('Y-m-d');

        $ventes = $this->repository->totaux($debut, $fin);
        $annulees = $this->repository->totaux($debut, $fin, true);

        return [
            'nombreCommandes' => $ventes['nombre'],
            'chiffreAffaires' => $ventes['montant'],
            'panierMoyen' => $ventes['nombre'] > 0
                ? round($ventes['montant'] / $ventes['nombre'], 2)
                : null,
            'nombreAnnulees' => $annulees['nombre'],
            'montantAnnule' => $annulees['montant'],
            'produits' => $this->repository->produitsLesPlusVendus($debut, $fin, $limiteProduits),
            'evolution' => $this->evolution($periode),
        ];
    }

    private function evolution(array $periode): array
    {
        if ($periode['type'] === 'jour') {
            $debut = $periode['debut']->modify('-6 days');
            $fin = $periode['fin'];
        } else {
            $debut = $periode['debut'];
            $fin = $periode['fin'];
        }

        $donnees = $this->repository->ventesParJour($debut->format('Y-m-d'), $fin->format('Y-m-d'));
        $tranches = [];

        for ($jour = $debut; $jour < $fin; $jour = $jour->modify('+1 day')) {
            $cle = $jour->format('Y-m-d');
            $numero = (int) $jour->format('N');

            $tranches[] = [
                'libelle' => $periode['type'] === 'mois'
                    ? $jour->format('j')
                    : self::JOURS_COURTS[$numero] . ' ' . $jour->format('j'),
                'detail' => self::JOURS[$numero] . ' ' . $this->dateLongue($jour),
                'nombre' => $donnees[$cle]['nombre'] ?? 0,
                'montant' => $donnees[$cle]['montant'] ?? 0.0,
                'selection' => $periode['type'] === 'jour' && $cle === $periode['debut']->format('Y-m-d'),
            ];
        }

        return $tranches;
    }

    private function dateLongue(DateTimeImmutable $date): string
    {
        return $date->format('j') . ' ' . self::MOIS[(int) $date->format('n')] . ' ' . $date->format('Y');
    }
}