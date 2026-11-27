<h1>Pengurus, Divisi &amp; Akun Staff</h1>
<p class="muted">Halaman ini khusus untuk Kepala Departemen (Super Admin) untuk mengelola divisi, data pengurus, serta membuat dan mengatur akun login staff.</p>

<div class="split-cards">
  <section class="card" id="form-divisi">
    <h2><?= $editDivisi ? 'Edit Divisi' : 'Tambah Divisi' ?></h2>
    <form method="post" action="<?= BASE_URL ?>/index.php?url=<?= $editDivisi ? 'divisi/update' : 'divisi/store' ?>" class="form-grid">
      <?php if ($editDivisi): ?>
        <input type="hidden" name="id_divisi" value="<?= (int)$editDivisi['id_divisi'] ?>">
      <?php endif; ?>
      <label class="full">Nama Divisi
        <input name="nama_divisi" required value="<?= $this->e($editDivisi['nama_divisi'] ?? '') ?>">
      </label>
      <label class="full">Fokus Kegiatan
        <input name="fokus_kegiatan" value="<?= $this->e($editDivisi['fokus_kegiatan'] ?? '') ?>">
      </label>
      <div class="full form-actions">
        <button class="btn"><?= $editDivisi ? 'Simpan Perubahan Divisi' : 'Simpan Divisi' ?></button>
        <?php if ($editDivisi): ?>
          <a class="btn secondary" href="<?= BASE_URL ?>/index.php?url=pengurus/index">Batal</a>
        <?php endif; ?>
      </div>
    </form>
  </section>

  <section class="card" id="form-pengurus">
    <h2><?= $editPengurus ? 'Edit Pengurus &amp; Kelola Akun' : 'Tambah Pengurus &amp; Buat Akun Staff' ?></h2>
    <form method="post" action="<?= BASE_URL ?>/index.php?url=<?= $editPengurus ? 'pengurus/update' : 'pengurus/store' ?>" class="form-grid">
      <?php if ($editPengurus): ?>
        <input type="hidden" name="id_pengurus" value="<?= (int)$editPengurus['id_pengurus'] ?>">
      <?php endif; ?>
      <label>Nama Pengurus
        <input name="nama_pengurus" required value="<?= $this->e($editPengurus['nama_pengurus'] ?? '') ?>">
      </label>
      <label>NIM
        <input name="nim" required value="<?= $this->e($editPengurus['nim'] ?? '') ?>">
      </label>
      <label>Jabatan
        <input name="jabatan" placeholder="Kepala Divisi / Staff / Sekretaris" required value="<?= $this->e($editPengurus['jabatan'] ?? '') ?>">
      </label>
      <label>Divisi
        <select name="id_divisi">
          <option value="">Tanpa Divisi (Pimpinan Departemen)</option>
          <?php foreach ($divisi as $d): ?>
            <option value="<?= (int)$d['id_divisi'] ?>" <?= ((string)($editPengurus['id_divisi'] ?? '') === (string)$d['id_divisi']) ? 'selected' : '' ?>>
              <?= $this->e($d['nama_divisi']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </label>
      <label>Status Keaktifan
        <select name="status_aktif">
          <?php foreach (['Aktif', 'Tidak Aktif'] as $st): ?>
            <option value="<?= $st ?>" <?= (($editPengurus['status_aktif'] ?? 'Aktif') === $st) ? 'selected' : '' ?>><?= $st ?></option>
          <?php endforeach; ?>
        </select>
      </label>

      <div class="full subheading">
        <strong>Akun Login &amp; Role</strong>
        <span class="muted">
          <?= !empty($editPengurus['id_user']) ? 'Ubah username, role, atau kosongkan password jika tidak ingin mengganti.' : 'Isi username, role, dan password (min. 8 karakter) untuk membuat akun staff.' ?>
        </span>
      </div>

      <label>Username
        <input name="username" autocomplete="off" placeholder="Contoh: kadiv_kajian" value="<?= $this->e($editPengurus['username'] ?? '') ?>">
      </label>
      <label>Role Akun
        <select name="role">
          <?php $selectedRole = $editPengurus['role'] ?? 'pengurus'; ?>
          <?php foreach ($roles as $roleKey => $roleText): ?>
            <option value="<?= $this->e($roleKey) ?>" <?= $selectedRole === $roleKey ? 'selected' : '' ?>>
              <?= $this->e($roleText) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </label>
      <label class="full">Password <?= !empty($editPengurus['id_user']) ? '(Opsional saat edit)' : '(Min. 8 karakter jika buat akun)' ?>
        <input type="password" name="password" minlength="8" autocomplete="new-password" placeholder="<?= !empty($editPengurus['id_user']) ? 'Kosongkan jika tidak mengubah password' : 'Minimal 8 karakter' ?>">
      </label>

      <div class="full form-actions">
        <button class="btn"><?= $editPengurus ? 'Simpan Perubahan' : 'Simpan Pengurus &amp; Akun' ?></button>
        <?php if ($editPengurus): ?>
          <a class="btn secondary" href="<?= BASE_URL ?>/index.php?url=pengurus/index">Batal</a>
        <?php endif; ?>
      </div>
    </form>
  </section>
</div>

<h2>Tabel Terpadu Pengurus &amp; Divisi</h2>
<form class="filter" method="get" action="<?= BASE_URL ?>/index.php">
  <input type="hidden" name="url" value="pengurus/index">
  <input name="q" placeholder="Cari nama, NIM, jabatan, divisi, username..." value="<?= $this->e($_GET['q'] ?? '') ?>">
  <select name="divisi">
    <option value="">Semua Divisi</option>
    <option value="none" <?= (($_GET['divisi'] ?? '') === 'none') ? 'selected' : '' ?>>Tanpa Divisi</option>
    <?php foreach ($divisi as $d): ?>
      <option value="<?= (int)$d['id_divisi'] ?>" <?= ((string)($_GET['divisi'] ?? '') === (string)$d['id_divisi']) ? 'selected' : '' ?>>
        <?= $this->e($d['nama_divisi']) ?>
      </option>
    <?php endforeach; ?>
  </select>
  <button class="btn secondary" type="submit">Filter</button>
</form>

<div class="table-wrap">
  <table>
    <thead>
      <tr>
        <th>Divisi &amp; Fokus Kegiatan</th>
        <th>Nama Pengurus</th>
        <th>NIM</th>
        <th>Jabatan</th>
        <th>Akun &amp; Role</th>
        <th>Status</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td>
            <?php if (!empty($r['id_divisi'])): ?>
              <strong><?= $this->e($r['nama_divisi']) ?></strong>
              <?php if (!empty($r['fokus_kegiatan'])): ?>
                <div class="muted small-text"><?= $this->e($r['fokus_kegiatan']) ?></div>
              <?php endif; ?>
              <div class="inline-actions">
                <a class="link-btn" href="<?= BASE_URL ?>/index.php?url=pengurus/index&amp;edit_divisi=<?= (int)$r['id_divisi'] ?>#form-divisi">Edit Divisi</a>
                <form method="post" action="<?= BASE_URL ?>/index.php?url=divisi/delete" class="inline-form" onsubmit="return confirm('Hapus divisi <?= $this->e($r['nama_divisi']) ?>?')">
                  <input type="hidden" name="id" value="<?= (int)$r['id_divisi'] ?>">
                  <button class="link-btn danger-text" type="submit">Hapus Divisi</button>
                </form>
              </div>
            <?php else: ?>
              <span class="muted">Pimpinan / Tanpa Divisi</span>
            <?php endif; ?>
          </td>

          <?php if (!empty($r['id_pengurus'])): ?>
            <td><?= $this->e($r['nama_pengurus']) ?></td>
            <td><?= $this->e($r['nim']) ?></td>
            <td><?= $this->e($r['jabatan']) ?></td>
            <td>
              <?php if (!empty($r['id_user'])): ?>
                <div><code><?= $this->e($r['username']) ?></code></div>
                <span class="role-badge role-<?= $this->e($r['role']) ?>"><?= $this->e($this->roleLabel($r['role'])) ?></span>
              <?php else: ?>
                <span class="muted">Belum punya akun</span>
              <?php endif; ?>
            </td>
            <td>
              <span class="pill <?= $r['status_aktif'] === 'Tidak Aktif' ? 'pill-muted' : '' ?>">
                <?= $this->e($r['status_aktif']) ?>
              </span>
            </td>
            <td class="actions-cell">
              <a class="btn small" href="<?= BASE_URL ?>/index.php?url=pengurus/index&amp;edit_pengurus=<?= (int)$r['id_pengurus'] ?>#form-pengurus">
                <?= !empty($r['id_user']) ? 'Edit' : 'Edit / Buat Akun' ?>
              </a>
              <?php if ((int)$r['id_pengurus'] !== (int)($_SESSION['user']['id_pengurus'] ?? 0)): ?>
                <form method="post" action="<?= BASE_URL ?>/index.php?url=pengurus/delete" class="inline-form" onsubmit="return confirm('Hapus pengurus dan akunnya?')">
                  <input type="hidden" name="id" value="<?= (int)$r['id_pengurus'] ?>">
                  <button class="btn small danger" type="submit">Hapus</button>
                </form>
              <?php endif; ?>
            </td>
          <?php else: ?>
            <td colspan="6" class="muted">Belum ada pengurus pada divisi ini.</td>
          <?php endif; ?>
        </tr>
      <?php endforeach; ?>
      <?php if (!$rows): ?>
        <tr><td colspan="7">Belum ada data divisi maupun pengurus.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
