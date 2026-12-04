<?php
  $periodeLabel = $selectedPeriode === 'all' ? 'Semua Periode' : 'Periode ' . $selectedPeriode;
  $periodeQuery = '&periode=' . urlencode($selectedPeriode);

  $buildDashUrl = function (array $overrides = []) use ($selectedPeriode, $sortDok, $prokerPage, $draftPage, $completenessPage, $rapatPage): string {
      $params = array_merge([
          'url' => 'dashboard/index',
          'periode' => $selectedPeriode,
          'sort_dok' => $sortDok,
          'p_proker' => $prokerPage['page'],
          'p_draft' => $draftPage['page'],
          'p_dok' => $completenessPage['page'],
          'p_rapat' => $rapatPage['page'],
      ], $overrides);
      return BASE_URL . '/index.php?' . http_build_query($params);
  };

  $renderPagination = function (array $pageInfo, string $paramName) use ($buildDashUrl): void {
      if ($pageInfo['total_pages'] <= 1) {
          return;
      }
      $current = (int)$pageInfo['page'];
      $totalPages = (int)$pageInfo['total_pages'];
      echo '<div class="pagination">';
      echo '<span class="muted small-text">Halaman ' . $current . ' dari ' . $totalPages . ' (' . (int)$pageInfo['total'] . ' data)</span>';
      echo '<div class="pagination-links">';
      if ($current > 1) {
          echo '<a class="btn small secondary" href="' . htmlspecialchars($buildDashUrl([$paramName => $current - 1]), ENT_QUOTES, 'UTF-8') . '">&laquo; Sebelumnya</a>';
      }
      for ($i = 1; $i <= $totalPages; $i++) {
          $cls = $i === $current ? 'btn small' : 'btn small secondary';
          echo '<a class="' . $cls . '" href="' . htmlspecialchars($buildDashUrl([$paramName => $i]), ENT_QUOTES, 'UTF-8') . '">' . $i . '</a>';
      }
      if ($current < $totalPages) {
          echo '<a class="btn small secondary" href="' . htmlspecialchars($buildDashUrl([$paramName => $current + 1]), ENT_QUOTES, 'UTF-8') . '">Berikutnya &raquo;</a>';
      }
      echo '</div></div>';
  };
?>

<div class="period-banner">
  <span>Fokus Tampilan Aktif: <strong><?= $this->e($periodeLabel) ?></strong></span>
  <span class="muted small-text">Data di bawah disaring sesuai periode terpilih agar tidak tercampur dengan tahun sebelumnya.</span>
</div>

<div class="stats">
  <div class="stat">
    <span>Total Program Kerja</span>
    <strong><?= (int)$summary['total_proker'] ?></strong>
    <span class="muted small-text"><?= (int)$summary['proker_belum'] ?> belum selesai &middot; <?= (int)$summary['proker_selesai'] ?> selesai</span>
  </div>
  <div class="stat">
    <span>Arsip Dokumen</span>
    <strong><?= (int)$summary['total_dokumen'] ?></strong>
    <span class="muted small-text"><?= (int)$summary['dokumen_draft'] ?> Draft &middot; <?= (int)$summary['dokumen_final'] ?> Final</span>
  </div>
  <div class="stat">
    <span>Rapat Koordinasi</span>
    <strong><?= (int)$summary['total_rapat'] ?></strong>
    <span class="muted small-text"><?= (int)$summary['rapat_mendatang'] ?> mendatang &middot; <?= (int)$summary['rapat_kosong'] ?> belum ada keputusan</span>
  </div>
  <div class="stat">
    <span>Divisi &amp; Pengurus</span>
    <strong><?= (int)$summary['total_pengurus_aktif'] ?></strong>
    <span class="muted small-text">Pengurus aktif di <?= (int)$summary['total_divisi'] ?> divisi</span>
  </div>
</div>

