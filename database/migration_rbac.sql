-- Jalankan script ini jika database db_dagri_hmsi sudah ada sebelumnya tanpa kolom role pada tabel users.
USE db_dagri_hmsi;

ALTER TABLE users
  ADD COLUMN role ENUM('kepala_departemen','kepala_divisi','pengurus') NOT NULL DEFAULT 'pengurus'
  AFTER password_hash;

-- Ubah akun awal (id_user paling kecil) menjadi Super Admin (Kepala Departemen).
UPDATE users
SET role = 'kepala_departemen'
WHERE id_user = (SELECT min_id FROM (SELECT MIN(id_user) AS min_id FROM users) AS t);
