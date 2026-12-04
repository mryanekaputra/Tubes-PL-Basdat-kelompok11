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
      <?php foreach ($rows as $r):
        $isDraft = ($r['status_dokumen'] ?? '') === 'Draft';
      ?>
        <tr>
          <td><?= $this->e($r['nama_dokumen']) ?></td>
          <td>
            <?= $this->e($r['nama_proker']) ?>
            <?php if (!empty($r['periode'])): ?>
              <div class="muted small-text"><?= $this->e($r['periode']) ?></div>
            <?php endif; ?>
          </td>
          <td><?= $this->e($r['nama_divisi']) ?></td>
          <td><?= $this->e($r['jenis_dokumen']) ?></td>
          <td><?= $this->e($r['tanggal_dokumen'] ?? '-') ?></td>
          <td>
            <span class="pill <?= $isDraft ? 'pill-draft' : 'pill-final' ?>">
              <?= $this->e($r['status_dokumen']) ?>
            </span>
          </td>
          <td>
            <a class="btn small secondary" target="_blank" rel="noopener noreferrer" href="<?= $this->e($r['tautan_drive']) ?>">Buka Drive</a>
          </td>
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