<h2>Ringkasan Semua Menu</h2>
<div class="menu-grid">
  <section class="card menu-card">
    <h3>Program Kerja</h3>
    <p class="muted small-text">Merangkum daftar program kerja departemen, divisi pengampu, jadwal pelaksanaan, RAB, dan penanggung jawab pada <?= $this->e($periodeLabel) ?>.</p>
    <div class="menu-meta">
      <span class="pill"><?= (int)$summary['total_proker'] ?> Proker</span>
      <span class="pill pill-warn"><?= (int)$summary['proker_belum'] ?> Berjalan / Belum Selesai</span>
    </div>
    <div class="menu-actions">
      <a class="btn small" href="<?= BASE_URL ?>/index.php?url=proker/index<?= $selectedPeriode !== 'all' ? $periodeQuery : '' ?>">Buka Program Kerja &rarr;</a>
    </div>
  </section>

  <section class="card menu-card">
    <h3>Arsip Dokumen</h3>
    <p class="muted small-text">Menyimpulkan status dokumen kegiatan (Proposal, LPJ, Presensi) yang masih Draft maupun Final beserta tautan Google Drive.</p>
    <div class="menu-meta">
      <span class="pill pill-draft"><?= (int)$summary['dokumen_draft'] ?> Draft</span>
      <span class="pill pill-final"><?= (int)$summary['dokumen_final'] ?> Final</span>
    </div>
    <div class="menu-actions">
      <a class="btn small" href="<?= BASE_URL ?>/index.php?url=dokumen/index<?= $selectedPeriode !== 'all' ? $periodeQuery : '' ?>">Buka Arsip Dokumen &rarr;</a>
      <a class="btn small secondary" href="<?= BASE_URL ?>/index.php?url=dokumen/index&amp;status=Draft<?= $selectedPeriode !== 'all' ? $periodeQuery : '' ?>">Lihat Dokumen Draft</a>
    </div>
  </section>

  <section class="card menu-card">
    <h3>Rapat Koordinasi</h3>
    <p class="muted small-text">Merangkum agenda rapat mendatang, media pelaksanaan, serta tindak lanjut hasil keputusan rapat pada <?= $this->e($periodeLabel) ?>.</p>
    <div class="menu-meta">
      <span class="pill"><?= (int)$summary['rapat_mendatang'] ?> Rapat Mendatang</span>
      <span class="pill pill-warn"><?= (int)$summary['rapat_kosong'] ?> Belum Ada Keputusan</span>
    </div>
    <div class="menu-actions">
      <a class="btn small" href="<?= BASE_URL ?>/index.php?url=rapat/index">Buka Rapat Koordinasi &rarr;</a>
    </div>
  </section>

  <section class="card menu-card">
    <h3>Pengurus &amp; Divisi</h3>
    <p class="muted small-text">Menyimpulkan struktur divisi, fokus kegiatan, serta jumlah pengurus aktif yang bertugas di Departemen Dalam Negeri.</p>
    <div class="menu-meta">
      <span class="pill"><?= (int)$summary['total_divisi'] ?> Divisi</span>
      <span class="pill pill-final"><?= (int)$summary['total_pengurus_aktif'] ?> Pengurus Aktif</span>
    </div>
    <div class="menu-actions">
      <?php if ($canManagePengurus): ?>
        <a class="btn small" href="<?= BASE_URL ?>/index.php?url=pengurus/index">Kelola Pengurus &amp; Divisi &rarr;</a>
      <?php else: ?>
        <span class="muted small-text">Dikelola oleh Kepala Departemen</span>
      <?php endif; ?>
    </div>
  </section>
</div>

<section class="dashboard-section">
  <div class="section-header">
    <div>
      <h2>Program Kerja (<?= $this->e($periodeLabel) ?>)</h2>
      <p class="muted small-text">Daftar program kerja pada periode aktif beserta divisi pengampu dan progres persiapannya.</p>
    </div>
    <a class="btn small secondary" href="<?= BASE_URL ?>/index.php?url=proker/index<?= $selectedPeriode !== 'all' ? $periodeQuery : '' ?>">Lihat Semua Proker &rarr;</a>
  </div>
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
        </tr>
      </thead>
      <tbody>
        <?php foreach ($prokerPage['rows'] as $r): ?>
          <tr>
            <td><strong><?= $this->e($r['nama_proker']) ?></strong></td>
            <td><?= $this->e($r['nama_divisi']) ?></td>
            <td><?= $this->e($r['periode']) ?></td>
            <td><?= $this->e($r['tanggal_pelaksanaan'] ?? '-') ?></td>
            <td><span class="pill"><?= $this->e($r['status_persiapan']) ?></span></td>
            <td>Rp <?= number_format((float)$r['total_rab'], 0, ',', '.') ?></td>
          </tr>
        <?php endforeach; ?>
        <?php if (!$prokerPage['rows']): ?>
          <tr><td colspan="6">Belum ada program kerja pada periode ini.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
  <?php $renderPagination($prokerPage, 'p_proker'); ?>
