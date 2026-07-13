-- Phase 7A: Jadwal Tes Tertulis & Wawancara
ALTER TABLE pengajuan_kip
    ADD COLUMN jadwal_tes DATETIME NULL AFTER catatan_tolak,
    ADD COLUMN lokasi_tes VARCHAR(255) NULL AFTER jadwal_tes;
