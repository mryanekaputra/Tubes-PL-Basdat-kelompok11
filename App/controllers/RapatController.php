<?php
class RapatController extends BaseController {
    private function isPastDateTime(string $input): bool {
        $ts = strtotime($input);
        if ($ts === false) {
            return true;
        }
        $minAllowed = strtotime(date('Y-m-d H:i:00'));
        return $ts < $minAllowed;
    }

    public function index(): void {
        $this->requireRole(['kepala_departemen', 'kepala_divisi', 'pengurus']);
        $db = Database::getConnection();

        $q = trim((string)($_GET['q'] ?? ''));
        $filterProker = trim((string)($_GET['id_proker'] ?? ''));
        $filterKeputusan = trim((string)($_GET['keputusan'] ?? ''));
        $sort = $this->normalizeSort((string)($_GET['sort'] ?? 'newest'), ['newest', 'oldest', 'az', 'za'], 'newest');

        $sql = "SELECT r.*, p.nama_proker
                FROM rapat_koordinasi r
                LEFT JOIN program_kerja p ON p.id_proker = r.id_proker
                WHERE 1=1";
        $params = [];

        if ($q !== '') {
            $sql .= " AND (r.agenda LIKE ? OR r.hasil_keputusan LIKE ? OR r.media_rapat LIKE ? OR p.nama_proker LIKE ?)";
            $like = "%$q%";
            $params = array_merge($params, [$like, $like, $like, $like]);
        }
        if ($filterProker === 'umum') {
            $sql .= " AND r.id_proker IS NULL";
        } elseif ($filterProker !== '' && ctype_digit($filterProker)) {
            $sql .= " AND r.id_proker = ?";
            $params[] = (int)$filterProker;
        }
        if ($filterKeputusan === 'ada') {
            $sql .= " AND r.hasil_keputusan IS NOT NULL AND TRIM(r.hasil_keputusan) <> ''";
        } elseif ($filterKeputusan === 'kosong') {
            $sql .= " AND (r.hasil_keputusan IS NULL OR TRIM(r.hasil_keputusan) = '')";
        }

        $orderMap = [
            'newest' => 'r.tanggal_rapat DESC, r.id_rapat DESC',
            'oldest' => 'r.tanggal_rapat ASC, r.id_rapat ASC',
            'az' => 'r.agenda ASC, r.tanggal_rapat DESC',
            'za' => 'r.agenda DESC, r.tanggal_rapat DESC',
        ];
        $sql .= " ORDER BY " . $orderMap[$sort];

        $st = $db->prepare($sql);
        $st->execute($params);
        $rows = $st->fetchAll();

        $canManage = $this->hasRole(['kepala_departemen', 'kepala_divisi']);

        $editRapat = null;
        if ($canManage && !empty($_GET['edit'])) {
            $editRapat = (new RapatKoordinasi())->find((int)$_GET['edit']);
        }

        $this->render('rapat/index', [
            'title' => 'Rapat Koordinasi',
            'rows' => $rows,
            'proker' => (new ProgramKerja())->all(),
            'canManage' => $canManage,
            'editRapat' => $editRapat,
            'filterQ' => $q,
            'filterProker' => $filterProker,
            'filterKeputusan' => $filterKeputusan,
            'sort' => $sort,
        ]);
    }

    public function store(): void {
        $this->requireRole(['kepala_departemen', 'kepala_divisi']);
        $rawProker = $this->inputString('id_proker');
        $data = [
            'id_proker' => $rawProker !== '' ? (int)$rawProker : null,
            'tanggal_rapat' => $this->inputString('tanggal_rapat'),
            'agenda' => $this->inputString('agenda'),
            'media_rapat' => $this->inputString('media_rapat'),
            'hasil_keputusan' => $this->inputString('hasil_keputusan'),
        ];
        $v = (new Validator())->required($data, ['tanggal_rapat', 'agenda']);
        if (!$v->valid()) {
            $_SESSION['flash'] = implode(' ', $v->errors());
        } elseif ($data['id_proker'] !== null && $data['id_proker'] <= 0) {
            $_SESSION['flash'] = 'Program kerja tidak valid.';
        } elseif ($this->isPastDateTime($data['tanggal_rapat'])) {
            $_SESSION['flash'] = 'Tanggal dan waktu rapat tidak boleh di waktu yang sudah lewat. Rapat hanya dapat dibuat untuk jadwal selanjutnya.';
        } else {
            try {
                (new RapatKoordinasi())->create($data);
                $_SESSION['flash'] = 'Rapat ditambahkan.';
            } catch (Throwable $e) {
                $_SESSION['flash'] = 'Gagal menyimpan rapat.';
            }
        }
        $this->redirect('rapat/index');
    }

    public function update(): void {
        $this->requireRole(['kepala_departemen', 'kepala_divisi']);
        $idRapat = (int)$this->input('id_rapat');
        $rawProker = $this->inputString('id_proker');
        $data = [
            'id_proker' => $rawProker !== '' ? (int)$rawProker : null,
            'tanggal_rapat' => $this->inputString('tanggal_rapat'),
            'agenda' => $this->inputString('agenda'),
            'media_rapat' => $this->inputString('media_rapat'),
            'hasil_keputusan' => $this->inputString('hasil_keputusan'),
        ];
        $v = (new Validator())->required($data, ['tanggal_rapat', 'agenda']);
        $existing = $idRapat > 0 ? (new RapatKoordinasi())->find($idRapat) : null;

        if ($idRapat <= 0 || !$existing || !$v->valid()) {
            $_SESSION['flash'] = ($idRapat <= 0 || !$existing) ? 'Data rapat tidak valid.' : implode(' ', $v->errors());
        } elseif ($data['id_proker'] !== null && $data['id_proker'] <= 0) {
            $_SESSION['flash'] = 'Program kerja tidak valid.';
        } else {
            $newFormatted = date('Y-m-d H:i', strtotime($data['tanggal_rapat']));
            $oldFormatted = date('Y-m-d H:i', strtotime($existing['tanggal_rapat']));
            if ($newFormatted !== $oldFormatted && $this->isPastDateTime($data['tanggal_rapat'])) {
                $_SESSION['flash'] = 'Tanggal dan waktu rapat tidak boleh diubah ke waktu yang sudah lewat.';
                $this->redirect('rapat/index', ['edit' => $idRapat]);
            }
            try {
                (new RapatKoordinasi())->update($idRapat, $data);
                $_SESSION['flash'] = 'Data rapat berhasil diperbarui.';
            } catch (Throwable $e) {
                $_SESSION['flash'] = 'Gagal memperbarui data rapat.';
            }
        }
        $this->redirect('rapat/index');
    }

    public function delete(): void {
        $this->requireRole(['kepala_departemen', 'kepala_divisi']);
        try {
            (new RapatKoordinasi())->delete((int)$this->input('id'));
            $_SESSION['flash'] = 'Rapat dihapus.';
        } catch (Throwable $e) {
            $_SESSION['flash'] = 'Gagal menghapus rapat.';
        }
        $this->redirect('rapat/index');
    }
}
