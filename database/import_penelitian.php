<?php

declare(strict_types=1);

/**
 * Phase 7B — Import data penelitian (CSV → DB)
 * CSV: database/data_penelitian.csv
 * Header: Nama,NIM,C1,C2,C3,C4,C5
 *
 * Akses via browser:
 *   http://localhost:8888/spk-kip-uigm/database/import_penelitian.php
 */

$config = require dirname(__DIR__) . '/config/database.php';
$csvPath = __DIR__ . '/data_penelitian.csv';
$logs = [];
$ran = false;

function log_line(array &$logs, string $type, string $message): void
{
    $logs[] = ['type' => $type, 'message' => $message];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['run_import'])) {
    $ran = true;

    if (!is_file($csvPath)) {
        log_line($logs, 'error', 'File tidak ditemukan: data_penelitian.csv');
    } else {
        try {
            $dsn = sprintf(
                'mysql:host=%s;port=%s;dbname=%s;charset=%s',
                $config['host'],
                $config['port'],
                $config['database'],
                $config['charset']
            );
            $pdo = new PDO($dsn, $config['username'], $config['password'], $config['options']);

            $kriteriaStmt = $pdo->query('SELECT id, kode FROM kriteria');
            $kriteriaMap = [];
            foreach ($kriteriaStmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
                $kriteriaMap[$row['kode']] = (int) $row['id'];
            }

            foreach (['C1', 'C2', 'C3', 'C4', 'C5'] as $kode) {
                if (!isset($kriteriaMap[$kode])) {
                    throw new RuntimeException("Kriteria {$kode} tidak ada di database.");
                }
            }

            $handle = fopen($csvPath, 'rb');
            if ($handle === false) {
                throw new RuntimeException('Gagal membuka CSV.');
            }

            $header = fgetcsv($handle);
            if ($header === false) {
                fclose($handle);
                throw new RuntimeException('CSV kosong.');
            }

            $header = array_map(static fn ($h) => trim((string) $h), $header);
            $expected = ['Nama', 'NIM', 'C1', 'C2', 'C3', 'C4', 'C5'];
            if ($header !== $expected) {
                fclose($handle);
                throw new RuntimeException(
                    'Header CSV tidak sesuai. Diharapkan: ' . implode(',', $expected)
                    . ' | Ditemukan: ' . implode(',', $header)
                );
            }

            $passwordHash = password_hash('password', PASSWORD_BCRYPT);
            $imported = 0;
            $skipped = 0;
            $rowNum = 1;

            $pdo->beginTransaction();

            try {
                while (($row = fgetcsv($handle)) !== false) {
                    $rowNum++;

                    if (count($row) < 7) {
                        continue;
                    }

                    $nama = trim((string) $row[0]);
                    $nim  = trim((string) $row[1]);
                    $c1   = (float) $row[2];
                    $c2   = (float) $row[3];
                    $c3   = (float) $row[4];
                    $c4   = (float) $row[5];
                    $c5   = (float) $row[6];

                    if ($nama === '' || $nim === '') {
                        log_line($logs, 'error', "Baris {$rowNum}: Nama/NIM kosong — dilewati.");
                        $skipped++;
                        continue;
                    }

                    $check = $pdo->prepare('SELECT id FROM users WHERE username = :u LIMIT 1');
                    $check->execute(['u' => $nim]);
                    if ($check->fetch()) {
                        log_line($logs, 'error', "Baris {$rowNum}: NIM {$nim} sudah ada — dilewati.");
                        $skipped++;
                        continue;
                    }

                    $stmtUser = $pdo->prepare(
                        'INSERT INTO users (username, password, role, is_active)
                         VALUES (:username, :password, :role, 1)'
                    );
                    $stmtUser->execute([
                        'username' => $nim,
                        'password' => $passwordHash,
                        'role'     => 'camaba',
                    ]);
                    $userId = (int) $pdo->lastInsertId();

                    $nik = sprintf('32%014d', $userId);
                    $stmtProfile = $pdo->prepare(
                        'INSERT INTO camaba_profiles (user_id, nama_lengkap, nik, email, program_studi)
                         VALUES (:user_id, :nama, :nik, :email, :prodi)'
                    );
                    $stmtProfile->execute([
                        'user_id' => $userId,
                        'nama'    => $nama,
                        'nik'     => $nik,
                        'email'   => strtolower($nim) . '@uigm.ac.id',
                        'prodi'   => 'KIP Kuliah 2025',
                    ]);

                    $noPengajuan = sprintf('KIP/2025/%03d', $imported + 1);
                    $stmtPengajuan = $pdo->prepare(
                        'INSERT INTO pengajuan_kip
                         (user_id, no_pengajuan, status, tanggal_daftar, tanggal_kirim)
                         VALUES (:user_id, :no_pengajuan, :status, NOW(), NOW())'
                    );
                    $stmtPengajuan->execute([
                        'user_id'      => $userId,
                        'no_pengajuan' => $noPengajuan,
                        'status'       => 'dikonfirmasi',
                    ]);
                    $pengajuanId = (int) $pdo->lastInsertId();

                    $stmtNilai = $pdo->prepare(
                        'INSERT INTO penilaian_alternatif
                         (pengajuan_id, kriteria_id, nilai_asli, nilai_konversi, diisi_oleh)
                         VALUES (:pengajuan_id, :kriteria_id, :nilai_asli, :nilai_konversi, :diisi_oleh)'
                    );

                    $scores = [
                        'C1' => ['nilai' => $c1, 'oleh' => 'camaba'],
                        'C2' => ['nilai' => $c2, 'oleh' => 'camaba'],
                        'C3' => ['nilai' => $c3, 'oleh' => 'petugas'],
                        'C4' => ['nilai' => $c4, 'oleh' => 'petugas'],
                        'C5' => ['nilai' => $c5, 'oleh' => 'camaba'],
                    ];

                    foreach ($scores as $kode => $meta) {
                        $stmtNilai->execute([
                            'pengajuan_id'   => $pengajuanId,
                            'kriteria_id'    => $kriteriaMap[$kode],
                            'nilai_asli'     => $meta['nilai'],
                            'nilai_konversi' => $meta['nilai'],
                            'diisi_oleh'     => $meta['oleh'],
                        ]);
                    }

                    $imported++;
                    log_line($logs, 'ok', "OK: {$nama} ({$nim}) — pengajuan #{$pengajuanId}");
                }

                $pdo->commit();
                log_line($logs, 'ok', "Selesai. Imported: {$imported}, Skipped: {$skipped}");
            } catch (Throwable $e) {
                $pdo->rollBack();
                throw $e;
            } finally {
                fclose($handle);
            }
        } catch (Throwable $e) {
            log_line($logs, 'error', 'Import gagal: ' . $e->getMessage());
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Import Data Penelitian</title>
    <style>
        body { font-family: Georgia, serif; background: #fafafa; color: #111; margin: 2rem; max-width: 720px; }
        h1 { font-size: 1.4rem; font-weight: 600; margin-bottom: 0.25rem; }
        p { color: #555; margin-top: 0; }
        button {
            background: #111; color: #fff; border: 0; padding: 0.7rem 1.2rem;
            cursor: pointer; font: inherit; margin: 1rem 0;
        }
        button:hover { background: #333; }
        .log { border: 1px solid #ccc; background: #fff; padding: 0.75rem 1rem; max-height: 420px; overflow: auto; }
        .ok { color: #1a1a1a; }
        .error { color: #8b0000; }
        code { background: #eee; padding: 0.1rem 0.3rem; }
    </style>
</head>
<body>
    <h1>Import Data Penelitian</h1>
    <p>Membaca <code>database/data_penelitian.csv</code> (Nama, NIM, C1–C5) ke database SPK.</p>

    <form method="POST">
        <button type="submit" name="run_import" value="1"
                onclick="return confirm('Jalankan import data penelitian?')">
            Run Data Import
        </button>
    </form>

    <?php if ($ran): ?>
        <div class="log">
            <?php foreach ($logs as $line): ?>
                <div class="<?= htmlspecialchars($line['type']) ?>">
                    <?= htmlspecialchars($line['message']) ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</body>
</html>
