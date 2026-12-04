<?php
class ProkerController extends BaseController {
    private function collectFormData(): array {
        return [
            'id_divisi' => (int)$this->input('id_divisi'),
            'nama_proker' => $this->inputString('nama_proker'),
            'periode' => $this->inputString('periode'),
            'tanggal_pelaksanaan' => $this->inputString('tanggal_pelaksanaan') ?: null,
            'status_persiapan' => $this->inputString('status_persiapan', 'Perencanaan'),
            'total_rab' => $this->inputString('total_rab', '0'),
            'konsep_kegiatan' => $this->inputString('konsep_kegiatan'),
        ];
    }

    private function handlePjSlotAction(?int $idProker = null): void {
        $action = $this->inputString('pj_action');
        if ($action === '') {
            return;
        }

        $rawSlots = $_POST['pengurus'] ?? [''];
        $slots = is_array($rawSlots)
            ? array_values(array_map(static fn($v): string => is_scalar($v) ? trim((string)$v) : '', $rawSlots))
            : [''];
        if (!$slots) {
            $slots = [''];
        }

        if ($action === 'add') {
            $slots[] = '';
        } elseif (str_starts_with($action, 'remove_')) {
            $index = (int)substr($action, 7);
            if (count($slots) > 1) {
                array_splice($slots, $index, 1);
            } else {
                $slots = [''];
            }
        }

        $_SESSION['proker_form_state'] = [
            'id_proker' => $idProker,
            'data' => $this->collectFormData(),
            'slots' => $slots,
        ];

        $query = ($idProker !== null && $idProker > 0) ? ['edit' => $idProker] : [];
        $this->redirect('proker/index', $query, 'form-proker');
    }

    private function saveAssignments(int $idProker): void {
        $ids = $_POST['pengurus'] ?? [];
        if (!is_array($ids)) {
            return;
        }
        $seen = [];
        $detailModel = new DetailPengurusProker();
        foreach ($ids as $pid) {
            $pengurusId = (int)$pid;
            if ($pengurusId > 0 && !isset($seen[$pengurusId])) {
                $seen[$pengurusId] = true;
                $detailModel->create([
                    'id_pengurus' => $pengurusId,
                    'id_proker' => $idProker,
                    'jobdesk' => 'Penanggung Jawab',
                ]);
            }
        }
    }

