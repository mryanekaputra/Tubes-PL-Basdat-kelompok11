<div class="table-wrap">
  <table>
    <thead>
      <tr>
        <th>Tanggal</th>
        <th>Program Kerja</th>
        <th>Agenda</th>
        <th>Media</th>
        <th>Hasil Keputusan</th>
        <?php if ($canManage): ?><th>Aksi</th><?php endif; ?>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td><?= $this->e($r['tanggal_rapat']) ?></td>
          <td><?= $this->e($r['nama_proker'] ?? 'Rapat Umum') ?></td>
          <td><?= nl2br($this->e($r['agenda'])) ?></td>
          <td><?= $this->e($r['media_rapat'] ?? '-') ?></td>
          <td>
            <?php if (trim((string)($r['hasil_keputusan'] ?? '')) !== ''): ?>
              <?= nl2br($this->e($r['hasil_keputusan'])) ?>
            <?php else: ?>
              <span class="pill pill-warn">Belum ada keputusan</span>
            <?php endif; ?>
          </td>
          <?php if ($canManage): ?>
            <td class="actions-cell">
              <a class="btn small" href="<?= BASE_URL ?>/index.php?url=rapat/index&amp;edit=<?= (int)$r['id_rapat'] ?>#form-rapat">Edit</a>
              <form method="post" action="<?= BASE_URL ?>/index.php?url=rapat/delete" class="inline-form" onsubmit="return confirm('Hapus rapat?')">
                <input type="hidden" name="id" value="<?= (int)$r['id_rapat'] ?>">
                <button class="btn small danger" type="submit">Hapus</button>
              </form>
            </td>
          <?php endif; ?>
        </tr>
      <?php endforeach; ?>
      <?php if (!$rows): ?>
        <tr><td colspan="<?= $canManage ? 6 : 5 ?>">Belum ada riwayat rapat.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