</section>

<section class="dashboard-section">
  <div class="section-header">
    <div>
      <h2>Dokumen Masih Draft (<?= $this->e($periodeLabel) ?>)</h2>
      <p class="muted small-text">Daftar dokumen kegiatan yang masih berstatus Draft. Seluruh pengurus dan admin dapat langsung membuka tautan dokumen draft untuk meninjau.</p>
    </div>
    <a class="btn small secondary" href="<?= BASE_URL ?>/index.php?url=dokumen/index&amp;status=Draft<?= $selectedPeriode !== 'all' ? $periodeQuery : '' ?>">Lihat Semua Draft &rarr;</a>
  </div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Nama Dokumen</th>
          <th>Jenis</th>
          <th>Program Kerja</th>
          <th>Divisi</th>
          <th>Tanggal</th>
          <th>Status</th>
          <th>Tautan</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($draftPage['rows'] as $r): ?>
          <tr>
            <td><?= $this->e($r['nama_dokumen']) ?></td>
            <td><?= $this->e($r['jenis_dokumen']) ?></td>
            <td><?= $this->e($r['nama_proker']) ?></td>
            <td><?= $this->e($r['nama_divisi']) ?></td>
            <td><?= $this->e($r['tanggal_dokumen'] ?? '-') ?></td>
            <td><span class="pill pill-draft"><?= $this->e($r['status_dokumen']) ?></span></td>
            <td><a class="btn small" target="_blank" rel="noopener noreferrer" href="<?= $this->e($r['tautan_drive']) ?>">Buka Dokumen</a></td>
          </tr>
        <?php endforeach; ?>
        <?php if (!$draftPage['rows']): ?>
          <tr><td colspan="7">Tidak ada dokumen berstatus Draft pada periode ini.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
  <?php $renderPagination($draftPage, 'p_draft'); ?>
</section>

<section class="dashboard-section" id="kelengkapan-dokumen">
  <div class="section-header">
    <div>
      <h2>Ringkasan Kelengkapan Dokumen per Proker (<?= $this->e($periodeLabel) ?>)</h2>
      <p class="muted small-text">Rekap jumlah dokumen Final dan Draft pada setiap program kerja untuk memantau kelengkapan arsip.</p>
    </div>
    <div class="section-tools">
      <form class="inline-filter" method="get" action="<?= BASE_URL ?>/index.php#kelengkapan-dokumen">
        <input type="hidden" name="url" value="dashboard/index">
        <input type="hidden" name="periode" value="<?= $this->e($selectedPeriode) ?>">
        <input type="hidden" name="p_proker" value="<?= (int)$prokerPage['page'] ?>">
        <input type="hidden" name="p_draft" value="<?= (int)$draftPage['page'] ?>">
        <input type="hidden" name="p_dok" value="1">
        <input type="hidden" name="p_rapat" value="<?= (int)$rapatPage['page'] ?>">
        <select name="sort_dok" aria-label="Urutkan Kelengkapan Dokumen">
          <option value="newest" <?= $sortDok === 'newest' ? 'selected' : '' ?>>Urutkan: Terbaru</option>
          <option value="az" <?= $sortDok === 'az' ? 'selected' : '' ?>>Urutkan: A - Z</option>
          <option value="za" <?= $sortDok === 'za' ? 'selected' : '' ?>>Urutkan: Z - A</option>
        </select>
        <button class="btn small secondary" type="submit">Urutkan</button>
      </form>
      <a class="btn small secondary" href="<?= BASE_URL ?>/index.php?url=dokumen/index<?= $selectedPeriode !== 'all' ? $periodeQuery : '' ?>">Buka Arsip Dokumen &rarr;</a>
    </div>
  </div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Program Kerja</th>
          <th>Divisi</th>
          <th>Periode</th>
          <th>Total Dokumen</th>
          <th>Final</th>
          <th>Draft</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($completenessPage['rows'] as $r): ?>
          <tr>
            <td><?= $this->e($r['nama_proker']) ?></td>
            <td><?= $this->e($r['nama_divisi']) ?></td>
            <td><?= $this->e($r['periode']) ?></td>
            <td><?= (int)$r['total_dokumen'] ?></td>
            <td><span class="pill pill-final"><?= (int)$r['dokumen_final'] ?></span></td>
            <td><span class="pill pill-draft"><?= (int)$r['dokumen_draft'] ?></span></td>
          </tr>
        <?php endforeach; ?>
        <?php if (!$completenessPage['rows']): ?>
          <tr><td colspan="6">Belum ada data program kerja pada periode ini.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
  <?php $renderPagination($completenessPage, 'p_dok'); ?>
