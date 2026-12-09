CREATE DATABASE IF NOT EXISTS `turnamen_esports_db`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `turnamen_esports_db`;

CREATE TABLE IF NOT EXISTS `game` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `nama_game` VARCHAR(100) NOT NULL,
  `genre` VARCHAR(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `turnamen` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `id_game` INT(11) NOT NULL,
  `nama_turnamen` VARCHAR(150) NOT NULL,
  `tanggal_mulai` DATE NOT NULL,
  `hadiah_total` INT(11) NOT NULL,
  `status` VARCHAR(30) NOT NULL DEFAULT 'Pendaftaran',
  PRIMARY KEY (`id`),
  KEY `fk_turnamen_game` (`id_game`),
  CONSTRAINT `fk_turnamen_game` FOREIGN KEY (`id_game`) REFERENCES `game` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `tim` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `id_game` INT(11) NOT NULL,
  `nama_tim` VARCHAR(100) NOT NULL,
  `asal_kota` VARCHAR(100) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_tim_game` (`id_game`),
  CONSTRAINT `fk_tim_game` FOREIGN KEY (`id_game`) REFERENCES `game` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `pemain` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `id_tim` INT(11) NOT NULL,
  `nickname` VARCHAR(80) NOT NULL,
  `nama_asli` VARCHAR(100) NOT NULL,
  `role` VARCHAR(50) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_pemain_tim` (`id_tim`),
  CONSTRAINT `fk_pemain_tim` FOREIGN KEY (`id_tim`) REFERENCES `tim` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `pendaftaran` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `id_turnamen` INT(11) NOT NULL,
  `id_tim` INT(11) NOT NULL,
  `tanggal_daftar` DATE NOT NULL,
  `status_verifikasi` VARCHAR(30) NOT NULL DEFAULT 'Menunggu',
  PRIMARY KEY (`id`),
  KEY `fk_pendaftaran_turnamen` (`id_turnamen`),
  KEY `fk_pendaftaran_tim` (`id_tim`),
  CONSTRAINT `fk_pendaftaran_turnamen` FOREIGN KEY (`id_turnamen`) REFERENCES `turnamen` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_pendaftaran_tim` FOREIGN KEY (`id_tim`) REFERENCES `tim` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `pertandingan` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `id_turnamen` INT(11) NOT NULL,
  `id_tim_a` INT(11) NOT NULL,
  `id_tim_b` INT(11) NOT NULL,
  `jadwal` DATETIME NOT NULL,
  `skor_a` INT(11) NOT NULL DEFAULT 0,
  `skor_b` INT(11) NOT NULL DEFAULT 0,
  `status` VARCHAR(30) NOT NULL DEFAULT 'Terjadwal',
  PRIMARY KEY (`id`),
  KEY `fk_pertandingan_turnamen` (`id_turnamen`),
  KEY `fk_pertandingan_tim_a` (`id_tim_a`),
  KEY `fk_pertandingan_tim_b` (`id_tim_b`),
  CONSTRAINT `fk_pertandingan_turnamen` FOREIGN KEY (`id_turnamen`) REFERENCES `turnamen` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_pertandingan_tim_a` FOREIGN KEY (`id_tim_a`) REFERENCES `tim` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_pertandingan_tim_b` FOREIGN KEY (`id_tim_b`) REFERENCES `tim` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `game` (`id`, `nama_game`, `genre`) VALUES
(1, 'Valorant', 'Tactical FPS'),
(2, 'Mobile Legends: Bang Bang', 'MOBA'),
(3, 'Dota 2', 'MOBA'),
(4, 'PUBG Mobile', 'Battle Royale');

INSERT INTO `turnamen` (`id`, `id_game`, `nama_turnamen`, `tanggal_mulai`, `hadiah_total`, `status`) VALUES
(1, 1, 'Valorant Campus Masters 2026', '2026-12-15', 25000000, 'Berlangsung'),
(2, 2, 'MLBB Nusantara Cup Season 4', '2026-12-20', 50000000, 'Pendaftaran'),
(3, 3, 'Dota 2 Bandung Invitational', '2026-11-28', 15000000, 'Selesai');

INSERT INTO `tim` (`id`, `id_game`, `nama_tim`, `asal_kota`) VALUES
(1, 1, 'Garuda Phoenix', 'Bandung'),
(2, 1, 'Vanguard Eclipse', 'Jakarta'),
(3, 2, 'Nusantara Kings', 'Surabaya'),
(4, 2, 'Siliwangi Legion', 'Bandung');

INSERT INTO `pemain` (`id`, `id_tim`, `nickname`, `nama_asli`, `role`) VALUES
(1, 1, 'RazeID', 'Rafi Pratama', 'Duelist'),
(2, 1, 'SmokeKing', 'Dimas Saputra', 'Controller'),
(3, 2, 'ViperX', 'Nadia Putri', 'Sentinel'),
(4, 3, 'KuroBlade', 'Bagus Wijaya', 'Jungler'),
(5, 4, 'MaungZ', 'Fajar Nugraha', 'Gold Laner');

INSERT INTO `pendaftaran` (`id`, `id_turnamen`, `id_tim`, `tanggal_daftar`, `status_verifikasi`) VALUES
(1, 1, 1, '2026-12-01', 'Terverifikasi'),
(2, 1, 2, '2026-12-02', 'Terverifikasi'),
(3, 2, 3, '2026-12-05', 'Terverifikasi'),
(4, 2, 4, '2026-12-06', 'Menunggu');

INSERT INTO `pertandingan` (`id`, `id_turnamen`, `id_tim_a`, `id_tim_b`, `jadwal`, `skor_a`, `skor_b`, `status`) VALUES
(1, 1, 1, 2, '2026-12-15 19:00:00', 2, 1, 'Selesai'),
(2, 2, 3, 4, '2026-12-20 16:30:00', 0, 0, 'Terjadwal');
