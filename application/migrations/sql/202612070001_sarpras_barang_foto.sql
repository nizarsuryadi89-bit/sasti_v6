-- Add an optional catalog photo path to master goods.
-- Run once after the Sarpras foundation migration has created sarpras_barang.
ALTER TABLE `sarpras_barang`
    ADD COLUMN `foto` VARCHAR(255) NULL AFTER `spesifikasi`;
