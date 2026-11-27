<h1>Program Kerja</h1>
<?php if (!$canManage): ?>
  <p class="muted">Mode baca saja: Anda dapat melihat daftar program kerja, konsep kegiatan, dan penanggung jawabnya.</p>
<?php endif; ?>

<?php if ($canManage): ?>
<section class="card" id="form-proker">
  <h2><?= $editProker ? 'Edit Program Kerja' : 'Tambah Program Kerja' ?></h2>
  <form method="post" action="<?= BASE_URL ?>/index.php?url=<?= $editProker ? 'proker/update' : 'proker/store' ?>" class="form-grid">
    <?php if ($editProker): ?>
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
      <input name="periode" placeholder="2026/2027" required value="<?= $this->e($editProker['periode'] ?? '') ?>">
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
        <button type="button" class="btn small secondary" id="btn-tambah-pj">+ Tambah Penanggung Jawab</button>
      </div>
      <div id="pj-list" class="pj-list">
        <?php
          $slotCount = max(1, count($editAssignments));
          for ($i = 0; $i < $slotCount; $i++):
            $assigned = $editAssignments[$i] ?? null;
        ?>
          <div class="pj-row">
            <select name="pengurus[]">
              <option value="">Pilih penanggung jawab</option>
              <?php foreach ($pengurus as $p): ?>
                <option value="<?= (int)$p['id_pengurus'] ?>" <?= ((string)($assigned['id_pengurus'] ?? '') === (string)$p['id_pengurus']) ? 'selected' : '' ?>>
                  <?= $this->e($p['nama_pengurus']) ?>
                </option>
              <?php endforeach; ?>
            </select>
            <button type="button" class="btn small danger btn-hapus-pj">Hapus</button>
          </div>
        <?php endfor; ?>
      </div>
    </div>

    <div class="full form-actions">
      <button class="btn"><?= $editProker ? 'Simpan Perubahan' : 'Simpan Program Kerja' ?></button>
      <?php if ($editProker): ?>
        <a class="btn secondary" href="<?= BASE_URL ?>/index.php?url=proker/index">Batal</a>
      <?php endif; ?>
    </div>
  </form>
</section>

<template id="pj-row-template">
  <div class="pj-row">
    <select name="pengurus[]">
      <option value="">Pilih penanggung jawab</option>
      <?php foreach ($pengurus as $p): ?>
        <option value="<?= (int)$p['id_pengurus'] ?>"><?= $this->e($p['nama_pengurus']) ?></option>
      <?php endforeach; ?>
    </select>
    <button type="button" class="btn small danger btn-hapus-pj">Hapus</button>
  </div>
</template>

<script>
(function () {
  var list = document.getElementById('pj-list');
  var addBtn = document.getElementById('btn-tambah-pj');
  var tpl = document.getElementById('pj-row-template');
  if (!list || !addBtn || !tpl) return;

  addBtn.addEventListener('click', function () {
    list.appendChild(tpl.content.cloneNode(true));
  });

  list.addEventListener('click', function (e) {
    if (!e.target.classList.contains('btn-hapus-pj')) return;
    var rows = list.querySelectorAll('.pj-row');
    var row = e.target.closest('.pj-row');
    if (rows.length > 1) {
      row.remove();
    } else {
      row.querySelector('select').value = '';
    }
  });
})();
</script>
<?php endif; ?>

<h2>Daftar Program Kerja</h2>
<div class="table-wrap">
  <table>
    <thead>
      <tr>
        <th>Program Kerja</th>
        <th>Divisi</th>
        <th>Periode</th>
        <th>Tanggal</th>
        <th>Status</th>
        <th>RAB</th>
        <th>Penanggung Jawab</th>
        <?php if ($canManage): ?><th>Aksi</th><?php endif; ?>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($rows as $r):
        $assignments = $assignmentsByProker[(int)$r['id_proker']] ?? [];
      ?>
        <tr>
          <td>
            <strong><?= $this->e($r['nama_proker']) ?></strong>
            <?php if (!empty($r['konsep_kegiatan'])): ?>
              <div class="muted small-text"><?= nl2br($this->e($r['konsep_kegiatan'])) ?></div>
            <?php endif; ?>
          </td>
          <td><?= $this->e($r['nama_divisi']) ?></td>
          <td><?= $this->e($r['periode']) ?></td>
          <td><?= $this->e($r['tanggal_pelaksanaan'] ?? '-') ?></td>
          <td><span class="pill"><?= $this->e($r['status_persiapan']) ?></span></td>
          <td>Rp <?= number_format((float)$r['total_rab'], 0, ',', '.') ?></td>
          <td>
            <?php if ($assignments): ?>
              <ul class="compact-list">
                <?php foreach ($assignments as $a): ?>
                  <li><?= $this->e($a['nama_pengurus']) ?></li>
                <?php endforeach; ?>
              </ul>
            <?php else: ?>
              <span class="muted">-</span>
            <?php endif; ?>
          </td>
          <?php if ($canManage): ?>
            <td class="actions-cell">
              <a class="btn small" href="<?= BASE_URL ?>/index.php?url=proker/index&amp;edit=<?= (int)$r['id_proker'] ?>#form-proker">Edit</a>
              <form method="post" action="<?= BASE_URL ?>/index.php?url=proker/delete" class="inline-form" onsubmit="return confirm('Hapus program kerja?')">
                <input type="hidden" name="id" value="<?= (int)$r['id_proker'] ?>">
                <button class="btn small danger" type="submit">Hapus</button>
              </form>
            </td>
          <?php endif; ?>
        </tr>
      <?php endforeach; ?>
      <?php if (!$rows): ?>
        <tr><td colspan="<?= $canManage ? 8 : 7 ?>">Belum ada data program kerja.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
