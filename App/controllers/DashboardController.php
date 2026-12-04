<?php
class DashboardController extends BaseController {
    public function index(): void {
        $this->requireRole(['kepala_departemen', 'kepala_divisi', 'pengurus']);
        $model = new Dashboard();
        $periods = $model->availablePeriods();
        $selectedPeriode = $model->resolveSelectedPeriode($_GET['periode'] ?? null, $periods);
        $sortDok = $this->normalizeSort((string)($_GET['sort_dok'] ?? 'newest'), ['newest', 'az', 'za'], 'newest');

        $pageProker = max(1, (int)($_GET['p_proker'] ?? 1));
        $pageDraft = max(1, (int)($_GET['p_draft'] ?? 1));
        $pageDok = max(1, (int)($_GET['p_dok'] ?? 1));
        $pageRapat = max(1, (int)($_GET['p_rapat'] ?? 1));

        $data = [
            'title' => 'Dashboard',
            'periods' => $periods,
            'selectedPeriode' => $selectedPeriode,
            'sortDok' => $sortDok,
            'summary' => $model->summary($selectedPeriode),
            'prokerPage' => $model->prokerList($selectedPeriode, 5, $pageProker),
            'draftPage' => $model->draftDocuments($selectedPeriode, 5, $pageDraft),
            'completenessPage' => $model->completeness($selectedPeriode, 5, $pageDok, $sortDok),
            'rapatPage' => $model->rapatList($selectedPeriode, 5, $pageRapat),
            'divisiRows' => $model->divisiOverview($selectedPeriode),
            'isPengurus' => $this->userRole() === 'pengurus',
            'canManagePengurus' => $this->hasRole(['kepala_departemen']),
        ];

        $this->render('dashboard/index', $data);
    }
}
