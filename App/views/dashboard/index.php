<div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 12px; margin-bottom: 16px;">
    <div>
        <h1>Dashboard</h1>
        <p>Ringkasan kondisi program kerja dan arsip Departemen Dalam Negeri — Periode <strong><?= htmlspecialchars($selectedPeriode) ?></strong>.</p>
    </div>

    <form method="GET" style="display: flex; align-items: center; gap: 8px; margin-top: 6px;">
        <?php if (isset($_GET['url'])): ?>
            <input type="hidden" name="url" value="<?= htmlspecialchars($_GET['url']) ?>">
        <?php endif; ?>
        <label for="periode"><strong>Periode:</strong></label>
        <select name="periode" id="periode" onchange="this.form.submit()" style="padding: 6px 12px; border-radius: 6px; border: 1px solid #cbd5e1; font-weight: 600;">
            <?php foreach ($periodes as $p): ?>
                <option value="<?= htmlspecialchars($p) ?>" <?= $p === $selectedPeriode ? 'selected' : '' ?>>
                    <?= htmlspecialchars($p) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </form>
</div>

<div class="stats">
    <div class="stat"><span>Program kerja belum selesai</span><strong><?= (int)$summary['proker_belum'] ?></strong></div>
    <div class="stat"><span>Dokumen berstatus Draft</span><strong><?= (int)$summary['dokumen_draft'] ?></strong></div>
    <div class="stat"><span>Rapat tanpa keputusan</span><strong><?= (int)$summary['rapat_kosong'] ?></strong></div>
    <div class="stat"><span>Total program kerja</span><strong><?= (int)$summary['total_proker'] ?></strong></div>
</div>

<h2>Ringkasan Kelengkapan Dokumen (<?= htmlspecialchars($selectedPeriode) ?>)</h2>
<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Program Kerja</th>
                <th>Divisi</th>
                <th>Total Dokumen</th>
                <th>Final</th>
                <th>Draft</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rows as $r): ?>
                <tr>
                    <td><?= htmlspecialchars($r['nama_proker']) ?></td>
                    <td><?= htmlspecialchars($r['nama_divisi']) ?></td>
                    <td><?= (int)$r['total_dokumen'] ?></td>
                    <td><?= (int)$r['dokumen_final'] ?></td>
                    <td><?= (int)$r['dokumen_draft'] ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$rows): ?>
                <tr>
                    <td colspan="5">Belum ada data program kerja pada periode <?= htmlspecialchars($selectedPeriode) ?>.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>