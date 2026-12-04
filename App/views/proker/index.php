<h1>Program Kerja</h1>
<?php if (!$canManage): ?>
  <p class="muted">Mode baca saja: Anda dapat melihat, mencari, dan mengurutkan daftar program kerja, konsep kegiatan, serta penanggung jawabnya.</p>
<?php endif; ?>

<?php if ($canManage): ?>
<section class="card" id="form-proker">
  <h2><?= $isEditing ? 'Edit Program Kerja' : 'Tambah Program Kerja' ?></h2>
  <form method="post" action="<?= BASE_URL ?>/index.php?url=<?= $isEditing ? 'proker/update' : 'proker/store' ?>" class="form-grid">
    <?php if ($isEditing): ?>
      <input type="hidden" name="id_proker" value="<?= (int)$editProker['id_proker'] ?>">
    <?php endif; ?>
    <label>Nama Program Kerja
      <input name="nama_proker" required value="<?= $this->e($editProker['nama_proker'] ?? '') ?>">
    </label>
    <label>Divisi Pengampu
      <select name="id_divisi" required>
        <?php foreach ($divisi as $d): ?>
          <option value="<?= (int)$d['id_divisi'] ?>" <?= ((string)($editProker['id_divisi'] ?? '') === (string)$d['id_divisi']) ? 'selected' : '' ?>>
            <?= $this->e($d['nama_divisi']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </label>
    <label>Periode
      <input name="periode" pattern="[^-].*" title="Periode tidak boleh diawali tanda minus (-)" placeholder="2026/2027" required value="<?= $this->e($editProker['periode'] ?? '') ?>">
    </label>
    <label>Tanggal Pelaksanaan
      <input type="date" name="tanggal_pelaksanaan" value="<?= $this->e($editProker['tanggal_pelaksanaan'] ?? '') ?>">
    </label>
    <label>Status
      <select name="status_persiapan">
        <?php foreach (['Perencanaan', 'Persiapan', 'Pelaksanaan', 'Selesai'] as $s): ?>
          <option value="<?= $s ?>" <?= (($editProker['status_persiapan'] ?? 'Perencanaan') === $s) ? 'selected' : '' ?>><?= $s ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <label>Total RAB (Rp)
      <input type="number" name="total_rab" min="0" step="0.01" value="<?= $this->e($editProker['total_rab'] ?? '0') ?>">
    </label>
    <label class="full">Konsep Kegiatan
      <textarea name="konsep_kegiatan"><?= $this->e($editProker['konsep_kegiatan'] ?? '') ?></textarea>
    </label>

    <div class="full pj-section">
      <div class="pj-header">
        <strong>Penanggung Jawab (opsional)</strong>
        <button type="submit" name="pj_action" value="add" formnovalidate class="btn small secondary">+ Tambah Penanggung Jawab</button>
      </div>
      <div id="pj-list" class="pj-list">
        <?php foreach ($pjSlots as $idx => $selectedId): ?>
          <div class="pj-row">
            <select name="pengurus[]">
              <option value="">Pilih penanggung jawab</option>
              <?php foreach ($pengurus as $p): ?>
                <option value="<?= (int)$p['id_pengurus'] ?>" <?= ((string)$selectedId === (string)$p['id_pengurus']) ? 'selected' : '' ?>>
                  <?= $this->e($p['nama_pengurus']) ?>
                </option>
              <?php endforeach; ?>
            </select>
            <button type="submit" name="pj_action" value="remove_<?= (int)$idx ?>" formnovalidate class="btn small danger">Hapus</button>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="full form-actions">
      <button class="btn"><?= $isEditing ? 'Simpan Perubahan' : 'Simpan Program Kerja' ?></button>
      <?php if ($isEditing): ?>
        <a class="btn secondary" href="<?= BASE_URL ?>/index.php?url=proker/index">Batal</a>
      <?php endif; ?>
    </div>
  </form>
</section>
<?php endif; ?>

<h2 id="daftar-proker">Daftar Program Kerja</h2>
<form class="filter" method="get" action="<?= BASE_URL ?>/index.php#daftar-proker">
  <input type="hidden" name="url" value="proker/index">
  <input name="q" placeholder="Cari nama proker, konsep, divisi..." value="<?= $this->e($filterQ) ?>">
  <select name="divisi">
    <option value="">Semua Divisi</option>
    <?php foreach ($divisi as $d): ?>
      <option value="<?= (int)$d['id_divisi'] ?>" <?= $filterDivisi === (string)$d['id_divisi'] ? 'selected' : '' ?>>
        <?= $this->e($d['nama_divisi']) ?>
      </option>
    <?php endforeach; ?>
  </select>
  <select name="periode">
    <option value="">Semua Periode</option>
    <?php foreach ($periods as $p): ?>
      <option value="<?= $this->e($p) ?>" <?= $filterPeriode === $p ? 'selected' : '' ?>>
        <?= $this->e($p) ?>
      </option>
    <?php endforeach; ?>
  </select>
  <select name="status">
    <option value="">Semua Status</option>
    <?php foreach (['Perencanaan', 'Persiapan', 'Pelaksanaan', 'Selesai'] as $s): ?>
      <option value="<?= $s ?>" <?= $filterStatus === $s ? 'selected' : '' ?>><?= $s ?></option>
    <?php endforeach; ?>
  </select>
  <select name="sort">
    <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Urutkan: Terbaru</option>
    <option value="az" <?= $sort === 'az' ? 'selected' : '' ?>>Urutkan: A - Z</option>
    <option value="za" <?= $sort === 'za' ? 'selected' : '' ?>>Urutkan: Z - A</option>
  </select>
  <button class="btn secondary" type="submit">Cari / Filter</button>
  <a class="btn secondary" href="<?= BASE_URL ?>/index.php?url=proker/index#daftar-proker">Reset</a>
</form>

<div id="proker-list-container">
  <?php require __DIR__ . '/_list.php'; ?>
</div>
