-- BISINDO Learning - Database Schema (Fixed & Complete)
-- NOTE: The progress table uses lesson_id as the FK to lessons.id
-- If you get "Unknown column p.lesson_id" error, re-import this SQL file
-- Versi: 2.0 | Diperbaiki: 2026

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";
SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS `bisindo_learning` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `bisindo_learning`;

-- --------------------------------------------------------
-- Tabel: users
-- --------------------------------------------------------
DROP TABLE IF EXISTS `progress`;
DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `id`           int(11)      NOT NULL AUTO_INCREMENT,
  `nama_lengkap` varchar(100) NOT NULL,
  `username`     varchar(50)  NOT NULL,
  `email`        varchar(100) NOT NULL,
  `password`     varchar(255) NOT NULL,
  `points`       int(11)      DEFAULT 0,
  `created_at`   timestamp    NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Tabel: lessons
-- --------------------------------------------------------
DROP TABLE IF EXISTS `lessons`;

CREATE TABLE `lessons` (
  `id`          int(11)      NOT NULL AUTO_INCREMENT,
  `type`        enum('letter','number','word','sentence') NOT NULL,
  `name`        varchar(50)  NOT NULL,
  `indonesian`  varchar(100) NOT NULL,
  `english`     varchar(100) DEFAULT '',
  `image`       varchar(255) DEFAULT NULL,
  `video`       varchar(255) DEFAULT NULL,
  `description` text         DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Tabel: progress
-- --------------------------------------------------------
CREATE TABLE `progress` (
  `id`          int(11)      NOT NULL AUTO_INCREMENT,
  `user_id`     int(11)      NOT NULL,
  `lesson_id`   int(11)      NOT NULL,
  `lesson_type` enum('letter','number','word','sentence') NOT NULL,
  `lesson_name` varchar(50)  NOT NULL,
  `completed_at` timestamp   NULL DEFAULT NULL,
  `score`       int(11)      DEFAULT 100,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_lesson` (`user_id`, `lesson_id`),
  KEY `user_id` (`user_id`),
  KEY `lesson_id` (`lesson_id`),
  CONSTRAINT `progress_user_fk` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Data: lessons (26 huruf + 10 angka + kata umum + kalimat)
-- --------------------------------------------------------
INSERT INTO `lessons` (`type`, `name`, `indonesian`, `english`, `image`, `video`, `description`) VALUES
-- Huruf
('letter','A','A','A','assets/images/letters/A.jpg',NULL,'Kepalkan tangan, jari telunjuk menunjuk ke atas'),
('letter','B','B','B','assets/images/letters/B.jpg',NULL,'Empat jari rapat dan tegak, ibu jari ditekuk ke dalam'),
('letter','C','C','C','assets/images/letters/C.jpg',NULL,'Tangan membentuk huruf C'),
('letter','D','D','D','assets/images/letters/D.jpg',NULL,'Telunjuk tegak, jari lain membentuk lingkaran'),
('letter','E','E','E','assets/images/letters/E.jpg',NULL,'Empat jari ditekuk ke bawah, ibu jari menyentuh jari tengah'),
('letter','F','F','F','assets/images/letters/F.jpg',NULL,'Ibu jari dan telunjuk membentuk lingkaran, jari lain tegak'),
('letter','G','G','G','assets/images/letters/G.jpg',NULL,'Telunjuk dan ibu jari menunjuk ke samping'),
('letter','H','H','H','assets/images/letters/H.jpg',NULL,'Telunjuk dan jari tengah horizontal'),
('letter','I','I','I','assets/images/letters/I.jpg',NULL,'Kelingking tegak, jari lain mengepal'),
('letter','J','J','J','assets/images/letters/J.jpg',NULL,'Kelingking tegak lalu digoyangkan membentuk huruf J'),
('letter','K','K','K','assets/images/letters/K.jpg',NULL,'Telunjuk tegak, jari tengah miring, ibu jari di tengah'),
('letter','L','L','L','assets/images/letters/L.jpg',NULL,'Telunjuk tegak, ibu jari horizontal membentuk L'),
('letter','M','M','M','assets/images/letters/M.jpg',NULL,'Tiga jari di atas ibu jari'),
('letter','N','N','N','assets/images/letters/N.jpg',NULL,'Dua jari di atas ibu jari'),
('letter','O','O','O','assets/images/letters/O.jpg',NULL,'Semua jari membentuk lingkaran O'),
('letter','P','P','P','assets/images/letters/P.jpg',NULL,'Seperti K namun tangan menghadap ke bawah'),
('letter','Q','Q','Q','assets/images/letters/Q.jpg',NULL,'Seperti G namun tangan menghadap ke bawah'),
('letter','R','R','R','assets/images/letters/R.jpg',NULL,'Telunjuk dan jari tengah bersilang'),
('letter','S','S','S','assets/images/letters/S.jpg',NULL,'Kepalan tangan dengan ibu jari di depan jari'),
('letter','T','T','T','assets/images/letters/T.jpg',NULL,'Ibu jari diantara telunjuk dan jari tengah'),
('letter','U','U','U','assets/images/letters/U.jpg',NULL,'Telunjuk dan jari tengah rapat dan tegak'),
('letter','V','V','V','assets/images/letters/V.jpg',NULL,'Telunjuk dan jari tengah membentuk V'),
('letter','W','W','W','assets/images/letters/W.jpg',NULL,'Tiga jari tegak dan terbuka'),
('letter','X','X','X','assets/images/letters/X.jpg',NULL,'Telunjuk ditekuk seperti kait'),
('letter','Y','Y','Y','assets/images/letters/Y.jpg',NULL,'Ibu jari dan kelingking tegak, jari lain mengepal'),
('letter','Z','Z','Z','assets/images/letters/Z.jpg',NULL,'Telunjuk menggambar huruf Z di udara'),
-- Angka
('number','0','Nol','Zero','assets/images/numbers/0.jpg',NULL,'Semua jari membentuk lingkaran'),
('number','1','Satu','One','assets/images/numbers/1.jpg',NULL,'Telunjuk tegak'),
('number','2','Dua','Two','assets/images/numbers/2.jpg',NULL,'Telunjuk dan jari tengah tegak'),
('number','3','Tiga','Three','assets/images/numbers/3.jpg',NULL,'Ibu jari, telunjuk, jari tengah tegak'),
('number','4','Empat','Four','assets/images/numbers/4.jpg',NULL,'Empat jari tegak, ibu jari mengepal'),
('number','5','Lima','Five','assets/images/numbers/5.jpg',NULL,'Semua jari terbuka'),
('number','6','Enam','Six','assets/images/numbers/6.jpg',NULL,'Ibu jari dan kelingking bersentuhan'),
('number','7','Tujuh','Seven','assets/images/numbers/7.jpg',NULL,'Ibu jari dan jari manis bersentuhan'),
('number','8','Delapan','Eight','assets/images/numbers/8.jpg',NULL,'Ibu jari dan jari tengah bersentuhan'),
('number','9','Sembilan','Nine','assets/images/numbers/9.jpg',NULL,'Ibu jari dan telunjuk membentuk lingkaran kecil'),
-- Kata Umum
('word','halo','Halo','Hello','assets/images/words/halo.jpg',NULL,'Telapak tangan terbuka melambaikan tangan'),
('word','terima kasih','Terima Kasih','Thank You','assets/images/words/terimakasih.jpg',NULL,'Tangan ke dada lalu maju ke depan'),
('word','tolong','Tolong','Please/Help','assets/images/words/tolong.jpg',NULL,'Kepalan tangan memutar di dada'),
('word','maaf','Maaf','Sorry','assets/images/words/maaf.jpg',NULL,'Kepalan tangan memutar di dada kiri'),
('word','ya','Ya','Yes','assets/images/words/ya.jpg',NULL,'Kepalan tangan mengangguk ke bawah'),
('word','tidak','Tidak','No','assets/images/words/tidak.jpg',NULL,'Telunjuk digoyang ke kanan dan kiri'),
('word','makan','Makan','Eat','assets/images/words/makan.jpg','assets/videos/makan.mp4','Gerakan membawa makanan ke mulut'),
('word','minum','Minum','Drink','assets/images/words/minum.jpg','assets/videos/minum.mp4','Gerakan memegang gelas ke mulut'),
('word','saya','Saya','I/Me','assets/images/words/saya.jpg',NULL,'Telunjuk menunjuk ke diri sendiri'),
('word','kamu','Kamu','You','assets/images/words/kamu.jpg',NULL,'Telunjuk menunjuk ke lawan bicara'),
('word','sekolah','Sekolah','School','assets/images/words/sekolah.jpg',NULL,'Kedua telapak tangan berputar ke atas'),
('word','rumah','Rumah','House','assets/images/words/rumah.jpg',NULL,'Kedua tangan membentuk atap rumah'),
-- Kalimat
('sentence','apa kabar','Apa Kabar?','How Are You?','assets/images/sentences/apakabar.jpg',NULL,'Gabungan isyarat bertanya dan kondisi'),
('sentence','nama saya','Nama Saya ...','My Name Is ...','assets/images/sentences/namasaya.jpg',NULL,'Isyarat nama lalu menunjuk diri sendiri'),
('sentence','saya tidak mengerti','Saya Tidak Mengerti','I Don\'t Understand','assets/images/sentences/tidakmengerti.jpg',NULL,'Isyarat saya + tidak + mengerti'),
('sentence','tolong bicara pelan','Tolong Bicara Pelan','Please Speak Slowly','assets/images/sentences/bicarapelan.jpg',NULL,'Isyarat tolong + bicara + pelan');

COMMIT;