    public function index(): void {
        $this->requireRole(['kepala_departemen', 'kepala_divisi', 'pengurus']);
        $db = Database::getConnection();

        $q = trim((string)($_GET['q'] ?? ''));
        $filterDivisi = trim((string)($_GET['divisi'] ?? ''));
        $filterStatus = trim((string)($_GET['status'] ?? ''));
        $filterPeriode = trim((string)($_GET['periode'] ?? ''));
        $sort = $this->normalizeSort((string)($_GET['sort'] ?? 'newest'), ['newest', 'az', 'za'], 'newest');

        $sql = "SELECT p.*, d.nama_divisi FROM program_kerja p JOIN divisi d ON d.id_divisi = p.id_divisi WHERE 1=1";
        $params = [];

        if ($q !== '') {
            $sql .= " AND (p.nama_proker LIKE ? OR p.konsep_kegiatan LIKE ? OR d.nama_divisi LIKE ? OR p.periode LIKE ?)";
            $like = "%$q%";
            $params = array_merge($params, [$like, $like, $like, $like]);
        }
        if ($filterDivisi !== '' && ctype_digit($filterDivisi)) {
            $sql .= " AND p.id_divisi = ?";
            $params[] = (int)$filterDivisi;
        }
        if (in_array($filterStatus, ['Perencanaan', 'Persiapan', 'Pelaksanaan', 'Selesai'], true)) {
            $sql .= " AND p.status_persiapan = ?";
            $params[] = $filterStatus;
        }
        if ($filterPeriode !== '' && $filterPeriode !== 'all') {
            $sql .= " AND p.periode = ?";
            $params[] = $filterPeriode;
        }

        $orderMap = [
            'az' => 'p.nama_proker ASC, p.id_proker DESC',
            'za' => 'p.nama_proker DESC, p.id_proker DESC',
            'newest' => 'p.id_proker DESC',
        ];
        $sql .= " ORDER BY " . $orderMap[$sort];

        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll();

        $detailRows = $db->query("
            SELECT dp.id_proker, dp.id_pengurus, dp.jobdesk, pg.nama_pengurus
            FROM detail_pengurus_proker dp
            JOIN pengurus pg ON pg.id_pengurus = dp.id_pengurus
            ORDER BY dp.id_detail ASC
        ")->fetchAll();

        $assignmentsByProker = [];
        foreach ($detailRows as $d) {
            $assignmentsByProker[(int)$d['id_proker']][] = $d;
        }

        $canManage = $this->hasRole(['kepala_departemen', 'kepala_divisi']);

        $periods = $db->query("
            SELECT DISTINCT periode FROM program_kerja
            WHERE periode IS NOT NULL AND TRIM(periode) <> ''
            ORDER BY periode DESC
        ")->fetchAll(PDO::FETCH_COLUMN);

        $editProker = null;
        $editAssignments = [];
        $pjSlots = [''];

        if ($canManage && !empty($_GET['edit'])) {
            $editId = (int)$_GET['edit'];
            $editProker = (new ProgramKerja())->find($editId);
            if ($editProker) {
                $editAssignments = $assignmentsByProker[$editId] ?? [];
                if ($editAssignments) {
                    $pjSlots = array_map(static fn($a): string => (string)$a['id_pengurus'], $editAssignments);
                }
            }
        }

        if ($canManage && !empty($_SESSION['proker_form_state'])) {
            $saved = $_SESSION['proker_form_state'];
            unset($_SESSION['proker_form_state']);
            $savedId = $saved['id_proker'] ?? null;
            $currentEditId = $editProker ? (int)$editProker['id_proker'] : null;
            if ($savedId === $currentEditId) {
                $formData = $saved['data'] ?? [];
                if ($editProker) {
                    $editProker = array_merge($editProker, $formData);
                } else {
                    $editProker = $formData;
                }
                $pjSlots = !empty($saved['slots']) ? $saved['slots'] : [''];
            }
        }

        $isEditing = !empty($editProker['id_proker']);

        $this->render('proker/index', [
            'title' => 'Program Kerja',
            'rows' => $rows,
            'assignmentsByProker' => $assignmentsByProker,
            'divisi' => (new Divisi())->all(),
            'pengurus' => $canManage ? (new Pengurus())->all() : [],
            'periods' => $periods,
            'canManage' => $canManage,
            'editProker' => $editProker,
            'isEditing' => $isEditing,
            'pjSlots' => $pjSlots,
            'filterQ' => $q,
            'filterDivisi' => $filterDivisi,
            'filterStatus' => $filterStatus,
            'filterPeriode' => $filterPeriode,
            'sort' => $sort,
        ]);
    }

    public function store(): void {
        $this->requireRole(['kepala_departemen', 'kepala_divisi']);
        $this->handlePjSlotAction(null);

        $data = $this->collectFormData();

        $v = (new Validator())
            ->required($data, ['id_divisi', 'nama_proker', 'periode'])
            ->numeric($data, ['total_rab'])
            ->min($data, ['total_rab'], 0)
            ->notNegativeString($data, ['periode'])
            ->inList($data, 'status_persiapan', ['Perencanaan', 'Persiapan', 'Pelaksanaan', 'Selesai']);

        if ($data['id_divisi'] <= 0 || !$v->valid()) {
            $_SESSION['flash'] = $data['id_divisi'] <= 0
                ? 'Divisi pengampu tidak valid.'
                : implode(' ', $v->errors());
            $this->redirect('proker/index');
        }

        $db = Database::getConnection();
        $db->beginTransaction();
        try {
            $id = (new ProgramKerja())->create($data);
            $this->saveAssignments($id);
            $db->commit();
            $_SESSION['flash'] = 'Program kerja berhasil ditambahkan.';
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            $_SESSION['flash'] = 'Gagal menyimpan program kerja. Periksa data dan penugasan.';
        }
        $this->redirect('proker/index');
    }

    public function update(): void {
        $this->requireRole(['kepala_departemen', 'kepala_divisi']);
        $idProker = (int)$this->input('id_proker');
        $this->handlePjSlotAction($idProker);

        $data = $this->collectFormData();

        $v = (new Validator())
            ->required($data, ['id_divisi', 'nama_proker', 'periode'])
            ->numeric($data, ['total_rab'])
            ->min($data, ['total_rab'], 0)
            ->notNegativeString($data, ['periode'])
            ->inList($data, 'status_persiapan', ['Perencanaan', 'Persiapan', 'Pelaksanaan', 'Selesai']);

        if ($idProker <= 0 || $data['id_divisi'] <= 0 || !$v->valid()) {
            $_SESSION['flash'] = ($idProker <= 0 || $data['id_divisi'] <= 0)
                ? 'Program kerja atau divisi tidak valid.'
                : implode(' ', $v->errors());
            $this->redirect('proker/index');
        }

        $db = Database::getConnection();
        $db->beginTransaction();
        try {
            (new ProgramKerja())->update($idProker, $data);
            $db->prepare("DELETE FROM detail_pengurus_proker WHERE id_proker = ?")->execute([$idProker]);
            $this->saveAssignments($idProker);
            $db->commit();
            $_SESSION['flash'] = 'Program kerja berhasil diperbarui.';
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            $_SESSION['flash'] = 'Gagal memperbarui program kerja. Periksa data dan penugasan.';
        }
        $this->redirect('proker/index');
    }

    public function delete(): void {
        $this->requireRole(['kepala_departemen', 'kepala_divisi']);
        try {
            (new ProgramKerja())->delete((int)$this->input('id'));
            $_SESSION['flash'] = 'Program kerja dihapus.';
        } catch (Throwable $e) {
            $_SESSION['flash'] = 'Program kerja tidak dapat dihapus.';
        }
        $this->redirect('proker/index');
    }
}
