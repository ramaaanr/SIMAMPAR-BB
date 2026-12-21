-- Migration 001: Fondasi (Fase 0) & Pemusnahan S9 (Fase 1)
-- Non-destructive migration: does not drop or delete existing data.

-- ============================================================
-- FASE 0: FONDASI
-- ============================================================

-- 1. Tambah peran_approval pada tabel user
ALTER TABLE `user`
    ADD COLUMN `peran_approval` ENUM('l1', 'l2') NULL DEFAULT NULL AFTER `level`;

-- 2. Tambah id_barang pada tabel perbaikan_aset (data lama dibiarkan NULL)
ALTER TABLE `perbaikan_aset`
    ADD COLUMN `id_barang` INT(11) NULL DEFAULT NULL AFTER `id`,
    ADD INDEX `idx_perbaikan_id_barang` (`id_barang`);

-- 3. Tambah deleted_at pada tabel barang untuk soft delete
ALTER TABLE `barang`
    ADD COLUMN `deleted_at` TIMESTAMP NULL DEFAULT NULL AFTER `is_seen`,
    ADD INDEX `idx_barang_deleted_at` (`deleted_at`);

-- ============================================================
-- FASE 1: S9 PEMUSNAHAN ASET
-- ============================================================

CREATE TABLE IF NOT EXISTS `pemusnahan` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `id_barang` INT(11) NOT NULL,
    `diajukan_oleh` INT(11) NOT NULL,
    `alasan` TEXT NOT NULL,
    `metode` VARCHAR(150) NOT NULL,
    `status` ENUM('diajukan', 'disetujui_l1', 'disetujui_l2', 'dimusnahkan', 'ditolak') NOT NULL DEFAULT 'diajukan',
    `nomor_keputusan` VARCHAR(100) NULL DEFAULT NULL,
    `nomor_ba` VARCHAR(100) NULL DEFAULT NULL,
    `tanggal_pemusnahan` DATE NULL DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_pemusnahan_nomor_keputusan` (`nomor_keputusan`),
    UNIQUE KEY `uq_pemusnahan_nomor_ba` (`nomor_ba`),
    KEY `idx_pemusnahan_barang` (`id_barang`),
    KEY `idx_pemusnahan_status` (`status`),
    CONSTRAINT `fk_pemusnahan_barang` FOREIGN KEY (`id_barang`) REFERENCES `barang` (`id`) ON UPDATE CASCADE,
    CONSTRAINT `fk_pemusnahan_user` FOREIGN KEY (`diajukan_oleh`) REFERENCES `user` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `pemusnahan_foto` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `id_pemusnahan` INT(11) NOT NULL,
    `path` VARCHAR(255) NOT NULL,
    `keterangan` VARCHAR(255) NULL DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_pemusnahan_foto_id` (`id_pemusnahan`),
    CONSTRAINT `fk_pemusnahan_foto_parent` FOREIGN KEY (`id_pemusnahan`) REFERENCES `pemusnahan` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `pemusnahan_approval` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `id_pemusnahan` INT(11) NOT NULL,
    `tingkat` TINYINT(1) NOT NULL COMMENT '1 = L1, 2 = L2',
    `id_user` INT(11) NOT NULL,
    `keputusan` ENUM('disetujui', 'ditolak') NOT NULL,
    `catatan` TEXT NULL DEFAULT NULL,
    `waktu` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_pemusnahan_tingkat` (`id_pemusnahan`, `tingkat`),
    KEY `idx_approval_user` (`id_user`),
    CONSTRAINT `fk_approval_pemusnahan` FOREIGN KEY (`id_pemusnahan`) REFERENCES `pemusnahan` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_approval_user` FOREIGN KEY (`id_user`) REFERENCES `user` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- ============================================================
-- FASE 2: S10 MAINTENANCE, CHECKLIST, INSPEKSI & REMINDER
-- ============================================================

CREATE TABLE IF NOT EXISTS `jadwal_maintenance` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `id_barang` INT(11) NOT NULL,
    `nama_kegiatan` VARCHAR(150) NOT NULL,
    `interval_hari` INT(11) NOT NULL,
    `tanggal_berikutnya` DATE NOT NULL,
    `penanggung_jawab` VARCHAR(100) NOT NULL,
    `aktif` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_jadwal_barang` (`id_barang`),
    KEY `idx_jadwal_berikutnya` (`tanggal_berikutnya`),
    CONSTRAINT `fk_jadwal_barang` FOREIGN KEY (`id_barang`) REFERENCES `barang` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `checklist_item` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `id_inventaris` INT(20) NOT NULL,
    `uraian` VARCHAR(255) NOT NULL,
    `aktif` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_checklist_inventaris` (`id_inventaris`),
    CONSTRAINT `fk_checklist_inventaris` FOREIGN KEY (`id_inventaris`) REFERENCES `inventaris` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `inspeksi` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `id_jadwal` INT(11) NOT NULL,
    `tanggal_jadwal` DATE NOT NULL,
    `tanggal_pelaksanaan` DATE NOT NULL,
    `id_petugas` INT(11) NOT NULL,
    `hasil` ENUM('baik', 'perlu_perbaikan', 'rusak') NOT NULL,
    `catatan` TEXT NULL DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_inspeksi_jadwal` (`id_jadwal`),
    KEY `idx_inspeksi_petugas` (`id_petugas`),
    CONSTRAINT `fk_inspeksi_jadwal` FOREIGN KEY (`id_jadwal`) REFERENCES `jadwal_maintenance` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_inspeksi_petugas` FOREIGN KEY (`id_petugas`) REFERENCES `user` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `inspeksi_detail` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `id_inspeksi` INT(11) NOT NULL,
    `uraian_item` VARCHAR(255) NOT NULL,
    `kondisi` ENUM('baik', 'perlu_perbaikan', 'rusak') NOT NULL,
    `catatan` TEXT NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_inspeksi_detail_parent` (`id_inspeksi`),
    CONSTRAINT `fk_inspeksi_detail_parent` FOREIGN KEY (`id_inspeksi`) REFERENCES `inspeksi` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `reminder_log` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `id_jadwal` INT(11) NOT NULL,
    `tanggal_jadwal` DATE NOT NULL,
    `jenis` ENUM('h7', 'h1', 'terlambat') NOT NULL,
    `user_id` INT(11) NOT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_reminder_jadwal_user` (`id_jadwal`, `tanggal_jadwal`, `jenis`, `user_id`),
    CONSTRAINT `fk_reminder_jadwal` FOREIGN KEY (`id_jadwal`) REFERENCES `jadwal_maintenance` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_reminder_user` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
