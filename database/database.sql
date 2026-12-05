CREATE DATABASE IF NOT EXISTS db_dagri_hmsi CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_dagri_hmsi;

CREATE TABLE divisi (
  id_divisi INT AUTO_INCREMENT PRIMARY KEY,
  nama_divisi VARCHAR(100) NOT NULL UNIQUE,
  fokus_kegiatan TEXT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE pengurus (
  id_pengurus INT AUTO_INCREMENT PRIMARY KEY,
  id_divisi INT NULL,
  nama_pengurus VARCHAR(120) NOT NULL,
  nim VARCHAR(30) NOT NULL UNIQUE,
  jabatan VARCHAR(100) NOT NULL,
  status_aktif ENUM('Aktif','Tidak Aktif') NOT NULL DEFAULT 'Aktif',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_pengurus_divisi FOREIGN KEY (id_divisi) REFERENCES divisi(id_divisi)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE users (
  id_user INT AUTO_INCREMENT PRIMARY KEY,
  id_pengurus INT NOT NULL UNIQUE,
  username VARCHAR(60) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('kepala_departemen','kepala_divisi','pengurus') NOT NULL DEFAULT 'pengurus',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_users_pengurus FOREIGN KEY (id_pengurus) REFERENCES pengurus(id_pengurus)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE program_kerja (
  id_proker INT AUTO_INCREMENT PRIMARY KEY,
  id_divisi INT NOT NULL,
  nama_proker VARCHAR(150) NOT NULL,
  periode VARCHAR(20) NOT NULL,
  tanggal_pelaksanaan DATE NULL,
  status_persiapan ENUM('Perencanaan','Persiapan','Pelaksanaan','Selesai') NOT NULL DEFAULT 'Perencanaan',
  total_rab DECIMAL(15,2) NOT NULL DEFAULT 0,
  konsep_kegiatan TEXT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_proker_divisi FOREIGN KEY (id_divisi) REFERENCES divisi(id_divisi)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE detail_pengurus_proker (
  id_detail INT AUTO_INCREMENT PRIMARY KEY,
  id_pengurus INT NOT NULL,
  id_proker INT NOT NULL,
  jobdesk VARCHAR(150) NOT NULL DEFAULT 'Penanggung Jawab',
  UNIQUE KEY uq_pengurus_proker (id_pengurus, id_proker),
  CONSTRAINT fk_detail_pengurus FOREIGN KEY (id_pengurus) REFERENCES pengurus(id_pengurus)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_detail_proker FOREIGN KEY (id_proker) REFERENCES program_kerja(id_proker)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE dokumen_kegiatan (
  id_dokumen INT AUTO_INCREMENT PRIMARY KEY,
  id_proker INT NOT NULL,
  jenis_dokumen VARCHAR(100) NOT NULL,
  nama_dokumen VARCHAR(150) NOT NULL,
  tanggal_dokumen DATE NULL,
  status_dokumen ENUM('Draft','Final') NOT NULL DEFAULT 'Draft',
  tautan_drive VARCHAR(500) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_dokumen_proker FOREIGN KEY (id_proker) REFERENCES program_kerja(id_proker)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE rapat_koordinasi (
  id_rapat INT AUTO_INCREMENT PRIMARY KEY,
  id_proker INT NULL,
  tanggal_rapat DATETIME NOT NULL,
  agenda TEXT NOT NULL,
  media_rapat VARCHAR(100) NULL,
  hasil_keputusan TEXT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_rapat_proker FOREIGN KEY (id_proker) REFERENCES program_kerja(id_proker)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

INSERT IGNORE INTO divisi (nama_divisi, fokus_kegiatan) VALUES
('Keterampilan Internal','Pengembangan keterampilan internal'),
('Harmonisasi Internal','Membangun keharmonisan anggota'),
('Hubungan Internal','Menjaga hubungan internal'),
('Kajian Internal','Kajian dan pengembangan internal');

INSERT INTO pengurus (nama_pengurus, nim, jabatan, status_aktif)
SELECT 'Muhammad Ryan Eka', '10251089', 'Kepala Departemen', 'Aktif'
WHERE NOT EXISTS (
  SELECT 1 FROM pengurus WHERE nim = '10251089'
);

INSERT INTO users (id_pengurus, username, password_hash, role)
SELECT id_pengurus, 'Super Admin',
  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
  'kepala_departemen'
FROM pengurus
WHERE nim = '10251089'
AND NOT EXISTS (
  SELECT 1 FROM users WHERE username = 'Super Admin'
);


-- ==========================================
-- DATA DUMMY PENGURUS
-- ==========================================

INSERT INTO pengurus (id_divisi, nama_pengurus, nim, jabatan, status_aktif)
SELECT d.id_divisi, x.nama, x.nim, x.jabatan, 'Aktif'
FROM divisi d
JOIN (
    SELECT 'Keterampilan Internal' AS divisi, 'Andi Pratama' AS nama, '10251032' AS nim, 'Kepala Divisi' AS jabatan
    UNION ALL SELECT 'Keterampilan Internal', 'Budi Santoso', '10251067', 'Staff'
    UNION ALL SELECT 'Keterampilan Internal', 'Citra Amelia', '10261021', 'Staff'
    UNION ALL SELECT 'Keterampilan Internal', 'Dimas Saputra', '10261045', 'Staff'

    UNION ALL SELECT 'Harmonisasi Internal', 'Rizky Ramadhan', '10251076', 'Kepala Divisi'
    UNION ALL SELECT 'Harmonisasi Internal', 'Nadia Putri', '10251091', 'Staff'
    UNION ALL SELECT 'Harmonisasi Internal', 'Fajar Maulana', '10261013', 'Staff'
    UNION ALL SELECT 'Harmonisasi Internal', 'Salsa Aprilia', '10261038', 'Staff'

    UNION ALL SELECT 'Hubungan Internal', 'Reza Firmansyah', '10251054', 'Kepala Divisi'
    UNION ALL SELECT 'Hubungan Internal', 'Dewi Anggraini', '10251083', 'Staff'
    UNION ALL SELECT 'Hubungan Internal', 'Rafi Kurniawan', '10261029', 'Staff'
    UNION ALL SELECT 'Hubungan Internal', 'Intan Permata', '10261057', 'Staff'

    UNION ALL SELECT 'Kajian Internal', 'Arif Setiawan', '10251041', 'Kepala Divisi'
    UNION ALL SELECT 'Kajian Internal', 'Maya Lestari', '10251095', 'Staff'
    UNION ALL SELECT 'Kajian Internal', 'Ilham Akbar', '10261017', 'Staff'
    UNION ALL SELECT 'Kajian Internal', 'Putri Maharani', '10261062', 'Staff'
) AS x ON d.nama_divisi = x.divisi
WHERE NOT EXISTS (
    SELECT 1 FROM pengurus p WHERE p.nim = x.nim
);


-- ==========================================
-- DATA AKUN LOGIN
-- USERNAME = NIM
-- ==========================================

INSERT INTO users (id_pengurus, username, password_hash, role)
SELECT
    p.id_pengurus,
    p.nim,
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    CASE
        WHEN p.jabatan = 'Kepala Divisi' THEN 'kepala_divisi'
        ELSE 'pengurus'
    END
FROM pengurus p
WHERE p.nim IN (
    '10251032', '10251067', '10261021', '10261045',
    '10251076', '10251091', '10261013', '10261038',
    '10251054', '10251083', '10261029', '10261057',
    '10251041', '10251095', '10261017', '10261062'
)
AND NOT EXISTS (
    SELECT 1 FROM users u WHERE u.id_pengurus = p.id_pengurus
);