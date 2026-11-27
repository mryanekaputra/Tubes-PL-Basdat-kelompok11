<?php
class User extends BaseModel {
    protected string $table = 'users';
    protected string $primaryKey = 'id_user';

    public const ROLES = [
        'kepala_departemen' => 'Kepala Departemen (Super Admin)',
        'kepala_divisi' => 'Kepala Divisi (Admin)',
        'pengurus' => 'Pengurus (Read-Only)',
    ];

    public static function validRoles(): array {
        return array_keys(self::ROLES);
    }

    public static function roleLabel(string $role): string {
        return self::ROLES[$role] ?? 'Pengurus';
    }

    /**
     * Memastikan kolom role tersedia pada tabel users untuk database lama yang belum dimigrasi.
     */
    public static function ensureRoleSchema(): void {
        $db = Database::getConnection();
        $hasColumn = (bool)$db->query("SHOW COLUMNS FROM `users` LIKE 'role'")->fetch();
        if (!$hasColumn) {
            $db->exec("ALTER TABLE `users` ADD COLUMN `role` ENUM('kepala_departemen','kepala_divisi','pengurus') NOT NULL DEFAULT 'pengurus' AFTER `password_hash`");
            $hasSuperAdmin = (int)$db->query("SELECT COUNT(*) FROM `users` WHERE `role` = 'kepala_departemen'")->fetchColumn() > 0;
            if (!$hasSuperAdmin) {
                $firstId = $db->query("SELECT `id_user` FROM `users` ORDER BY `id_user` ASC LIMIT 1")->fetchColumn();
                if ($firstId) {
                    $stmt = $db->prepare("UPDATE `users` SET `role` = 'kepala_departemen' WHERE `id_user` = ?");
                    $stmt->execute([(int)$firstId]);
                }
            }
        }
    }

    public function findByPengurus(int $idPengurus): ?array {
        return (new QueryBuilder($this->db, $this->table))
            ->where('id_pengurus', '=', $idPengurus)
            ->first();
    }

    public function saveForPengurus(int $idPengurus, string $username, string $role, ?string $password = null): void {
        $existing = $this->findByPengurus($idPengurus);
        if ($existing) {
            $data = [
                'username' => $username,
                'role' => $role,
            ];
            if ($password !== null && $password !== '') {
                $data['password_hash'] = password_hash($password, PASSWORD_DEFAULT);
            }
            $this->update((int)$existing['id_user'], $data);
            return;
        }

        if ($password === null || strlen($password) < 8) {
            throw new InvalidArgumentException('Password minimal 8 karakter untuk akun baru.');
        }

        $this->create([
            'id_pengurus' => $idPengurus,
            'username' => $username,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'role' => $role,
        ]);
    }
}
