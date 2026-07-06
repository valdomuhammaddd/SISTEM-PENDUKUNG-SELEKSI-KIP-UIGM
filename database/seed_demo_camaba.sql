-- Demo akun Camaba untuk Demo Akses Cepat (password: password)
USE spk_kip_uigm;

INSERT INTO users (username, password, role) VALUES
('2024001', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'camaba')
ON DUPLICATE KEY UPDATE username = username;

SET @camaba_id = (SELECT id FROM users WHERE username = '2024001' LIMIT 1);

INSERT INTO camaba_profiles (
    user_id, nama_lengkap, nik, no_kk, tempat_lahir, tanggal_lahir,
    no_hp, email, alamat, asal_sekolah, tahun_lulus, program_studi, jalur_masuk
) VALUES (
    @camaba_id, 'Elsa', '3211012345678901', '3211012345678902', 'Palembang', '2006-03-15',
    '081234567890', 'elsa14@gmail.com', 'Jl. Jakabaring No. 1, Palembang', 'SMAN 1 Palembang', 2024,
    'Sistem Informasi', 'SNBP'
) ON DUPLICATE KEY UPDATE nama_lengkap = VALUES(nama_lengkap);