</section>

<section class="dashboard-section">
  <div class="section-header">
    <div>
      <h2>Rapat Koordinasi (<?= $this->e($periodeLabel) ?>)</h2>
      <p class="muted small-text">Ringkasan jadwal dan riwayat rapat koordinasi serta status hasil keputusannya.</p>
    </div>
    <a class="btn small secondary" href="<?= BASE_URL ?>/index.php?url=rapat/index">Buka Halaman Rapat &rarr;</a>
  </div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Tanggal &amp; Waktu</th>
          <th>Program Kerja</th>
          <th>Agenda</th>
          <th>Media</th>
          <th>Status Keputusan</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($rapatPage['rows'] as $r):
          $hasResult = trim((string)($r['hasil_keputusan'] ?? '')) !== '';
        ?>
          <tr>
            <td><?= $this->e($r['tanggal_rapat']) ?></td>
            <td><?= $this->e($r['nama_proker'] ?? 'Rapat Umum') ?></td>
            <td><?= nl2br($this->e($r['agenda'])) ?></td>
            <td><?= $this->e($r['media_rapat'] ?: '-') ?></td>
            <td>
              <?php if ($hasResult): ?>
                <span class="pill pill-final">Sudah Ada Keputusan</span>
                <div class="muted small-text"><?= nl2br($this->e($r['hasil_keputusan'])) ?></div>
              <?php else: ?>
                <span class="pill pill-warn">Belum Ada Keputusan</span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (!$rapatPage['rows']): ?>
          <tr><td colspan="5">Belum ada jadwal atau riwayat rapat pada periode ini.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
  <?php $renderPagination($rapatPage, 'p_rapat'); ?>
</section>

<section class="dashboard-section">
  <div class="section-header">
    <div>
      <h2>Ringkasan Divisi &amp; Pengurus (<?= $this->e($periodeLabel) ?>)</h2>
      <p class="muted small-text">Gambaran tiap divisi beserta fokus kegiatan, jumlah pengurus aktif, dan jumlah program kerja pada periode terpilih.</p>
    </div>
    <?php if ($canManagePengurus): ?>
      <a class="btn small secondary" href="<?= BASE_URL ?>/index.php?url=pengurus/index">Kelola Pengurus &amp; Divisi &rarr;</a>
    <?php endif; ?>
  </div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Divisi</th>
          <th>Fokus Kegiatan</th>
          <th>Pengurus Aktif</th>
          <th>Proker Periode Ini</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($divisiRows as $d): ?>
          <tr>
            <td><strong><?= $this->e($d['nama_divisi']) ?></strong></td>
            <td><?= $this->e($d['fokus_kegiatan'] ?: '-') ?></td>
            <td><?= (int)$d['pengurus_aktif'] ?> orang</td>
            <td><?= (int)$d['total_proker'] ?> proker</td>
          </tr>
        <?php endforeach; ?>
        <?php if (!$divisiRows): ?>
          <tr><td colspan="4">Belum ada data divisi.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</section>
