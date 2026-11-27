<?php
class DokumenController extends BaseController {
    public function index(): void {
        $this->requireRole(['kepala_departemen', 'kepala_divisi', 'pengurus']);
        $sql = "SELECT dok.*, p.nama_proker, d.nama_divisi, p.periode
                FROM dokumen_kegiatan dok
                JOIN program_kerja p ON p.id_proker = dok.id_proker
                JOIN divisi d ON d.id_divisi = p.id_divisi
                WHERE 1=1";
        $params = [];
        $filter = trim((string)($_GET['q'] ?? ''));
        $jenis = trim((string)($_GET['jenis'] ?? ''));

        if ($filter !== '') {
            $sql .= " AND (p.nama_proker LIKE ? OR dok.nama_dokumen LIKE ? OR d.nama_divisi LIKE ?)";
            $params = ["%$filter%", "%$filter%", "%$filter%"];
        }
        if ($jenis !== '') {
            $sql .= " AND dok.jenis_dokumen = ?";
            $params[] = $jenis;
        }
        $sql .= " ORDER BY dok.id_dokumen DESC";
        $st = Database::getConnection()->prepare($sql);
        $st->execute($params);

        $canManage = $this->hasRole(['kepala_departemen', 'kepala_divisi']);
        $editDokumen = null;
        if ($canManage && !empty($_GET['edit'])) {
            $editDokumen = (new DokumenKegiatan())->find((int)$_GET['edit']);
        }

        $this->render('dokumen/index', [
            'title' => 'Arsip Dokumen',
            'rows' => $st->fetchAll(),
            'proker' => $canManage ? (new ProgramKerja())->all() : [],
            'canManage' => $canManage,
            'editDokumen' => $editDokumen,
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

        if (!filter_var($data['tautan_drive'], FILTER_VALIDATE_URL) || !preg_match('~^https?://~i', $data['tautan_drive'])) {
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

        if ($idDokumen <= 0) {
            $_SESSION['flash'] = 'Dokumen tidak valid.';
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
