<?php
  $periodeLabel = $selectedPeriode === 'all' ? 'Semua Periode' : $selectedPeriode;
?>
<div class="page-head">
  <div>
    <h1>Dashboard</h1>
    <p class="muted">Ringkasan kondisi program kerja, arsip dokumen, rapat koordinasi, dan divisi Departemen Dalam Negeri per periode.</p>
  </div>
  <form class="filter compact-filter" method="get" action="<?= BASE_URL ?>/index.php">
    <input type="hidden" name="url" value="dashboard/index">
    <input type="hidden" name="sort_dok" value="<?= $this->e($sortDok) ?>">
    <label class="inline-label">
      <span>Periode / Tahun:</span>
      <select name="periode" aria-label="Filter Periode Dashboard">
        <?php foreach ($periods as $p): ?>
          <option value="<?= $this->e($p) ?>" <?= $selectedPeriode === $p ? 'selected' : '' ?>>
            Periode <?= $this->e($p) ?>
          </option>
        <?php endforeach; ?>
        <option value="all" <?= $selectedPeriode === 'all' ? 'selected' : '' ?>>Semua Periode</option>
      </select>
    </label>
    <button class="btn small secondary" type="submit">Tampilkan</button>
  </form>
</div>

<div id="dashboard-content">
  <?php require __DIR__ . '/_content.php'; ?>
</div>
