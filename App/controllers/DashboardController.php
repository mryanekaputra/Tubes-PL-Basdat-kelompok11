<?php
class DashboardController extends BaseController {
    public function index(): void {
        $this->requireRole(['kepala_departemen', 'kepala_divisi']);
        $model = new Dashboard();

        $periodes = $model->availablePeriodes();
        $selectedPeriode = $periodes[0]; // Otomatis memilih periode terbaru (2026/2027)

        if (!empty($_GET['periode'])) {
            $requested = trim($_GET['periode']);
            if (preg_match('/^\d{4}\/\d{4}$/', $requested) && in_array($requested, $periodes, true)) {
                $selectedPeriode = $requested;
            }
        }

        $this->render('dashboard/index', [
            'title'           => 'Dashboard',
            'periodes'        => $periodes,
            'selectedPeriode' => $selectedPeriode,
            'summary'         => $model->summary($selectedPeriode),
            'rows'            => $model->completeness($selectedPeriode),
        ]);
    }
}