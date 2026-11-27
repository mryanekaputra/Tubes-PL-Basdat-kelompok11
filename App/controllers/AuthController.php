<?php
class AuthController extends BaseController {
    public function login(): void {
        if (!empty($_SESSION['user'])) {
            $this->redirect($this->homeRoute());
        }
        $this->render('auth/login', ['title' => 'Login']);
    }

    public function authenticate(): void {
        User::ensureRoleSchema();
        $username = $this->inputString('username');
        $password = (string)$this->input('password');

        $stmt = Database::getConnection()->prepare("
            SELECT u.*, p.nama_pengurus, p.id_divisi, p.jabatan, p.status_aktif, d.nama_divisi
            FROM users u
            JOIN pengurus p ON p.id_pengurus = u.id_pengurus
            LEFT JOIN divisi d ON d.id_divisi = p.id_divisi
            WHERE u.username = ?
            LIMIT 1
        ");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            if ($user['status_aktif'] !== 'Aktif') {
                $this->render('auth/login', [
                    'title' => 'Login',
                    'error' => 'Akun Anda sedang nonaktif. Hubungi Kepala Departemen.',
                ]);
                return;
            }

            session_regenerate_id(true);
            $_SESSION['user'] = [
                'id_user' => (int)$user['id_user'],
                'id_pengurus' => (int)$user['id_pengurus'],
                'id_divisi' => $user['id_divisi'] !== null ? (int)$user['id_divisi'] : null,
                'nama_divisi' => $user['nama_divisi'] ?? null,
                'nama' => $user['nama_pengurus'],
                'jabatan' => $user['jabatan'],
                'username' => $user['username'],
                'role' => $user['role'] ?? 'pengurus',
            ];
            $this->redirect($this->homeRoute());
        }

        $this->render('auth/login', [
            'title' => 'Login',
            'error' => 'Username atau password salah.',
        ]);
    }

    public function logout(): void {
        $_SESSION = [];
        session_destroy();
        $this->redirect('auth/login');
    }
}
