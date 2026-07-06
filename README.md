# SPK Seleksi Penerima KIP Kuliah — UIGM

<div align="center">

**Sistem Pendukung Keputusan (SPK) berbasis Web**  
untuk seleksi penerima **Kartu Indonesia Pintar (KIP) Kuliah**  
**Universitas Indo Global Mandiri**

[![PHP](https://img.shields.io/badge/PHP-8%2B-777BB4?style=flat-square&logo=php&logoColor=white)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=flat-square&logo=mysql&logoColor=white)](https://www.mysql.com/)
[![License](https://img.shields.io/badge/License-Academic-2ea44f?style=flat-square)](LICENSE)
[![Method](https://img.shields.io/badge/SPK-SAW-111?style=flat-square)](https://en.wikipedia.org/wiki/Weighted_sum_model)

[Fitur](#-fitur-utama) •
[Instalasi](#-instalasi) •
[Arsitektur](#-arsitektur-sistem) •
[Metode SAW](#-metode-saw-simple-additive-weighting) •
[Akun Demo](#-akun-demo) •
[Alur Kerja](#-alur-kerja-sistem)

</div>

---

## 📋 Daftar Isi

- [Tentang Proyek](#-tentang-proyek)
- [Fitur Utama](#-fitur-utama)
- [Tech Stack](#-tech-stack)
- [Arsitektur Sistem](#-arsitektur-sistem)
- [Struktur Folder](#-struktur-folder)
- [Metode SAW](#-metode-saw-simple-additive-weighting)
- [Skema Database](#-skema-database)
- [Persyaratan Sistem](#-persyaratan-sistem)
- [Instalasi](#-instalasi)
- [Konfigurasi](#-konfigurasi)
- [Akun Demo](#-akun-demo)
- [Alur Kerja Sistem](#-alur-kerja-sistem)
- [Routing & Endpoint](#-routing--endpoint)
- [Keamanan](#-keamanan)
- [Mockup UI](#-mockup-ui)
- [Troubleshooting](#-troubleshooting)
- [Pengembangan Lanjutan](#-pengembangan-lanjutan)
- [Kontributor](#-kontributor)

---

## 📖 Tentang Proyek

**SPK KIP Kuliah** adalah aplikasi web yang membantu **Universitas Indo Global Mandiri** dalam proses **seleksi calon penerima beasiswa KIP Kuliah** secara objektif, terstruktur, dan dapat diaudit.

Sistem ini mengimplementasikan metode **Simple Additive Weighting (SAW)** — salah satu metode Multi-Criteria Decision Making (MCDM) yang banyak digunakan dalam penelitian Sistem Pendukung Keputusan di lingkungan perguruan tinggi.

### Permasalahan yang Diselesaikan

| Permasalahan | Solusi dalam Sistem |
|---|---|
| Seleksi manual rawan subjektivitas | Perankingan otomatis berbasis bobot kriteria SAW |
| Berkas camaba tersebar | Portal terpusat + upload dokumen terstandar |
| Tidak ada jejak audit keputusan | Status pengajuan, log konfirmasi, laporan cetak |
| Kuota penerima tidak konsisten | Kuota terkonfigurasi (default: 3 camaba) |

### Tiga Peran Pengguna (RBAC)

| Role | Deskripsi |
|---|---|
| **Camaba** | Calon mahasiswa baru — mendaftar, mengajukan KIP, upload berkas, cek hasil |
| **Petugas KIP** | Verifikasi berkas, kelola kriteria, input penilaian, hitung SAW, cetak laporan |
| **Bimawa** | Biro Kemahasiswaan — review & persetujuan akhir hasil seleksi |

---

## ✨ Fitur Utama

### Modul Camaba
- Registrasi akun dengan NIM otomatis
- Login dengan NIM / username
- Dashboard status pengajuan & kelengkapan berkas (5/5)
- Form pengajuan KIP (data pribadi, akademik, kriteria C1/C2/C5, upload dokumen)
- Simpan draft & kirim pengajuan
- Cek hasil seleksi & ranking (baris user di-highlight)

### Modul Petugas KIP
- Dashboard statistik (total, dikonfirmasi, menunggu, diterima)
- Manajemen pendaftaran + pencarian nama/NIM
- Detail validasi berkas + lihat dokumen
- Konfirmasi / tolak pengajuan
- CRUD bobot kriteria C1–C5 (validasi total 100%)
- Input nilai C3 (Wawancara) & C4 (Tes Tertulis)
- **Engine perhitungan SAW** (matriks X, R, nilai Vi, ranking)
- Laporan seleksi + cetak (`window.print()`)

### Modul Bimawa
- Dashboard monitoring kuota & calon penerima teratas
- Tabel hasil peringkat SAW lengkap
- **Persetujuan akhir** hasil seleksi → finalisasi status `DITERIMA`

---

## 🛠 Tech Stack

| Lapisan | Teknologi |
|---|---|
| **Frontend** | HTML5, CSS3 (Native), Vanilla JavaScript |
| **Backend** | PHP 8+ (OOP, MVC Pattern) |
| **Database** | MySQL 8.0 / MariaDB |
| **Koneksi DB** | PDO (Prepared Statements) |
| **Autentikasi** | PHP Session + Bcrypt (`password_hash`) |
| **Server Lokal** | MAMP / Apache + PHP-FPM |
| **Version Control** | Git + GitHub |

---

## 🏗 Arsitektur Sistem

```
┌─────────────────────────────────────────────────────────────┐
│                        CLIENT (Browser)                      │
└─────────────────────────────┬───────────────────────────────┘
                              │ HTTP Request
┌─────────────────────────────▼───────────────────────────────┐
│                   public/index.php (Front Controller)        │
│                   app/routes/web.php (Router)                │
└─────────────────────────────┬───────────────────────────────┘
                              │
        ┌─────────────────────┼─────────────────────┐
        ▼                     ▼                     ▼
┌───────────────┐   ┌─────────────────┐   ┌─────────────────┐
│  Middleware   │   │   Controllers   │   │    Services     │
│ AuthMiddleware│   │ AuthController  │   │  SawEngine      │
│ (RBAC Guard)  │   │ CamabaController│   │ FileUploadSvc   │
└───────────────┘   │PetugasController│   └─────────────────┘
                    │ BimawaController│
                    └────────┬────────┘
                             │
              ┌──────────────┼──────────────┐
              ▼              ▼              ▼
        ┌──────────┐  ┌──────────┐  ┌──────────┐
        │  Models  │  │  Views   │  │  MySQL   │
        │  (PDO)   │  │ (PHP)    │  │ Database │
        └──────────┘  └──────────┘  └──────────┘
```

### Pola MVC

| Komponen | Lokasi | Tanggung Jawab |
|---|---|---|
| **Model** | `app/Models/` | Akses data, query PDO |
| **View** | `views/` | Template HTML/PHP |
| **Controller** | `app/Controllers/` | Logika bisnis, validasi |
| **Service** | `app/Services/` | Engine SAW, upload file |
| **Middleware** | `app/Middleware/` | Guard autentikasi & role |
| **Core** | `app/Core/` | Router, Session, Database, App bootstrap |

---

## 📁 Struktur Folder

```
SISTEM-PENDUKUNG-SELEKSI-KIP-UIGM/
├── app/
│   ├── Controllers/          # AuthController, CamabaController, PetugasController, BimawaController
│   ├── Core/                 # App, Router, Database, Session, Controller (base)
│   ├── Middleware/           # AuthMiddleware (RBAC)
│   ├── Models/               # User, PengajuanKip, Kriteria, HasilSeleksi, dll.
│   ├── Services/             # SawEngine, FileUploadService
│   └── routes/
│       └── web.php           # Definisi semua route
├── config/
│   ├── app.php               # Konfigurasi aplikasi
│   └── database.php          # Kredensial MySQL (PDO)
├── database/
│   └── seed_demo_camaba.sql  # Seed akun camaba demo
├── public/                   # Document root (akses web)
│   ├── index.php             # Front controller
│   └── assets/css/app.css    # Stylesheet utama
├── storage/uploads/          # File upload camaba (gitignored)
├── views/
│   ├── auth/                 # Login, Register
│   ├── camaba/               # Dashboard, Pengajuan, Hasil
│   ├── petugas/              # Dashboard, Pendaftaran, Kriteria, SAW, Laporan
│   ├── bimawa/               # Dashboard, Persetujuan
│   └── layouts/              # guest.php, app.php (sidebar)
├── INTEERFACE ANGGUN/        # Mockup UI/UX (PNG)
├── database.sql              # Skema database lengkap + seed data
└── README.md
```

---

## 🧮 Metode SAW (Simple Additive Weighting)

Sistem menggunakan metode **SAW** dengan 5 kriteria benefit:

| Kode | Kriteria | Bobot Default | Diisi Oleh |
|---|---|---|---|
| **C1** | Nilai Ijazah/Rapor | 25% | Camaba |
| **C2** | Prestasi | 20% | Camaba |
| **C3** | Wawancara | 10% | Petugas KIP |
| **C4** | Tes Tertulis | 30% | Petugas KIP |
| **C5** | Kondisi Ekonomi (Desil DTKS) | 15% | Camaba |

### Rumus

**1. Normalisasi matriks keputusan (benefit):**

```
r_ij = x_ij / max(x_ij)
```

**2. Nilai preferensi akhir:**

```
V_i = Σ (w_j × r_ij)
```

Keterangan:
- `x_ij` = nilai alternatif *i* pada kriteria *j*
- `w_j` = bobot kriteria *j* (desimal, total = 1)
- `V_i` = nilai akhir alternatif *i*

**3. Ranking:** Alternatif diurutkan berdasarkan `V_i` tertinggi → terendah.

**4. Kuota:** Peringkat 1 s.d. `kuota_kip` (default: **3**) dinyatakan **Calon Penerima** → disetujui Bimawa → **Diterima**.

### Implementasi

Engine SAW berada di `app/Services/SawEngine.php`:
- Validasi kelengkapan nilai semua kriteria
- Validasi total bobot = 100%
- Perhitungan matriks X → R → Vi
- Penyimpanan hasil ke tabel `hasil_seleksi`

---

## 🗄 Skema Database

Database: **`spk_kip_uigm`** (charset: `utf8mb4`)

### Entity Relationship (Ringkas)

```mermaid
erDiagram
    users ||--o| camaba_profiles : has
    users ||--o{ pengajuan_kip : submits
    pengajuan_kip ||--o{ dokumen_pengajuan : contains
    pengajuan_kip ||--o{ penilaian_alternatif : scored
    kriteria ||--o{ subkriteria : has
    kriteria ||--o{ penilaian_alternatif : used_in
    pengajuan_kip ||--o| hasil_seleksi : produces
    users ||--o{ hasil_seleksi : confirms_bimawa

    users {
        int id PK
        varchar username
        varchar password
        enum role
    }
    pengajuan_kip {
        int id PK
        int user_id FK
        enum status
        varchar no_pengajuan
    }
    kriteria {
        int id PK
        varchar kode
        decimal bobot
        enum tipe
    }
    hasil_seleksi {
        int id PK
        int pengajuan_id FK
        decimal nilai_akhir
        int ranking
        enum status_penerima
    }
```

### Tabel Utama

| Tabel | Fungsi |
|---|---|
| `users` | Akun sistem (camaba, petugas_kip, bimawa) |
| `camaba_profiles` | Data pribadi & akademik camaba |
| `pengajuan_kip` | Form pengajuan KIP + status workflow |
| `dokumen_pengajuan` | 5 jenis berkas (ktp, kk, ijazah, rapor, sktm) |
| `kriteria` | Kriteria penilaian C1–C5 + bobot |
| `subkriteria` | Tabel konversi rating → nilai |
| `penilaian_alternatif` | Nilai per kriteria per pengajuan |
| `hasil_seleksi` | Output SAW: ranking, Vi, status penerima |
| `pengaturan_sistem` | Kuota, tahun akademik, periode seleksi |

### Status Workflow Pengajuan

```
draft → menunggu → dikonfirmasi → [SAW] → diterima
                  ↘ ditolak
```

---

## 💻 Persyaratan Sistem

| Komponen | Minimum |
|---|---|
| PHP | 8.0+ |
| MySQL | 5.7+ / 8.0+ |
| Apache | 2.4+ (mod_rewrite opsional) |
| Ekstensi PHP | `pdo_mysql`, `mbstring`, `fileinfo`, `json` |
| Browser | Chrome / Firefox / Safari (versi terbaru) |

---

## 🚀 Instalasi

### 1. Clone Repository

```bash
git clone https://github.com/valdomuhammaddd/SISTEM-PENDUKUNG-SELEKSI-KIP-UIGM.git
cd SISTEM-PENDUKUNG-SELEKSI-KIP-UIGM
```

### 2. Setup MAMP

1. Buka **MAMP** → Start Apache & MySQL
2. Salin/symlink project ke `htdocs`:

```bash
ln -sfn "/path/to/SISTEM-PENDUKUNG-SELEKSI-KIP-UIGM" "/Applications/MAMP/htdocs/spk-kip-uigm"
```

3. Akses: **http://localhost:8888/spk-kip-uigm/public/**

### 3. Import Database

**Via Terminal:**
```bash
/Applications/MAMP/Library/bin/mysql80/bin/mysql -u root -proot -P 8889 -h 127.0.0.1 < database.sql
```

**Via phpMyAdmin:**
```
http://localhost:8888/phpMyAdmin5/
```
→ Import file `database.sql`

### 4. Seed Akun Camaba Demo (Opsional)

```bash
/Applications/MAMP/Library/bin/mysql80/bin/mysql -u root -proot -P 8889 -h 127.0.0.1 < database/seed_demo_camaba.sql
```

### 5. Permission Folder Upload

```bash
chmod -R 755 storage/uploads
```

---

## ⚙️ Konfigurasi

### Database — `config/database.php`

```php
'host'     => '127.0.0.1',
'port'     => '8889',        // Port MySQL MAMP
'database' => 'spk_kip_uigm',
'username' => 'root',
'password' => 'root',
```

### Aplikasi — `config/app.php`

```php
'base_url'  => 'http://localhost:8888/spk-kip-uigm/public',
'base_path' => '/spk-kip-uigm/public',
'use_query_router' => true,   // Wajib true untuk MAMP tanpa mod_rewrite
```

### Upload — `config/app.php`

| Setting | Nilai |
|---|---|
| Max file size | 2 MB |
| Format diizinkan | PDF, JPG, JPEG, PNG |
| Lokasi penyimpanan | `storage/uploads/{pengajuan_id}/` |

---

## 🔑 Akun Demo

| Role | Username / NIM | Password | Akses Cepat |
|---|---|---|---|
| **Camaba** | `2024001` | `password` | Demo → Masuk sebagai Camaba |
| **Petugas KIP** | `petugas` | `password` | Demo → Masuk sebagai Petugas KIP |
| **Bimawa** | `bimawa` | `password` | Demo → Masuk sebagai Bimawa |

> Registrasi camaba baru menghasilkan NIM otomatis (contoh: `2024002`, `2024003`, ...).

---

## 🔄 Alur Kerja Sistem

```mermaid
sequenceDiagram
    participant C as Camaba
    participant P as Petugas KIP
    participant S as Engine SAW
    participant B as Bimawa

    C->>C: Registrasi & Login
    C->>C: Isi Form Pengajuan + Upload 5 Dokumen
    C->>P: Kirim Pengajuan (status: menunggu)
    P->>P: Verifikasi Data & Dokumen
    alt Berkas Valid
        P->>P: Konfirmasi (status: dikonfirmasi)
    else Berkas Tidak Valid
        P->>C: Tolak Pengajuan
    end
    P->>P: Input Nilai C3 & C4
    P->>S: Hitung SAW
    S->>S: Normalisasi → Ranking → Simpan hasil_seleksi
    B->>B: Review Hasil Peringkat
    B->>B: Setujui Hasil Seleksi
    B->>C: Status Final: DITERIMA (top 3)
    C->>C: Cek Hasil di Portal
    P->>P: Cetak Laporan
```

---

## 🛣 Routing & Endpoint

Base URL: `http://localhost:8888/spk-kip-uigm/public/index.php?url=`

### Publik

| Method | Route | Fungsi |
|---|---|---|
| GET | `/` | Halaman status sistem |
| GET | `/login` | Form login |
| POST | `/login` | Proses login |
| GET | `/register` | Form registrasi camaba |
| POST | `/register` | Proses registrasi |
| POST | `/demo-login` | Demo akses cepat per role |
| GET | `/logout` | Logout session |

### Camaba

| Method | Route | Fungsi |
|---|---|---|
| GET | `/camaba/dashboard` | Dashboard status pengajuan |
| GET | `/camaba/pengajuan` | Form pengajuan KIP |
| POST | `/camaba/pengajuan` | Simpan draft / kirim pengajuan |
| GET | `/camaba/hasil` | Cek hasil & ranking SAW |

### Petugas KIP

| Method | Route | Fungsi |
|---|---|---|
| GET | `/petugas/dashboard` | Dashboard statistik |
| GET | `/petugas/pendaftaran` | Daftar pengajuan |
| GET | `/petugas/detail?id={id}` | Detail validasi berkas |
| POST | `/petugas/konfirmasi` | Konfirmasi pengajuan |
| POST | `/petugas/tolak` | Tolak pengajuan |
| GET | `/petugas/kriteria` | Kelola bobot kriteria |
| POST | `/petugas/kriteria` | Simpan bobot kriteria |
| GET | `/petugas/hasil-penilaian` | Input nilai & hitung SAW |
| POST | `/petugas/save-penilaian` | Simpan nilai C3/C4 |
| POST | `/petugas/hitung-saw` | Jalankan engine SAW |
| GET | `/petugas/laporan` | Laporan + cetak |
| GET | `/petugas/dokumen?id={id}` | Lihat file upload |

### Bimawa

| Method | Route | Fungsi |
|---|---|---|
| GET | `/bimawa/dashboard` | Monitoring seleksi |
| GET | `/bimawa/persetujuan` | Tabel hasil SAW |
| POST | `/bimawa/setujui` | Finalisasi persetujuan |

---

## 🔒 Keamanan

| Aspek | Implementasi |
|---|---|
| Password | Bcrypt via `password_hash()` / `password_verify()` |
| SQL Injection | PDO Prepared Statements (emulate prepares: off) |
| Session | `httponly`, `strict_mode`, `samesite=Lax` |
| RBAC | `AuthMiddleware` — guard per role |
| File Upload | Validasi ekstensi, MIME type (`finfo`), max 2MB |
| XSS | `htmlspecialchars()` pada semua output view |
| Direct Access | Document root hanya folder `public/` |

---

## 🎨 Mockup UI

Desain wireframe tersedia di folder **`INTEERFACE ANGGUN/`**:

| File | Halaman |
|---|---|
| `Login.png` | Halaman login + demo akses |
| `Registrasi CAMABA.png` | Form registrasi |
| `Dashboard CAMABA.png` | Dashboard camaba |
| `Input Pendaftaran KIP.png` | Form pengajuan |
| `Melihat Hasil Seleksi KIP.png` | Cek hasil ranking |
| `Dashboard Petugas KIP.png` | Dashboard petugas |
| `Validasi Data CAMABA.png` | Manajemen pendaftaran |
| `Kreteria & Bobot Penilaian.png` | Kriteria & bobot |
| `Proses Perhtungan KIP.png` | Hasil penilaian SAW |
| `Laporan Hasil Seleksi.png` | Laporan seleksi |
| `Dashboard BIMAWA.png` | Dashboard bimawa |
| `Persetujuan Hasil Seleksi.png` | Persetujuan Bimawa |

---

## 🔧 Troubleshooting

| Masalah | Solusi |
|---|---|
| Halaman 404 / route tidak jalan | Pastikan `use_query_router => true` di `config/app.php` |
| Database connection failed | Cek MAMP MySQL port `8889`, user/pass `root` |
| Upload gagal | `chmod 755 storage/uploads`, cek `upload_max_filesize` PHP |
| Karakter aneh (â€") | Database charset `utf8mb4`, jalankan `SET NAMES utf8mb4` |
| Hasil SAW kosong | Konfirmasi pengajuan dulu, lengkapi C1–C5, lalu Hitung SAW |
| Laporan kosong | Jalankan perhitungan SAW di menu Hasil Penilaian |

### Cek Kesehatan Sistem

```
http://localhost:8888/spk-kip-uigm/public/index.php?url=health
```

Response sukses:
```json
{"status":"ok","database":"connected"}
```

---

## 🚧 Pengembangan Lanjutan

- [ ] Export laporan ke PDF (mPDF / Dompdf)
- [ ] Halaman CRUD Subkriteria
- [ ] Notifikasi email status pengajuan
- [ ] API REST untuk integrasi mobile
- [ ] Aktifkan `mod_rewrite` Apache untuk URL bersih
- [ ] Unit test untuk `SawEngine`
- [ ] Docker containerization

---

## 👤 Kontributor

Dikembangkan sebagai proyek **Sistem Pendukung Keputusan Seleksi Penerima KIP Kuliah**  
**Universitas Indo Global Mandiri**

| | |
|---|---|
| **Repository** | [github.com/valdomuhammaddd/SISTEM-PENDUKUNG-SELEKSI-KIP-UIGM](https://github.com/valdomuhammaddd/SISTEM-PENDUKUNG-SELEKSI-KIP-UIGM) |
| **Institusi** | Universitas Indo Global Mandiri |
| **Metode SPK** | Simple Additive Weighting (SAW) |
| **Tahun Akademik** | 2024/2025 |

---

<div align="center">

**SPK KIP Kuliah** — *Keputusan Seleksi Beasiswa yang Objektif, Terukur, dan Terpercaya.*

</div>
