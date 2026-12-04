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
