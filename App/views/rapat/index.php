<h1>Rapat Koordinasi</h1>
<section class="card" id="form-rapat">
  <h2><?= $editRapat ? 'Edit Catatan Rapat' : 'Catat Rapat' ?></h2>
  <?php
    $tanggalValue = '';
    if (!empty($editRapat['tanggal_rapat'])) {
        $tanggalValue = date('Y-m-d\TH:i', strtotime($editRapat['tanggal_rapat']));
    }
  ?>
  <form method="post" action="<?= BASE_URL ?>/index.php?url=<?= $editRapat ? 'rapat/update' : 'rapat/store' ?>" class="form-grid">
    <?php if ($editRapat): ?>
      <input type="hidden" name="id_rapat" value="<?= (int)$editRapat['id_rapat'] ?>">
    <?php endif; ?>
    <label>Tanggal dan Waktu
      <input type="datetime-local" name="tanggal_rapat" required value="<?= $this->e($tanggalValue) ?>">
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

<h2>Riwayat Rapat</h2>
<div class="table-wrap">
  <table>
    <thead>
      <tr>
        <th>Tanggal</th>
        <th>Program Kerja</th>
        <th>Agenda</th>
        <th>Media</th>
        <th>Hasil Keputusan</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td><?= $this->e($r['tanggal_rapat']) ?></td>
          <td><?= $this->e($r['nama_proker'] ?? 'Rapat Umum') ?></td>
          <td><?= nl2br($this->e($r['agenda'])) ?></td>
          <td><?= $this->e($r['media_rapat'] ?? '-') ?></td>
          <td><?= nl2br($this->e($r['hasil_keputusan'] ?? '-')) ?></td>
          <td class="actions-cell">
            <a class="btn small" href="<?= BASE_URL ?>/index.php?url=rapat/index&amp;edit=<?= (int)$r['id_rapat'] ?>#form-rapat">Edit</a>
            <form method="post" action="<?= BASE_URL ?>/index.php?url=rapat/delete" class="inline-form" onsubmit="return confirm('Hapus rapat?')">
              <input type="hidden" name="id" value="<?= (int)$r['id_rapat'] ?>">
              <button class="btn small danger" type="submit">Hapus</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$rows): ?>
        <tr><td colspan="6">Belum ada riwayat rapat.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
