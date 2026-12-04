<h1>Arsip Dokumen Kegiatan</h1>
<?php if (!$canManage): ?>
  <p class="muted">Mode baca saja: Anda dapat mencari, memfilter status (Draft/Final), dan membuka tautan arsip dokumen kegiatan termasuk dokumen yang masih Draft.</p>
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

<h2 id="daftar-dokumen">Daftar Arsip Dokumen</h2>
<form class="filter" method="get" action="<?= BASE_URL ?>/index.php#daftar-dokumen">
  <input type="hidden" name="url" value="dokumen/index">
  <input name="q" placeholder="Cari nama dokumen, proker, divisi..." value="<?= $this->e($filterQ) ?>">
  <input name="jenis" placeholder="Jenis dokumen" value="<?= $this->e($filterJenis) ?>">
  <select name="status">
    <option value="">Semua Status</option>
    <option value="Draft" <?= $filterStatus === 'Draft' ? 'selected' : '' ?>>Draft</option>
    <option value="Final" <?= $filterStatus === 'Final' ? 'selected' : '' ?>>Final</option>
  </select>
  <select name="periode">
    <option value="">Semua Periode</option>
    <?php foreach ($periods as $p): ?>
      <option value="<?= $this->e($p) ?>" <?= $filterPeriode === $p ? 'selected' : '' ?>>
        <?= $this->e($p) ?>
      </option>
    <?php endforeach; ?>
  </select>
  <select name="sort">
    <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Urutkan: Terbaru</option>
    <option value="az" <?= $sort === 'az' ? 'selected' : '' ?>>Urutkan: A - Z</option>
    <option value="za" <?= $sort === 'za' ? 'selected' : '' ?>>Urutkan: Z - A</option>
  </select>
  <button class="btn secondary" type="submit">Cari / Filter</button>
  <a class="btn secondary" href="<?= BASE_URL ?>/index.php?url=dokumen/index#daftar-dokumen">Reset</a>
</form>

<div id="dokumen-list-container">
  <?php require __DIR__ . '/_list.php'; ?>
</div>
