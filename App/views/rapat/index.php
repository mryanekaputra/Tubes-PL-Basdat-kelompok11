<h1>Rapat Koordinasi</h1>
<?php if (!$canManage): ?>
  <p class="muted">Mode baca saja: Anda dapat melihat, mencari, dan mengurutkan jadwal rapat serta hasil keputusannya.</p>
<?php endif; ?>

<?php if ($canManage): ?>
<section class="card" id="form-rapat">
  <h2><?= $editRapat ? 'Edit Catatan Rapat' : 'Catat Rapat' ?></h2>
  <?php
    $nowFormatted = date('Y-m-d\TH:i');
    $tanggalValue = '';
    $enforceMinNow = true;
    if (!empty($editRapat['tanggal_rapat'])) {
        $ts = strtotime($editRapat['tanggal_rapat']);
        $tanggalValue = date('Y-m-d\TH:i', $ts);
        if ($ts < strtotime(date('Y-m-d H:i:00'))) {
            $enforceMinNow = false;
        }
    }
  ?>
  <p class="muted small-text">Penjadwalan rapat hanya dapat dibuat untuk waktu sekarang atau selanjutnya (tidak bisa memilih waktu yang sudah lewat).</p>
  <form method="post" action="<?= BASE_URL ?>/index.php?url=<?= $editRapat ? 'rapat/update' : 'rapat/store' ?>" class="form-grid">
    <?php if ($editRapat): ?>
      <input type="hidden" name="id_rapat" value="<?= (int)$editRapat['id_rapat'] ?>">
    <?php endif; ?>
    <label>Tanggal dan Waktu
      <input type="datetime-local" name="tanggal_rapat" required
        <?= $enforceMinNow ? 'min="' . $this->e($nowFormatted) . '"' : '' ?>
        value="<?= $this->e($tanggalValue) ?>">
    </label>
    <label>Program Kerja (opsional)
      <select name="id_proker">
        <option value="">Rapat Umum</option>
        <?php foreach ($proker as $p): ?>
          <option value="<?= (int)$p['id_proker'] ?>" <?= ((string)($editRapat['id_proker'] ?? '') === (string)$p['id_proker']) ? 'selected' : '' ?>>
            <?= $this->e($p['nama_proker']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </label>
    <label>Media Rapat
      <input name="media_rapat" placeholder="Offline / Google Meet" value="<?= $this->e($editRapat['media_rapat'] ?? '') ?>">
    </label>
    <label class="full">Agenda
      <textarea name="agenda" required><?= $this->e($editRapat['agenda'] ?? '') ?></textarea>
    </label>
    <label class="full">Hasil Keputusan
      <textarea name="hasil_keputusan"><?= $this->e($editRapat['hasil_keputusan'] ?? '') ?></textarea>
    </label>
    <div class="full form-actions">
      <button class="btn"><?= $editRapat ? 'Simpan Perubahan' : 'Simpan Rapat' ?></button>
      <?php if ($editRapat): ?>
        <a class="btn secondary" href="<?= BASE_URL ?>/index.php?url=rapat/index">Batal</a>
      <?php endif; ?>
    </div>
  </form>
</section>
<?php endif; ?>

<h2 id="daftar-rapat">Riwayat &amp; Jadwal Rapat</h2>
<form class="filter" method="get" action="<?= BASE_URL ?>/index.php#daftar-rapat">
  <input type="hidden" name="url" value="rapat/index">
  <input name="q" placeholder="Cari agenda, keputusan, media, proker..." value="<?= $this->e($filterQ) ?>">
  <select name="id_proker">
    <option value="">Semua Program Kerja</option>
    <option value="umum" <?= $filterProker === 'umum' ? 'selected' : '' ?>>Rapat Umum</option>
    <?php foreach ($proker as $p): ?>
      <option value="<?= (int)$p['id_proker'] ?>" <?= $filterProker === (string)$p['id_proker'] ? 'selected' : '' ?>>
        <?= $this->e($p['nama_proker']) ?>
      </option>
    <?php endforeach; ?>
  </select>
  <select name="keputusan">
    <option value="">Semua Status Keputusan</option>
    <option value="ada" <?= $filterKeputusan === 'ada' ? 'selected' : '' ?>>Sudah Ada Keputusan</option>
    <option value="kosong" <?= $filterKeputusan === 'kosong' ? 'selected' : '' ?>>Belum Ada Keputusan</option>
  </select>
  <select name="sort">
    <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Urutkan: Tanggal Terbaru</option>
    <option value="oldest" <?= $sort === 'oldest' ? 'selected' : '' ?>>Urutkan: Tanggal Terlama</option>
    <option value="az" <?= $sort === 'az' ? 'selected' : '' ?>>Urutkan: Agenda A - Z</option>
    <option value="za" <?= $sort === 'za' ? 'selected' : '' ?>>Urutkan: Agenda Z - A</option>
  </select>
  <button class="btn secondary" type="submit">Cari / Filter</button>
  <a class="btn secondary" href="<?= BASE_URL ?>/index.php?url=rapat/index#daftar-rapat">Reset</a>
</form>

<div id="rapat-list-container">
  <?php require __DIR__ . '/_list.php'; ?>
</div>
