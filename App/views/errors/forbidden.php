<section class="card error-page">
  <h1>403 · Akses Ditolak</h1>
  <p>Anda login sebagai <strong><?= $this->e($this->roleLabel()) ?></strong> dan tidak memiliki hak akses untuk membuka halaman atau menjalankan aksi ini.</p>
  <a class="btn" href="<?= BASE_URL ?>/index.php?url=<?= urlencode($homeRoute) ?>">Kembali ke Halaman Utama</a>
</section>
