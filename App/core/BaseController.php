<?php
class BaseController {
    protected function render(string $view, array $data = []): void {
        extract($data);
        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/' . $view . '.php';
        require __DIR__ . '/../views/layout/footer.php';
    }

    protected function normalizeSort(string $sort, array $allowed, string $default): string {
        return in_array($sort, $allowed, true) ? $sort : $default;
    }

    protected function redirect(string $path, array $query = [], string $fragment = ''): never {
        $url = BASE_URL . '/index.php?url=' . urlencode($path);
        if ($query) {
            $url .= '&' . http_build_query($query);
        }
        if ($fragment !== '') {
            $url .= '#' . ltrim($fragment, '#');
        }
        header('Location: ' . $url);
        exit;
    }

    public function currentUser(): ?array {
        return $_SESSION['user'] ?? null;
    }

    public function userRole(): string {
        return $_SESSION['user']['role'] ?? '';
    }

    public function hasRole(array $roles): bool {
        return in_array($this->userRole(), $roles, true);
    }

    public function roleLabel(?string $role = null): string {
        return User::roleLabel($role ?? $this->userRole());
    }

    public function homeRoute(): string {
        return 'dashboard/index';
    }

    protected function requireLogin(): void {
        if (empty($_SESSION['user']['id_user'])) {
            $this->redirect('auth/login');
        }

        User::ensureRoleSchema();
        $stmt = Database::getConnection()->prepare("
            SELECT u.id_user, u.id_pengurus, u.username, u.role,
                   p.nama_pengurus, p.id_divisi, p.jabatan, p.status_aktif, d.nama_divisi
            FROM users u
            JOIN pengurus p ON p.id_pengurus = u.id_pengurus
            LEFT JOIN divisi d ON d.id_divisi = p.id_divisi
            WHERE u.id_user = ?
            LIMIT 1
        ");
        $stmt->execute([(int)$_SESSION['user']['id_user']]);
        $user = $stmt->fetch();

        if (!$user || $user['status_aktif'] !== 'Aktif') {
            $_SESSION = [];
            $_SESSION['flash'] = 'Sesi berakhir atau akun tidak aktif.';
            $this->redirect('auth/login');
        }

        $_SESSION['user'] = [
            'id_user' => (int)$user['id_user'],
            'id_pengurus' => (int)$user['id_pengurus'],
            'id_divisi' => $user['id_divisi'] !== null ? (int)$user['id_divisi'] : null,
            'nama_divisi' => $user['nama_divisi'] ?? null,
            'nama' => $user['nama_pengurus'],
            'jabatan' => $user['jabatan'],
            'username' => $user['username'],
            'role' => $user['role'],
        ];
    }

    protected function requireRole(array $roles): void {
        $this->requireLogin();
        if (!$this->hasRole($roles)) {
            http_response_code(403);
            $this->render('errors/forbidden', [
                'title' => 'Akses Ditolak',
                'homeRoute' => $this->homeRoute(),
            ]);
            exit;
        }
    }

    protected function input(string $key, mixed $default = ''): mixed {
        return $_POST[$key] ?? $default;
    }

    protected function inputString(string $key, string $default = ''): string {
        $value = $this->input($key, $default);
        return is_scalar($value) ? trim((string)$value) : $default;
    }

    public function e(mixed $value): string {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }
}
