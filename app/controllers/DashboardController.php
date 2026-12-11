<?php

class DashboardController
{
    private DashboardService $dashboardService;

    public function __construct(DashboardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }

    public function index(): void
    {
        $periode = $this->dashboardService->calculerPeriode(
            $_GET['periode'] ?? null,
            $_GET['date'] ?? null
        );

        try {
            $statistiques = $this->dashboardService->statistiques($periode);
            $erreur = null;
        } catch (Throwable $e) {
            error_log('Tableau de bord : ' . $e->getMessage());
            $statistiques = null;
            $erreur = 'Impossible de charger les statistiques pour le moment.';
        }

        Flight::render('dashboard/index.php', [
            'periode' => $periode,
            'stats' => $statistiques,
            'erreur' => $erreur,
        ]);
    }
}