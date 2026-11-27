<?php
class RapatController extends BaseController {
    public function index(): void {
        $this->requireRole(['kepala_departemen', 'kepala_divisi']);
        $sql = "SELECT r.*, p.nama_proker
                FROM rapat_koordinasi r
                LEFT JOIN program_kerja p ON p.id_proker = r.id_proker
                ORDER BY r.tanggal_rapat DESC";
        $editRapat = null;
        if (!empty($_GET['edit'])) {
            $editRapat = (new RapatKoordinasi())->find((int)$_GET['edit']);
        }

        $this->render('rapat/index', [
            'title' => 'Rapat Koordinasi',
            'rows' => Database::getConnection()->query($sql)->fetchAll(),
            'proker' => (new ProgramKerja())->all(),
            'editRapat' => $editRapat,
        ]);
    }

    public function store(): void {
        $this->requireRole(['kepala_departemen', 'kepala_divisi']);
        $data = [
            'id_proker' => $this->inputString('id_proker') !== '' ? (int)$this->inputString('id_proker') : null,
            'tanggal_rapat' => $this->inputString('tanggal_rapat'),
            'agenda' => $this->inputString('agenda'),
            'media_rapat' => $this->inputString('media_rapat'),
            'hasil_keputusan' => $this->inputString('hasil_keputusan'),
        ];
        $v = (new Validator())->required($data, ['tanggal_rapat', 'agenda']);
        if (!$v->valid()) {
            $_SESSION['flash'] = implode(' ', $v->errors());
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
        $data = [
            'id_proker' => $this->inputString('id_proker') !== '' ? (int)$this->inputString('id_proker') : null,
            'tanggal_rapat' => $this->inputString('tanggal_rapat'),
            'agenda' => $this->inputString('agenda'),
            'media_rapat' => $this->inputString('media_rapat'),
            'hasil_keputusan' => $this->inputString('hasil_keputusan'),
        ];
        $v = (new Validator())->required($data, ['tanggal_rapat', 'agenda']);
        if ($idRapat <= 0 || !$v->valid()) {
            $_SESSION['flash'] = $idRapat <= 0 ? 'Data rapat tidak valid.' : implode(' ', $v->errors());
        } else {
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
