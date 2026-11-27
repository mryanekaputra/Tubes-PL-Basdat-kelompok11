<?php
class ProkerController extends BaseController {
    private function saveAssignments(int $idProker): void {
        $ids = $_POST['pengurus'] ?? [];
        $jobs = $_POST['jobdesk'] ?? [];
        if (!is_array($ids) || !is_array($jobs)) {
            return;
        }
        $seen = [];
        $detailModel = new DetailPengurusProker();
        foreach ($ids as $i => $pid) {
            $pengurusId = (int)$pid;
            $job = trim((string)($jobs[$i] ?? ''));
            if ($pengurusId > 0 && $job !== '' && !isset($seen[$pengurusId])) {
                $seen[$pengurusId] = true;
                $detailModel->create([
                    'id_pengurus' => $pengurusId,
                    'id_proker' => $idProker,
                    'jobdesk' => $job,
                ]);
            }
        }
    }

    public function index(): void {
        $this->requireRole(['kepala_departemen', 'kepala_divisi', 'pengurus']);
        $db = Database::getConnection();
        $sql = "SELECT p.*, d.nama_divisi FROM program_kerja p JOIN divisi d ON d.id_divisi = p.id_divisi ORDER BY p.id_proker DESC";
        $rows = $db->query($sql)->fetchAll();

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
        $editProker = null;
        $editAssignments = [];
        if ($canManage && !empty($_GET['edit'])) {
            $editId = (int)$_GET['edit'];
            $editProker = (new ProgramKerja())->find($editId);
            if ($editProker) {
                $editAssignments = $assignmentsByProker[$editId] ?? [];
            }
        }

        $this->render('proker/index', [
            'title' => 'Program Kerja',
            'rows' => $rows,
            'assignmentsByProker' => $assignmentsByProker,
            'divisi' => $canManage ? (new Divisi())->all() : [],
            'pengurus' => $canManage ? (new Pengurus())->all() : [],
            'canManage' => $canManage,
            'editProker' => $editProker,
            'editAssignments' => $editAssignments,
        ]);
    }

    public function store(): void {
        $this->requireRole(['kepala_departemen', 'kepala_divisi']);
        $data = [
            'id_divisi' => (int)$this->input('id_divisi'),
            'nama_proker' => $this->inputString('nama_proker'),
            'periode' => $this->inputString('periode'),
            'tanggal_pelaksanaan' => $this->inputString('tanggal_pelaksanaan') ?: null,
            'status_persiapan' => $this->inputString('status_persiapan'),
            'total_rab' => $this->inputString('total_rab', '0'),
            'konsep_kegiatan' => $this->inputString('konsep_kegiatan'),
        ];

        $v = (new Validator())
            ->required($data, ['id_divisi', 'nama_proker', 'periode'])
            ->numeric($data, ['total_rab'])
            ->inList($data, 'status_persiapan', ['Perencanaan', 'Persiapan', 'Pelaksanaan', 'Selesai']);

        if (!$v->valid()) {
            $_SESSION['flash'] = implode(' ', $v->errors());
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
        $data = [
            'id_divisi' => (int)$this->input('id_divisi'),
            'nama_proker' => $this->inputString('nama_proker'),
            'periode' => $this->inputString('periode'),
            'tanggal_pelaksanaan' => $this->inputString('tanggal_pelaksanaan') ?: null,
            'status_persiapan' => $this->inputString('status_persiapan'),
            'total_rab' => $this->inputString('total_rab', '0'),
            'konsep_kegiatan' => $this->inputString('konsep_kegiatan'),
        ];

        $v = (new Validator())
            ->required($data, ['id_divisi', 'nama_proker', 'periode'])
            ->numeric($data, ['total_rab'])
            ->inList($data, 'status_persiapan', ['Perencanaan', 'Persiapan', 'Pelaksanaan', 'Selesai']);

        if ($idProker <= 0 || !$v->valid()) {
            $_SESSION['flash'] = $idProker <= 0 ? 'Program kerja tidak valid.' : implode(' ', $v->errors());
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
