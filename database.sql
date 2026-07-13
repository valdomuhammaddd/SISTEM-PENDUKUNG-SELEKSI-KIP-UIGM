-- ============================================================
-- SPK Seleksi Penerima KIP Kuliah
-- Universitas Indo Global Mandiri
-- Database Schema — Phase 1
-- ============================================================

CREATE DATABASE IF NOT EXISTS spk_kip_uigm
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE spk_kip_uigm;

-- ------------------------------------------------------------
-- USERS — akun sistem (camaba, petugas_kip, bimawa)
-- ------------------------------------------------------------
CREATE TABLE users (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username        VARCHAR(50)  NOT NULL COMMENT 'Username atau NIM',
    password        VARCHAR(255) NOT NULL COMMENT 'Bcrypt hash',
    role            ENUM('camaba', 'petugas_kip', 'bimawa') NOT NULL,
    is_active       TINYINT(1)   NOT NULL DEFAULT 1,
    created_at      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_users_username (username),
    KEY idx_users_role (role)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- CAMABA PROFILES — data pribadi & akademik calon mahasiswa
-- ------------------------------------------------------------
CREATE TABLE camaba_profiles (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id         INT UNSIGNED NOT NULL,
    nama_lengkap    VARCHAR(150) NOT NULL,
    nik             VARCHAR(16)  NOT NULL,
    no_kk           VARCHAR(16)  DEFAULT NULL,
    tempat_lahir    VARCHAR(100) DEFAULT NULL,
    tanggal_lahir   DATE         DEFAULT NULL,
    jenis_kelamin   ENUM('L', 'P') DEFAULT NULL,
    agama           VARCHAR(50)  DEFAULT NULL,
    no_hp           VARCHAR(20)  DEFAULT NULL,
    email           VARCHAR(150) DEFAULT NULL,
    alamat          TEXT         DEFAULT NULL,
    asal_sekolah    VARCHAR(200) DEFAULT NULL,
    npsn_sekolah    VARCHAR(20)  DEFAULT NULL,
    tahun_lulus     YEAR         DEFAULT NULL,
    jurusan         VARCHAR(100) DEFAULT NULL,
    program_studi   VARCHAR(100) DEFAULT NULL,
    jalur_masuk     VARCHAR(100) DEFAULT NULL,
    created_at      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_camaba_user (user_id),
    UNIQUE KEY uq_camaba_nik (nik),
    KEY idx_camaba_nama (nama_lengkap),
    CONSTRAINT fk_camaba_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- PENGAJUAN KIP — formulir pengajuan beasiswa KIP
-- ------------------------------------------------------------
CREATE TABLE pengajuan_kip (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id         INT UNSIGNED NOT NULL,
    no_pengajuan    VARCHAR(30)  DEFAULT NULL COMMENT 'Contoh: KIP/2024/001',
    status          ENUM(
                        'draft',
                        'menunggu',
                        'dikonfirmasi',
                        'ditolak',
                        'diterima'
                    ) NOT NULL DEFAULT 'draft',
    catatan_tolak    TEXT         DEFAULT NULL,
    jadwal_tes      DATETIME     DEFAULT NULL COMMENT 'Jadwal tes tertulis & wawancara',
    lokasi_tes      VARCHAR(255) DEFAULT NULL,
    tanggal_daftar  DATETIME     DEFAULT NULL,
    tanggal_kirim   DATETIME     DEFAULT NULL,
    created_at      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    KEY idx_pengajuan_user (user_id),
    KEY idx_pengajuan_status (status),
    KEY idx_pengajuan_no (no_pengajuan),
    CONSTRAINT fk_pengajuan_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- DOKUMEN PENGAJUAN — berkas upload camaba
-- ------------------------------------------------------------
CREATE TABLE dokumen_pengajuan (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    pengajuan_id    INT UNSIGNED NOT NULL,
    jenis_dokumen   ENUM('ktp', 'kk', 'ijazah', 'rapor', 'sktm') NOT NULL,
    file_path       VARCHAR(255) NOT NULL,
    file_name       VARCHAR(255) NOT NULL,
    file_size       INT UNSIGNED DEFAULT NULL COMMENT 'Bytes',
    mime_type       VARCHAR(100) DEFAULT NULL,
    uploaded_at     TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_dokumen_jenis (pengajuan_id, jenis_dokumen),
    CONSTRAINT fk_dokumen_pengajuan
        FOREIGN KEY (pengajuan_id) REFERENCES pengajuan_kip(id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- KRITERIA — kriteria penilaian metode SAW (C1–C5)
-- ------------------------------------------------------------
CREATE TABLE kriteria (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kode            VARCHAR(5)   NOT NULL COMMENT 'C1, C2, C3, C4, C5',
    nama            VARCHAR(150) NOT NULL,
    bobot           DECIMAL(5,2) NOT NULL COMMENT 'Persentase 0–100',
    tipe            ENUM('benefit', 'cost') NOT NULL DEFAULT 'benefit',
    urutan          TINYINT UNSIGNED NOT NULL DEFAULT 0,
    created_at      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_kriteria_kode (kode),
    CONSTRAINT chk_kriteria_bobot CHECK (bobot >= 0 AND bobot <= 100)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- SUBKRITERIA — tabel konversi rating → nilai (untuk SAW)
-- ------------------------------------------------------------
CREATE TABLE subkriteria (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kriteria_id     INT UNSIGNED NOT NULL,
    rating          TINYINT UNSIGNED NOT NULL COMMENT 'Skala 1–5',
    nilai_min       DECIMAL(10,2) DEFAULT NULL,
    nilai_max       DECIMAL(10,2) DEFAULT NULL,
    nilai_konversi  DECIMAL(5,2) NOT NULL COMMENT 'Nilai konversi 1–5',
    keterangan      VARCHAR(255) DEFAULT NULL,
    created_at      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_subkriteria_rating (kriteria_id, rating),
    CONSTRAINT fk_subkriteria_kriteria
        FOREIGN KEY (kriteria_id) REFERENCES kriteria(id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- PENILAIAN ALTERNATIF — nilai per kriteria per pengajuan
-- ------------------------------------------------------------
CREATE TABLE penilaian_alternatif (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    pengajuan_id    INT UNSIGNED NOT NULL,
    kriteria_id     INT UNSIGNED NOT NULL,
    nilai_asli      DECIMAL(10,4) DEFAULT NULL COMMENT 'Nilai mentah / input',
    nilai_konversi  DECIMAL(5,2)  DEFAULT NULL COMMENT 'Nilai setelah konversi subkriteria',
    diisi_oleh      ENUM('camaba', 'petugas') NOT NULL DEFAULT 'camaba',
    created_at      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_penilaian (pengajuan_id, kriteria_id),
    CONSTRAINT fk_penilaian_pengajuan
        FOREIGN KEY (pengajuan_id) REFERENCES pengajuan_kip(id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_penilaian_kriteria
        FOREIGN KEY (kriteria_id) REFERENCES kriteria(id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- HASIL SELEKSI — output perhitungan SAW & ranking
-- ------------------------------------------------------------
CREATE TABLE hasil_seleksi (
    id                  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    pengajuan_id        INT UNSIGNED NOT NULL,
    nilai_akhir         DECIMAL(10,4) NOT NULL COMMENT 'Nilai Vi (SAW)',
    ranking             INT UNSIGNED  NOT NULL,
    status_penerima     ENUM('calon', 'diterima', 'tidak_diterima') NOT NULL DEFAULT 'calon',
    konfirmasi_bimawa   TINYINT(1)    NOT NULL DEFAULT 0,
    konfirmasi_bimawa_at DATETIME     DEFAULT NULL,
    konfirmasi_bimawa_by INT UNSIGNED DEFAULT NULL,
    periode_hitung      VARCHAR(20)   DEFAULT NULL COMMENT 'Contoh: 2024/2025',
    created_at          TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at          TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_hasil_pengajuan (pengajuan_id),
    KEY idx_hasil_ranking (ranking),
    KEY idx_hasil_nilai (nilai_akhir DESC),
    CONSTRAINT fk_hasil_pengajuan
        FOREIGN KEY (pengajuan_id) REFERENCES pengajuan_kip(id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_hasil_bimawa
        FOREIGN KEY (konfirmasi_bimawa_by) REFERENCES users(id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- PENGATURAN SISTEM — konfigurasi global
-- ------------------------------------------------------------
CREATE TABLE pengaturan_sistem (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kunci           VARCHAR(100) NOT NULL,
    nilai           TEXT         NOT NULL,
    keterangan      VARCHAR(255) DEFAULT NULL,
    updated_at      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_pengaturan_kunci (kunci)
) ENGINE=InnoDB;

-- ============================================================
-- SEED DATA
-- ============================================================

-- Kriteria default (metode SAW — total bobot 100%)
INSERT INTO kriteria (kode, nama, bobot, tipe, urutan) VALUES
('C1', 'Nilai Ijazah/Rapor', 25.00, 'benefit', 1),
('C2', 'Prestasi',           20.00, 'benefit', 2),
('C3', 'Wawancara',          10.00, 'benefit', 3),
('C4', 'Tes Tertulis',       30.00, 'benefit', 4),
('C5', 'Kondisi Ekonomi',    15.00, 'benefit', 5);

-- Subkriteria konversi (skala rating 1–5)
INSERT INTO subkriteria (kriteria_id, rating, nilai_min, nilai_max, nilai_konversi, keterangan) VALUES
-- C1: Nilai Rapor
(1, 1, 0,   74.99, 1, 'Kurang dari 75'),
(1, 2, 75,  79.99, 2, '75 – 79'),
(1, 3, 80,  84.99, 3, '80 – 84'),
(1, 4, 85,  89.99, 4, '85 – 89'),
(1, 5, 90,  100,   5, '90 ke atas'),
-- C2: Prestasi
(2, 1, NULL, NULL, 1, 'Tidak ada prestasi'),
(2, 2, NULL, NULL, 2, 'Tingkat sekolah'),
(2, 3, NULL, NULL, 3, 'Tingkat kabupaten/kota'),
(2, 4, NULL, NULL, 4, 'Tingkat provinsi'),
(2, 5, NULL, NULL, 5, 'Tingkat nasional/internasional'),
-- C3: Wawancara
(3, 1, 0,   59.99,  1, 'Sangat kurang'),
(3, 2, 60,  69.99,  2, 'Kurang'),
(3, 3, 70,  79.99,  3, 'Cukup'),
(3, 4, 80,  89.99,  4, 'Baik'),
(3, 5, 90,  100,    5, 'Sangat baik'),
-- C4: Tes Tertulis
(4, 1, 0,   59.99,  1, 'Sangat kurang'),
(4, 2, 60,  69.99,  2, 'Kurang'),
(4, 3, 70,  79.99,  3, 'Cukup'),
(4, 4, 80,  89.99,  4, 'Baik'),
(4, 5, 90,  100,    5, 'Sangat baik'),
-- C5: Kondisi Ekonomi (Desil)
(5, 1, NULL, NULL, 1, 'Desil 7–10'),
(5, 2, NULL, NULL, 2, 'Desil 5–6'),
(5, 3, NULL, NULL, 3, 'Desil 4'),
(5, 4, NULL, NULL, 4, 'Desil 2–3'),
(5, 5, NULL, NULL, 5, 'Desil 1');

-- Pengaturan sistem
INSERT INTO pengaturan_sistem (kunci, nilai, keterangan) VALUES
('kuota_kip',           '3',            'Jumlah penerima KIP Kuliah per periode'),
('tahun_akademik',      '2024/2025',    'Tahun akademik seleksi aktif'),
('periode_seleksi',     'Juni - Juli 2024', 'Periode seleksi'),
('nama_institusi',      'Universitas Indo Global Mandiri', 'Nama institusi'),
('metode_seleksi',      'Simple Additive Weighting (SAW)', 'Metode SPK');

-- Akun demo (password: password — bcrypt, diganti di Phase 2)
INSERT INTO users (username, password, role) VALUES
('petugas', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'petugas_kip'),
('bimawa',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'bimawa');
