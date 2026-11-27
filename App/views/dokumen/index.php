<h1>Arsip Dokumen Kegiatan</h1>
<?php if (!$canManage): ?>
  <p class="muted">Mode baca saja: Anda dapat mencari dan membuka tautan arsip dokumen kegiatan.</p>
<?php endif; ?>

<?php if ($canManage): ?>
<section class="card" id="form-dokumen">
  <h2><?= $editDokumen ? 'Edit Metadata Dokumen' : 'Tambah Metadata Dokumen' ?></h2>
  <p class="muted">File tetap disimpan di Google Drive. Aplikasi ini menyimpan metadata dan tautannya.</p>
  <form method="post" action="<?= BASE_URL ?>/index.php?url=<?= $editDokumen ? 'dokumen/update' : 'dokumen/store' ?>" class="form-grid">
    <?php if ($editDokumen): ?>
      <input type="hidden" name="id_dokumen" value="<?= (int)$editDokumen['id_dokumen'] ?>">
    <?php endif; ?>
    <label>Program Kerja
      <select name="id_proker" required>
        <?php foreach ($proker as $p): ?>
          <option value="<?= (int)$p['id_proker'] ?>" <?= ((string)($editDokumen['id_proker'] ?? '') === (string)$p['id_proker']) ? 'selected' : '' ?>>
            <?= $this->e($p['nama_proker']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </label>
    <label>Jenis Dokumen
      <input name="jenis_dokumen" placeholder="Proposal / LPJ / Presensi" required value="<?= $this->e($editDokumen['jenis_dokumen'] ?? '') ?>">
    </label>
    <label>Nama Dokumen
      <input name="nama_dokumen" required value="<?= $this->e($editDokumen['nama_dokumen'] ?? '') ?>">
    </label>
    <label>Tanggal Dokumen
      <input type="date" name="tanggal_dokumen" value="<?= $this->e($editDokumen['tanggal_dokumen'] ?? '') ?>">
    </label>
    <label>Status
      <select name="status_dokumen">
        <?php foreach (['Draft', 'Final'] as $st): ?>
          <option value="<?= $st ?>" <?= (($editDokumen['status_dokumen'] ?? 'Draft') === $st) ? 'selected' : '' ?>><?= $st ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <label>Tautan Google Drive
      <input type="url" name="tautan_drive" placeholder="https://drive.google.com/..." required value="<?= $this->e($editDokumen['tautan_drive'] ?? '') ?>">
    </label>
    <div class="full form-actions">
      <button class="btn"><?= $editDokumen ? 'Simpan Perubahan' : 'Simpan Dokumen' ?></button>
      <?php if ($editDokumen): ?>
        <a class="btn secondary" href="<?= BASE_URL ?>/index.php?url=dokumen/index">Batal</a>
      <?php endif; ?>
    </div>
  </form>
</section>
<?php endif; ?>

<form class="filter" method="get" action="<?= BASE_URL ?>/index.php">
  <input type="hidden" name="url" value="dokumen/index">
  <input name="q" placeholder="Cari nama dokumen, proker, divisi..." value="<?= $this->e($_GET['q'] ?? '') ?>">
  <input name="jenis" placeholder="Jenis dokumen" value="<?= $this->e($_GET['jenis'] ?? '') ?>">
  <button class="btn secondary" type="submit">Cari / Filter</button>
</form>

<div class="table-wrap">
  <table>
    <thead>
      <tr>
        <th>Nama Dokumen</th>
        <th>Program Kerja</th>
        <th>Divisi</th>
        <th>Jenis</th>
        <th>Tanggal</th>
        <th>Status</th>
        <th>Drive</th>
        <?php if ($canManage): ?><th>Aksi</th><?php endif; ?>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td><?= $this->e($r['nama_dokumen']) ?></td>
          <td><?= $this->e($r['nama_proker']) ?></td>
          <td><?= $this->e($r['nama_divisi']) ?></td>
          <td><?= $this->e($r['jenis_dokumen']) ?></td>
          <td><?= $this->e($r['tanggal_dokumen'] ?? '-') ?></td>
          <td><span class="pill"><?= $this->e($r['status_dokumen']) ?></span></td>
          <td><a target="_blank" rel="noopener noreferrer" href="<?= $this->e($r['tautan_drive']) ?>">Buka Drive</a></td>
          <?php if ($canManage): ?>
            <td class="actions-cell">
              <a class="btn small" href="<?= BASE_URL ?>/index.php?url=dokumen/index&amp;edit=<?= (int)$r['id_dokumen'] ?>#form-dokumen">Edit</a>
              <form method="post" action="<?= BASE_URL ?>/index.php?url=dokumen/delete" class="inline-form" onsubmit="return confirm('Hapus metadata dokumen?')">
                <input type="hidden" name="id" value="<?= (int)$r['id_dokumen'] ?>">
                <button class="btn small danger" type="submit">Hapus</button>
              </form>
            </td>
          <?php endif; ?>
        </tr>
      <?php endforeach; ?>
      <?php if (!$rows): ?>
        <tr><td colspan="<?= $canManage ? 8 : 7 ?>">Belum ada arsip dokumen.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
