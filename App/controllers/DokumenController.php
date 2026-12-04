<?php
class DokumenController extends BaseController {
    public function index(): void {
        $this->requireRole(['kepala_departemen', 'kepala_divisi', 'pengurus']);
        $db = Database::getConnection();

        $filter = trim((string)($_GET['q'] ?? ''));
        $jenis = trim((string)($_GET['jenis'] ?? ''));
        $status = trim((string)($_GET['status'] ?? ''));
        $periode = trim((string)($_GET['periode'] ?? ''));
        $sort = $this->normalizeSort((string)($_GET['sort'] ?? 'newest'), ['newest', 'az', 'za'], 'newest');

        $sql = "SELECT dok.*, p.nama_proker, d.nama_divisi, p.periode
                FROM dokumen_kegiatan dok
                JOIN program_kerja p ON p.id_proker = dok.id_proker
                JOIN divisi d ON d.id_divisi = p.id_divisi
                WHERE 1=1";
        $params = [];

        if ($filter !== '') {
            $sql .= " AND (p.nama_proker LIKE ? OR dok.nama_dokumen LIKE ? OR d.nama_divisi LIKE ? OR dok.jenis_dokumen LIKE ?)";
            $like = "%$filter%";
            $params = array_merge($params, [$like, $like, $like, $like]);
        }
        if ($jenis !== '') {
            $sql .= " AND dok.jenis_dokumen LIKE ?";
            $params[] = "%$jenis%";
        }
        if (in_array($status, ['Draft', 'Final'], true)) {
            $sql .= " AND dok.status_dokumen = ?";
            $params[] = $status;
        }
        if ($periode !== '' && $periode !== 'all') {
            $sql .= " AND p.periode = ?";
            $params[] = $periode;
        }

        $orderMap = [
            'az' => 'dok.nama_dokumen ASC, dok.id_dokumen DESC',
            'za' => 'dok.nama_dokumen DESC, dok.id_dokumen DESC',
            'newest' => 'dok.id_dokumen DESC',
        ];
        $sql .= " ORDER BY " . $orderMap[$sort];

        $st = $db->prepare($sql);
        $st->execute($params);
        $rows = $st->fetchAll();

        $canManage = $this->hasRole(['kepala_departemen', 'kepala_divisi']);

        $periods = $db->query("
            SELECT DISTINCT periode FROM program_kerja
            WHERE periode IS NOT NULL AND TRIM(periode) <> ''
            ORDER BY periode DESC
        ")->fetchAll(PDO::FETCH_COLUMN);

        $editDokumen = null;
        if ($canManage && !empty($_GET['edit'])) {
            $editDokumen = (new DokumenKegiatan())->find((int)$_GET['edit']);
        }

        $this->render('dokumen/index', [
            'title' => 'Arsip Dokumen',
            'rows' => $rows,
            'proker' => $canManage ? (new ProgramKerja())->all() : [],
            'periods' => $periods,
            'canManage' => $canManage,
            'editDokumen' => $editDokumen,
            'filterQ' => $filter,
            'filterJenis' => $jenis,
            'filterStatus' => $status,
            'filterPeriode' => $periode,
            'sort' => $sort,
        ]);
    }

    public function store(): void {
        $this->requireRole(['kepala_departemen', 'kepala_divisi']);
        $data = [
            'id_proker' => (int)$this->input('id_proker'),
            'jenis_dokumen' => $this->inputString('jenis_dokumen'),
            'nama_dokumen' => $this->inputString('nama_dokumen'),
            'tanggal_dokumen' => $this->inputString('tanggal_dokumen') ?: null,
            'status_dokumen' => $this->inputString('status_dokumen'),
            'tautan_drive' => $this->inputString('tautan_drive'),
        ];

        $v = (new Validator())
            ->required($data, ['id_proker', 'jenis_dokumen', 'nama_dokumen', 'tautan_drive'])
            ->inList($data, 'status_dokumen', ['Draft', 'Final']);

        if ($data['id_proker'] <= 0) {
            $_SESSION['flash'] = 'Program kerja tidak valid.';
        } elseif (!filter_var($data['tautan_drive'], FILTER_VALIDATE_URL) || !preg_match('~^https?://~i', $data['tautan_drive'])) {
            $_SESSION['flash'] = 'Tautan Drive harus berupa URL yang valid.';
        } elseif (!$v->valid()) {
            $_SESSION['flash'] = implode(' ', $v->errors());
        } else {
            try {
                (new DokumenKegiatan())->create($data);
                $_SESSION['flash'] = 'Dokumen ditambahkan.';
            } catch (Throwable $e) {
                $_SESSION['flash'] = 'Gagal menyimpan dokumen.';
            }
        }
        $this->redirect('dokumen/index');
    }

    public function update(): void {
        $this->requireRole(['kepala_departemen', 'kepala_divisi']);
        $idDokumen = (int)$this->input('id_dokumen');
        $data = [
            'id_proker' => (int)$this->input('id_proker'),
            'jenis_dokumen' => $this->inputString('jenis_dokumen'),
            'nama_dokumen' => $this->inputString('nama_dokumen'),
            'tanggal_dokumen' => $this->inputString('tanggal_dokumen') ?: null,
            'status_dokumen' => $this->inputString('status_dokumen'),
            'tautan_drive' => $this->inputString('tautan_drive'),
        ];

        $v = (new Validator())
            ->required($data, ['id_proker', 'jenis_dokumen', 'nama_dokumen', 'tautan_drive'])
            ->inList($data, 'status_dokumen', ['Draft', 'Final']);

        if ($idDokumen <= 0 || $data['id_proker'] <= 0) {
            $_SESSION['flash'] = 'Dokumen atau program kerja tidak valid.';
        } elseif (!filter_var($data['tautan_drive'], FILTER_VALIDATE_URL) || !preg_match('~^https?://~i', $data['tautan_drive'])) {
            $_SESSION['flash'] = 'Tautan Drive harus berupa URL yang valid.';
        } elseif (!$v->valid()) {
            $_SESSION['flash'] = implode(' ', $v->errors());
        } else {
            try {
                (new DokumenKegiatan())->update($idDokumen, $data);
                $_SESSION['flash'] = 'Dokumen berhasil diperbarui.';
            } catch (Throwable $e) {
                $_SESSION['flash'] = 'Gagal memperbarui dokumen.';
            }
        }
        $this->redirect('dokumen/index');
    }

    public function delete(): void {
        $this->requireRole(['kepala_departemen', 'kepala_divisi']);
        try {
            (new DokumenKegiatan())->delete((int)$this->input('id'));
            $_SESSION['flash'] = 'Dokumen dihapus.';
        } catch (Throwable $e) {
            $_SESSION['flash'] = 'Gagal menghapus dokumen.';
        }
        $this->redirect('dokumen/index');
    }
}
