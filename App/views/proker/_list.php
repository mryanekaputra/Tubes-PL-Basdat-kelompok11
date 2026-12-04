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
