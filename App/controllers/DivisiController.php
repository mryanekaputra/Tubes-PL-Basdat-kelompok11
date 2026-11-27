<?php
class DivisiController extends BaseController {
    public function index(): void {
        $this->requireRole(['kepala_departemen']);
        $this->redirect('pengurus/index');
    }

    public function store(): void {
        $this->requireRole(['kepala_departemen']);
        $data = [
            'nama_divisi' => $this->inputString('nama_divisi'),
            'fokus_kegiatan' => $this->inputString('fokus_kegiatan'),
        ];
        $v = (new Validator())->required($data, ['nama_divisi']);
        if (!$v->valid()) {
            $_SESSION['flash'] = implode(' ', $v->errors());
            $this->redirect('pengurus/index');
        }
        try {
            (new Divisi())->create($data);
            $_SESSION['flash'] = 'Divisi berhasil ditambahkan.';
        } catch (Throwable $e) {
            $_SESSION['flash'] = 'Gagal menyimpan divisi. Nama divisi mungkin sudah digunakan.';
        }
        $this->redirect('pengurus/index');
    }

    public function update(): void {
        $this->requireRole(['kepala_departemen']);
        $id = (int)$this->input('id_divisi');
        $data = [
            'nama_divisi' => $this->inputString('nama_divisi'),
            'fokus_kegiatan' => $this->inputString('fokus_kegiatan'),
        ];
        $v = (new Validator())->required($data, ['nama_divisi']);
        if ($id <= 0 || !$v->valid()) {
            $_SESSION['flash'] = $id <= 0 ? 'Divisi tidak valid.' : implode(' ', $v->errors());
            $this->redirect('pengurus/index');
        }
        try {
            (new Divisi())->update($id, $data);
            $_SESSION['flash'] = 'Data divisi berhasil diperbarui.';
        } catch (Throwable $e) {
            $_SESSION['flash'] = 'Gagal memperbarui divisi. Nama divisi mungkin sudah digunakan.';
        }
        $this->redirect('pengurus/index');
    }

    public function delete(): void {
        $this->requireRole(['kepala_departemen']);
        try {
            (new Divisi())->delete((int)$this->input('id'));
            $_SESSION['flash'] = 'Divisi berhasil dihapus.';
        } catch (Throwable $e) {
            $_SESSION['flash'] = 'Divisi tidak dapat dihapus karena masih digunakan oleh program kerja.';
        }
        $this->redirect('pengurus/index');
    }
}
