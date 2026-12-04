<?php
class PengurusController extends BaseController {
    public function index(): void {
        $this->requireRole(['kepala_departemen']);

        $db = Database::getConnection();
        $sql = "
            SELECT * FROM (
                SELECT d.id_divisi, d.nama_divisi, d.fokus_kegiatan,
                       p.id_pengurus, p.nama_pengurus, p.nim, p.jabatan, p.status_aktif,
                       u.id_user, u.username, u.role
                FROM pengurus p
                LEFT JOIN divisi d ON d.id_divisi = p.id_divisi
                LEFT JOIN users u ON u.id_pengurus = p.id_pengurus
                UNION ALL
                SELECT d.id_divisi, d.nama_divisi, d.fokus_kegiatan,
                       NULL AS id_pengurus, NULL AS nama_pengurus, NULL AS nim, NULL AS jabatan, NULL AS status_aktif,
                       NULL AS id_user, NULL AS username, NULL AS role
                FROM divisi d
                WHERE NOT EXISTS (SELECT 1 FROM pengurus p2 WHERE p2.id_divisi = d.id_divisi)
            ) AS gabungan
            WHERE 1=1
        ";
        $params = [];
        $q = trim((string)($_GET['q'] ?? ''));
        $filterDivisi = trim((string)($_GET['divisi'] ?? ''));
        $sort = $this->normalizeSort((string)($_GET['sort'] ?? 'default'), ['default', 'az', 'za'], 'default');

        if ($q !== '') {
            $sql .= " AND (nama_pengurus LIKE ? OR nim LIKE ? OR jabatan LIKE ? OR nama_divisi LIKE ? OR username LIKE ?)";
            $like = "%$q%";
            $params = array_merge($params, [$like, $like, $like, $like, $like]);
        }
        if ($filterDivisi !== '') {
            if ($filterDivisi === 'none') {
                $sql .= " AND id_divisi IS NULL";
            } elseif (ctype_digit($filterDivisi)) {
                $sql .= " AND id_divisi = ?";
                $params[] = (int)$filterDivisi;
            }
        }

        $orderMap = [
            'az' => '(nama_pengurus IS NULL) ASC, nama_pengurus ASC, nama_divisi ASC',
            'za' => '(nama_pengurus IS NULL) ASC, nama_pengurus DESC, nama_divisi DESC',
            'default' => '(nama_divisi IS NULL) ASC, nama_divisi ASC, id_pengurus DESC',
        ];
        $sql .= " ORDER BY " . $orderMap[$sort];

        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll();

        $editPengurus = null;
        if (!empty($_GET['edit_pengurus'])) {
            $editId = (int)$_GET['edit_pengurus'];
            $pStmt = $db->prepare("
                SELECT p.*, u.id_user, u.username, u.role
                FROM pengurus p
                LEFT JOIN users u ON u.id_pengurus = p.id_pengurus
                WHERE p.id_pengurus = ?
                LIMIT 1
            ");
            $pStmt->execute([$editId]);
            $editPengurus = $pStmt->fetch() ?: null;
        }

        $editDivisi = null;
        if (!empty($_GET['edit_divisi'])) {
            $editDivisi = (new Divisi())->find((int)$_GET['edit_divisi']);
        }

        $this->render('pengurus/index', [
            'title' => 'Pengurus & Divisi',
            'rows' => $rows,
            'divisi' => (new Divisi())->all(),
            'roles' => User::ROLES,
            'editPengurus' => $editPengurus,
            'editDivisi' => $editDivisi,
            'filterQ' => $q,
            'filterDivisi' => $filterDivisi,
            'sort' => $sort,
        ]);
    }

    public function store(): void {
        $this->requireRole(['kepala_departemen']);
        $rawDivisi = $this->inputString('id_divisi');
        $data = [
            'nama_pengurus' => $this->inputString('nama_pengurus'),
            'nim' => $this->inputString('nim'),
            'jabatan' => $this->inputString('jabatan'),
            'id_divisi' => $rawDivisi !== '' ? (int)$rawDivisi : null,
            'status_aktif' => $this->inputString('status_aktif', 'Aktif'),
        ];
        $username = $this->inputString('username');
        $password = (string)$this->input('password', '');
        $role = $this->inputString('role', 'pengurus');

        $v = (new Validator())
            ->required($data, ['nama_pengurus', 'nim', 'jabatan'])
            ->notNegativeString($data, ['nim'])
            ->inList($data, 'status_aktif', ['Aktif', 'Tidak Aktif']);

        if (!$v->valid() || ($data['id_divisi'] !== null && $data['id_divisi'] <= 0)) {
            $_SESSION['flash'] = ($data['id_divisi'] !== null && $data['id_divisi'] <= 0)
                ? 'Divisi tidak valid.'
                : implode(' ', $v->errors());
            $this->redirect('pengurus/index');
        }

        if ($username !== '' || $password !== '') {
            if ($username === '' || strlen($password) < 8 || !in_array($role, User::validRoles(), true)) {
                $_SESSION['flash'] = 'Untuk membuat akun staff, lengkapi username, pilih role yang valid, dan password minimal 8 karakter.';
                $this->redirect('pengurus/index');
            }
        }

        $db = Database::getConnection();
        $db->beginTransaction();
        try {
            $idPengurus = (new Pengurus())->create($data);
            if ($username !== '') {
                (new User())->saveForPengurus($idPengurus, $username, $role, $password);
            }
            $db->commit();
            $_SESSION['flash'] = $username !== ''
                ? 'Pengurus dan akun login berhasil dibuat.'
                : 'Data pengurus berhasil ditambahkan.';
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            $_SESSION['flash'] = 'Gagal menyimpan data. Pastikan NIM dan username belum digunakan.';
        }
        $this->redirect('pengurus/index');
    }

    public function update(): void {
        $this->requireRole(['kepala_departemen']);
        $idPengurus = (int)$this->input('id_pengurus');
        $rawDivisi = $this->inputString('id_divisi');
        $data = [
            'nama_pengurus' => $this->inputString('nama_pengurus'),
            'nim' => $this->inputString('nim'),
            'jabatan' => $this->inputString('jabatan'),
            'id_divisi' => $rawDivisi !== '' ? (int)$rawDivisi : null,
            'status_aktif' => $this->inputString('status_aktif', 'Aktif'),
        ];
        $username = $this->inputString('username');
        $password = (string)$this->input('password', '');
        $role = $this->inputString('role', 'pengurus');

        $v = (new Validator())
            ->required($data, ['nama_pengurus', 'nim', 'jabatan'])
            ->notNegativeString($data, ['nim'])
            ->inList($data, 'status_aktif', ['Aktif', 'Tidak Aktif']);

        if ($idPengurus <= 0 || !$v->valid() || ($data['id_divisi'] !== null && $data['id_divisi'] <= 0)) {
            $_SESSION['flash'] = ($idPengurus <= 0 || ($data['id_divisi'] !== null && $data['id_divisi'] <= 0))
                ? 'Data pengurus atau divisi tidak valid.'
                : implode(' ', $v->errors());
            $this->redirect('pengurus/index');
        }

        $isSelf = ($idPengurus === (int)$_SESSION['user']['id_pengurus']);
        if ($isSelf && $data['status_aktif'] !== 'Aktif') {
            $_SESSION['flash'] = 'Tidak dapat menonaktifkan akun Anda sendiri.';
            $this->redirect('pengurus/index');
        }
        if ($isSelf && $username !== '' && $role !== 'kepala_departemen') {
            $_SESSION['flash'] = 'Tidak dapat menurunkan role Kepala Departemen pada akun Anda sendiri.';
            $this->redirect('pengurus/index');
        }

        $userModel = new User();
        $existingUser = $userModel->findByPengurus($idPengurus);
        if ($username !== '' || $password !== '' || $existingUser) {
            if ($username === '' || !in_array($role, User::validRoles(), true)) {
                $_SESSION['flash'] = 'Username dan role wajib diisi dengan benar.';
                $this->redirect('pengurus/index', ['edit_pengurus' => $idPengurus]);
            }
            if (!$existingUser && strlen($password) < 8) {
                $_SESSION['flash'] = 'Password minimal 8 karakter untuk membuat akun baru.';
                $this->redirect('pengurus/index', ['edit_pengurus' => $idPengurus]);
            }
            if ($existingUser && $password !== '' && strlen($password) < 8) {
                $_SESSION['flash'] = 'Password baru minimal 8 karakter.';
                $this->redirect('pengurus/index', ['edit_pengurus' => $idPengurus]);
            }
        }

        $db = Database::getConnection();
        $db->beginTransaction();
        try {
            (new Pengurus())->update($idPengurus, $data);
            if ($username !== '') {
                $userModel->saveForPengurus($idPengurus, $username, $role, $password !== '' ? $password : null);
            }
            $db->commit();
            $_SESSION['flash'] = 'Data pengurus dan akun berhasil diperbarui.';
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            $_SESSION['flash'] = 'Gagal memperbarui data. Pastikan NIM dan username tidak duplikat.';
        }
        $this->redirect('pengurus/index');
    }

    public function delete(): void {
        $this->requireRole(['kepala_departemen']);
        $idPengurus = (int)$this->input('id');
        if ($idPengurus === (int)$_SESSION['user']['id_pengurus']) {
            $_SESSION['flash'] = 'Anda tidak dapat menghapus akun Anda sendiri.';
            $this->redirect('pengurus/index');
        }
        try {
            (new Pengurus())->delete($idPengurus);
            $_SESSION['flash'] = 'Pengurus dan akun terkait berhasil dihapus.';
        } catch (Throwable $e) {
            $_SESSION['flash'] = 'Pengurus tidak dapat dihapus.';
        }
        $this->redirect('pengurus/index');
    }
}
