/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19  Distrib 10.11.16-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: db_pacific_jaya
-- ------------------------------------------------------
-- Server version	10.11.16-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Current Database: `db_pacific_jaya`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `db_pacific_jaya` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;

USE `db_pacific_jaya`;

--
-- Table structure for table `barang`
--

DROP TABLE IF EXISTS `barang`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `barang` (
  `kode_barang` varchar(20) NOT NULL,
  `nama_barang` varchar(150) NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `satuan` enum('sak','btg','dus','rol','klg','pcs','lbr','kg','meter') NOT NULL,
  `harga_modal` decimal(12,2) NOT NULL DEFAULT 0.00,
  `harga_jual` decimal(12,2) NOT NULL DEFAULT 0.00,
  `stok` int(11) NOT NULL DEFAULT 0,
  `stok_minimum` int(11) NOT NULL DEFAULT 5,
  `tanggal_update_harga` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`kode_barang`),
  KEY `idx_barang_nama` (`nama_barang`),
  CONSTRAINT `chk_barang_harga_modal` CHECK (`harga_modal` >= 0),
  CONSTRAINT `chk_barang_harga_jual` CHECK (`harga_jual` >= 0),
  CONSTRAINT `chk_barang_stok` CHECK (`stok` >= 0),
  CONSTRAINT `chk_barang_stok_min` CHECK (`stok_minimum` >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `barang`
--

LOCK TABLES `barang` WRITE;
/*!40000 ALTER TABLE `barang` DISABLE KEYS */;
INSERT INTO `barang` VALUES
('00000124','Siku 40x40x1.8mm BGS','Besi & Logam','btg',95000.00,110000.00,5,10,'2026-10-01 09:00:00'),
('00000125','Siku 40x40x1.8mm JW','Besi & Logam','btg',67000.00,85000.00,9,10,'2026-10-01 09:00:00'),
('00001327','Silinder Kunci Martello','Kunci & Aksesoris','pcs',30000.00,40000.00,22,5,'2026-10-01 09:00:00'),
('00002001','Cat Yoko Kayu & Besi SW','Cat & Pelapis','klg',69000.00,85000.00,122,15,'2026-10-01 09:00:00'),
('00002002','Keramik Digiuno FT 25x25','Keramik & Lantai','dus',55000.00,68000.00,90,20,'2026-10-01 09:00:00'),
('00002003','Lisplang 2x3m Motif','Atap & Plafon','lbr',32000.00,40000.00,50,15,'2026-10-01 09:00:00');
/*!40000 ALTER TABLE `barang` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER trg_barang_update_harga
BEFORE UPDATE ON barang
FOR EACH ROW
BEGIN
    IF NEW.harga_modal <> OLD.harga_modal OR NEW.harga_jual <> OLD.harga_jual THEN
        SET NEW.tanggal_update_harga = NOW();
    END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `detail_koreksi`
--

DROP TABLE IF EXISTS `detail_koreksi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `detail_koreksi` (
  `id_detail_koreksi` int(11) NOT NULL AUTO_INCREMENT,
  `id_koreksi` int(11) NOT NULL,
  `kode_barang` varchar(20) NOT NULL,
  `stok_sistem` int(11) NOT NULL,
  `stok_fisik` int(11) NOT NULL,
  `selisih` int(11) NOT NULL DEFAULT 0,
  `alasan_koreksi` varchar(150) NOT NULL,
  PRIMARY KEY (`id_detail_koreksi`),
  KEY `fk_detail_koreksi_header` (`id_koreksi`),
  KEY `fk_detail_koreksi_barang` (`kode_barang`),
  CONSTRAINT `fk_detail_koreksi_barang` FOREIGN KEY (`kode_barang`) REFERENCES `barang` (`kode_barang`) ON UPDATE CASCADE,
  CONSTRAINT `fk_detail_koreksi_header` FOREIGN KEY (`id_koreksi`) REFERENCES `koreksi` (`id_koreksi`) ON UPDATE CASCADE,
  CONSTRAINT `chk_detail_koreksi_sistem` CHECK (`stok_sistem` >= 0),
  CONSTRAINT `chk_detail_koreksi_fisik` CHECK (`stok_fisik` >= 0)
) ENGINE=InnoDB AUTO_INCREMENT=58 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `detail_koreksi`
--

LOCK TABLES `detail_koreksi` WRITE;
/*!40000 ALTER TABLE `detail_koreksi` DISABLE KEYS */;
INSERT INTO `detail_koreksi` VALUES
(1,1,'00001327',23,22,-1,'1 unit kemasan rusak saat penataan rak');
/*!40000 ALTER TABLE `detail_koreksi` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER trg_detail_koreksi_before_insert
BEFORE INSERT ON detail_koreksi
FOR EACH ROW
BEGIN
    SET NEW.selisih = NEW.stok_fisik - NEW.stok_sistem;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER trg_detail_koreksi_after_insert
AFTER INSERT ON detail_koreksi
FOR EACH ROW
BEGIN
    UPDATE barang
    SET stok = NEW.stok_fisik
    WHERE kode_barang = NEW.kode_barang;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `detail_nota`
--

DROP TABLE IF EXISTS `detail_nota`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `detail_nota` (
  `id_detail_nota` int(11) NOT NULL AUTO_INCREMENT,
  `id_nota` int(11) NOT NULL,
  `kode_barang` varchar(20) NOT NULL,
  `jumlah_jual` int(11) NOT NULL,
  `harga_jual_satuan` decimal(12,2) NOT NULL,
  `subtotal` decimal(14,2) NOT NULL DEFAULT 0.00,
  PRIMARY KEY (`id_detail_nota`),
  KEY `fk_detail_nota_header` (`id_nota`),
  KEY `fk_detail_nota_barang` (`kode_barang`),
  CONSTRAINT `fk_detail_nota_barang` FOREIGN KEY (`kode_barang`) REFERENCES `barang` (`kode_barang`) ON UPDATE CASCADE,
  CONSTRAINT `fk_detail_nota_header` FOREIGN KEY (`id_nota`) REFERENCES `nota` (`id_nota`) ON UPDATE CASCADE,
  CONSTRAINT `chk_detail_nota_qty` CHECK (`jumlah_jual` > 0),
  CONSTRAINT `chk_detail_nota_harga` CHECK (`harga_jual_satuan` >= 0)
) ENGINE=InnoDB AUTO_INCREMENT=59 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `detail_nota`
--

LOCK TABLES `detail_nota` WRITE;
/*!40000 ALTER TABLE `detail_nota` DISABLE KEYS */;
INSERT INTO `detail_nota` VALUES
(1,1,'00000124',2,110000.00,220000.00),
(2,2,'00002002',10,68000.00,680000.00);
/*!40000 ALTER TABLE `detail_nota` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER trg_detail_nota_before_insert
BEFORE INSERT ON detail_nota
FOR EACH ROW
BEGIN
    DECLARE v_stok_tersedia INT;

    SELECT stok INTO v_stok_tersedia
    FROM barang
    WHERE kode_barang = NEW.kode_barang;

    IF v_stok_tersedia < NEW.jumlah_jual THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Transaksi ditolak: Stok barang tidak mencukupi!';
    END IF;

    SET NEW.subtotal = NEW.jumlah_jual * NEW.harga_jual_satuan;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER trg_detail_nota_after_insert
AFTER INSERT ON detail_nota
FOR EACH ROW
BEGIN
    UPDATE barang
    SET stok = stok - NEW.jumlah_jual
    WHERE kode_barang = NEW.kode_barang;

    UPDATE nota
    SET total_nota = (
        SELECT COALESCE(SUM(subtotal), 0)
        FROM detail_nota
        WHERE id_nota = NEW.id_nota
    )
    WHERE id_nota = NEW.id_nota;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `detail_penerimaan`
--

DROP TABLE IF EXISTS `detail_penerimaan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `detail_penerimaan` (
  `id_detail_penerimaan` int(11) NOT NULL AUTO_INCREMENT,
  `id_penerimaan` int(11) NOT NULL,
  `kode_barang` varchar(20) NOT NULL,
  `jumlah_diterima` int(11) NOT NULL,
  `kondisi_barang` varchar(100) NOT NULL DEFAULT 'Baik',
  PRIMARY KEY (`id_detail_penerimaan`),
  KEY `fk_detail_terima_header` (`id_penerimaan`),
  KEY `fk_detail_terima_barang` (`kode_barang`),
  CONSTRAINT `fk_detail_terima_barang` FOREIGN KEY (`kode_barang`) REFERENCES `barang` (`kode_barang`) ON UPDATE CASCADE,
  CONSTRAINT `fk_detail_terima_header` FOREIGN KEY (`id_penerimaan`) REFERENCES `penerimaan` (`id_penerimaan`) ON UPDATE CASCADE,
  CONSTRAINT `chk_detail_terima_qty` CHECK (`jumlah_diterima` >= 0)
) ENGINE=InnoDB AUTO_INCREMENT=58 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `detail_penerimaan`
--

LOCK TABLES `detail_penerimaan` WRITE;
/*!40000 ALTER TABLE `detail_penerimaan` DISABLE KEYS */;
INSERT INTO `detail_penerimaan` VALUES
(1,1,'00002001',50,'Baik');
/*!40000 ALTER TABLE `detail_penerimaan` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER trg_detail_penerimaan_after_insert
AFTER INSERT ON detail_penerimaan
FOR EACH ROW
BEGIN
    UPDATE barang
    SET stok = stok + NEW.jumlah_diterima
    WHERE kode_barang = NEW.kode_barang;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `detail_po`
--

DROP TABLE IF EXISTS `detail_po`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `detail_po` (
  `id_detail_po` int(11) NOT NULL AUTO_INCREMENT,
  `id_po` int(11) NOT NULL,
  `kode_barang` varchar(20) NOT NULL,
  `jumlah_pesan` int(11) NOT NULL,
  `harga_beli_satuan` decimal(12,2) NOT NULL,
  `subtotal` decimal(14,2) NOT NULL DEFAULT 0.00,
  PRIMARY KEY (`id_detail_po`),
  KEY `fk_detail_po_header` (`id_po`),
  KEY `fk_detail_po_barang` (`kode_barang`),
  CONSTRAINT `fk_detail_po_barang` FOREIGN KEY (`kode_barang`) REFERENCES `barang` (`kode_barang`) ON UPDATE CASCADE,
  CONSTRAINT `fk_detail_po_header` FOREIGN KEY (`id_po`) REFERENCES `po` (`id_po`) ON UPDATE CASCADE,
  CONSTRAINT `chk_detail_po_qty` CHECK (`jumlah_pesan` > 0),
  CONSTRAINT `chk_detail_po_harga` CHECK (`harga_beli_satuan` >= 0)
) ENGINE=InnoDB AUTO_INCREMENT=60 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `detail_po`
--

LOCK TABLES `detail_po` WRITE;
/*!40000 ALTER TABLE `detail_po` DISABLE KEYS */;
INSERT INTO `detail_po` VALUES
(1,1,'00002001',100,69000.00,6900000.00),
(2,2,'00002002',400,55000.00,22000000.00);
/*!40000 ALTER TABLE `detail_po` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER trg_detail_po_before_insert
BEFORE INSERT ON detail_po
FOR EACH ROW
BEGIN
    SET NEW.subtotal = NEW.jumlah_pesan * NEW.harga_beli_satuan;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER trg_detail_po_after_insert
AFTER INSERT ON detail_po
FOR EACH ROW
BEGIN
    DECLARE v_total DECIMAL(14,2);

    SELECT COALESCE(SUM(subtotal), 0) INTO v_total
    FROM detail_po
    WHERE id_po = NEW.id_po;

    UPDATE po
    SET total_po = v_total,
        status_po = CASE
            WHEN v_total > 20000000 THEN 'Menunggu Persetujuan'
            ELSE 'Dipesan'
        END
    WHERE id_po = NEW.id_po
      AND status_po IN ('Dipesan', 'Menunggu Persetujuan');
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `koreksi`
--

DROP TABLE IF EXISTS `koreksi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `koreksi` (
  `id_koreksi` int(11) NOT NULL AUTO_INCREMENT,
  `nomor_koreksi` varchar(30) NOT NULL,
  `tanggal_koreksi` datetime NOT NULL,
  `keterangan` text DEFAULT NULL,
  `id_pengguna` int(11) NOT NULL,
  PRIMARY KEY (`id_koreksi`),
  UNIQUE KEY `nomor_koreksi` (`nomor_koreksi`),
  KEY `fk_koreksi_pengguna` (`id_pengguna`),
  KEY `idx_koreksi_tanggal` (`tanggal_koreksi`),
  CONSTRAINT `fk_koreksi_pengguna` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `koreksi`
--

LOCK TABLES `koreksi` WRITE;
/*!40000 ALTER TABLE `koreksi` DISABLE KEYS */;
INSERT INTO `koreksi` VALUES
(1,'KR-202612-001','2026-12-10 13:00:00','Penyesuaian selisih fisik rak kunci mingguan',3);
/*!40000 ALTER TABLE `koreksi` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `nota`
--

DROP TABLE IF EXISTS `nota`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `nota` (
  `id_nota` int(11) NOT NULL AUTO_INCREMENT,
  `nomor_nota` varchar(30) NOT NULL,
  `tanggal_nota` datetime NOT NULL,
  `nama_pelanggan` varchar(100) DEFAULT NULL,
  `metode_kirim` enum('Ambil di Toko','Diantar Kurir') NOT NULL DEFAULT 'Ambil di Toko',
  `alamat_kirim` text DEFAULT NULL,
  `total_nota` decimal(14,2) NOT NULL DEFAULT 0.00,
  `id_pengguna` int(11) NOT NULL,
  PRIMARY KEY (`id_nota`),
  UNIQUE KEY `nomor_nota` (`nomor_nota`),
  KEY `fk_nota_pengguna` (`id_pengguna`),
  KEY `idx_nota_tanggal` (`tanggal_nota`),
  KEY `idx_nota_metode` (`metode_kirim`),
  CONSTRAINT `fk_nota_pengguna` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`) ON UPDATE CASCADE,
  CONSTRAINT `chk_nota_alamat_kurir` CHECK (`metode_kirim` = 'Ambil di Toko' or `alamat_kirim` is not null and trim(`alamat_kirim`) <> '')
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `nota`
--

LOCK TABLES `nota` WRITE;
/*!40000 ALTER TABLE `nota` DISABLE KEYS */;
INSERT INTO `nota` VALUES
(1,'NT-202612-001','2026-12-10 11:00:00','Pelanggan Demo 01','Ambil di Toko',NULL,220000.00,4),
(2,'NT-202612-002','2026-12-10 11:45:00','Pelanggan Proyek Demo','Diantar Kurir','Jl. Contoh Pengiriman No. 10, Aceh Utara',680000.00,4);
/*!40000 ALTER TABLE `nota` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `penerimaan`
--

DROP TABLE IF EXISTS `penerimaan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `penerimaan` (
  `id_penerimaan` int(11) NOT NULL AUTO_INCREMENT,
  `no_surat_jalan` varchar(50) NOT NULL,
  `id_po` int(11) NOT NULL,
  `tanggal_terima` datetime NOT NULL,
  `catatan` text DEFAULT NULL,
  `id_pengguna` int(11) NOT NULL,
  PRIMARY KEY (`id_penerimaan`),
  KEY `fk_penerimaan_po` (`id_po`),
  KEY `fk_penerimaan_pengguna` (`id_pengguna`),
  KEY `idx_penerimaan_tanggal` (`tanggal_terima`),
  CONSTRAINT `fk_penerimaan_pengguna` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`) ON UPDATE CASCADE,
  CONSTRAINT `fk_penerimaan_po` FOREIGN KEY (`id_po`) REFERENCES `po` (`id_po`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `penerimaan`
--

LOCK TABLES `penerimaan` WRITE;
/*!40000 ALTER TABLE `penerimaan` DISABLE KEYS */;
INSERT INTO `penerimaan` VALUES
(1,'SJ-AVN-8891',1,'2026-12-10 10:15:00','Pengiriman tahap pertama dari PT. Tirtakencana Tatawarna',3);
/*!40000 ALTER TABLE `penerimaan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pengguna`
--

DROP TABLE IF EXISTS `pengguna`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pengguna` (
  `id_pengguna` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `peran` enum('owner','admin','kasir','gudang') NOT NULL,
  `status_aktif` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id_pengguna`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pengguna`
--

LOCK TABLES `pengguna` WRITE;
/*!40000 ALTER TABLE `pengguna` DISABLE KEYS */;
INSERT INTO `pengguna` VALUES
(1,'Owner Toko','owner','$argon2id$v=19$m=65536,t=4,p=1$MTJsN1hGL0thaE9vTWRaSQ$pz82Isx1GlR7U3aZyE2bHNeH3FaXdqp9Lqor4i8Tx5k','owner',1),
(2,'Admin Pengadaan','admin','$argon2id$v=19$m=65536,t=4,p=1$dXYxUktoWVQ2NkZYWjNMLg$Xr5L5n9Ea+AZYyCj4HaUakfO/QyfbT9+5gxY+4QDoSs','admin',1),
(3,'Petugas Gudang','gudang','$argon2id$v=19$m=65536,t=4,p=1$MHZtdGlKUGwzMUltM0E5cA$cVLmDM7Y6m7ETMS853ytLDEYEP5qLLKT51/45vdL37I','gudang',1),
(4,'Kasir 1','kasir','$argon2id$v=19$m=65536,t=4,p=1$TEdGSUViOFQvL3psL2dTUg$Rxr6ih7/F9fCtdLdZ2eSjGN5z1vHhpanWs2F+XjBvk0','kasir',1);
/*!40000 ALTER TABLE `pengguna` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `po`
--

DROP TABLE IF EXISTS `po`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `po` (
  `id_po` int(11) NOT NULL AUTO_INCREMENT,
  `nomor_po` varchar(30) NOT NULL,
  `tanggal_po` date NOT NULL,
  `id_supplier` int(11) NOT NULL,
  `id_pengguna` int(11) NOT NULL,
  `total_po` decimal(14,2) NOT NULL DEFAULT 0.00,
  `status_po` enum('Menunggu Persetujuan','Disetujui','Ditolak','Dipesan','Selesai') NOT NULL DEFAULT 'Dipesan',
  PRIMARY KEY (`id_po`),
  UNIQUE KEY `nomor_po` (`nomor_po`),
  KEY `fk_po_supplier` (`id_supplier`),
  KEY `fk_po_pengguna` (`id_pengguna`),
  KEY `idx_po_tanggal` (`tanggal_po`),
  KEY `idx_po_status` (`status_po`),
  CONSTRAINT `fk_po_pengguna` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`) ON UPDATE CASCADE,
  CONSTRAINT `fk_po_supplier` FOREIGN KEY (`id_supplier`) REFERENCES `supplier` (`id_supplier`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=33 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `po`
--

LOCK TABLES `po` WRITE;
/*!40000 ALTER TABLE `po` DISABLE KEYS */;
INSERT INTO `po` VALUES
(1,'PO-202612-001','2026-12-08',1,2,6900000.00,'Dipesan'),
(2,'PO-202612-002','2026-12-09',2,2,22000000.00,'Disetujui');
/*!40000 ALTER TABLE `po` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `supplier`
--

DROP TABLE IF EXISTS `supplier`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `supplier` (
  `id_supplier` int(11) NOT NULL AUTO_INCREMENT,
  `nama_supplier` varchar(100) NOT NULL,
  `alamat` text DEFAULT NULL,
  `lead_time_hari` int(11) NOT NULL DEFAULT 3,
  PRIMARY KEY (`id_supplier`),
  CONSTRAINT `chk_supplier_lead_time` CHECK (`lead_time_hari` >= 0)
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `supplier`
--

LOCK TABLES `supplier` WRITE;
/*!40000 ALTER TABLE `supplier` DISABLE KEYS */;
INSERT INTO `supplier` VALUES
(1,'PT. Tirtakencana Tatawarna (Avian)','Lhokseumawe',2),
(2,'PT. Catur Sentosa Adiprana','Medan',4),
(3,'Supplier Umum','Aceh Utara',1);
/*!40000 ALTER TABLE `supplier` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `telepon_supplier`
--

DROP TABLE IF EXISTS `telepon_supplier`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `telepon_supplier` (
  `id_telepon` int(11) NOT NULL AUTO_INCREMENT,
  `id_supplier` int(11) NOT NULL,
  `no_telepon` varchar(20) NOT NULL,
  `keterangan` varchar(50) DEFAULT 'Utama',
  PRIMARY KEY (`id_telepon`),
  UNIQUE KEY `uk_supplier_telp` (`id_supplier`,`no_telepon`),
  CONSTRAINT `fk_telp_supplier` FOREIGN KEY (`id_supplier`) REFERENCES `supplier` (`id_supplier`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=59 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `telepon_supplier`
--

LOCK TABLES `telepon_supplier` WRITE;
/*!40000 ALTER TABLE `telepon_supplier` DISABLE KEYS */;
INSERT INTO `telepon_supplier` VALUES
(1,1,'0000-0000-0001','Kantor Cabang (Contoh)'),
(2,1,'0800-0000-0002','Sales Area (Contoh)'),
(3,2,'0000-0000-0003','Kantor Pusat (Contoh)'),
(4,3,'0800-0000-0004','Kontak Gudang (Contoh)');
/*!40000 ALTER TABLE `telepon_supplier` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Temporary table structure for view `v_analisis_fast_slow_moving`
--

DROP TABLE IF EXISTS `v_analisis_fast_slow_moving`;
/*!50001 DROP VIEW IF EXISTS `v_analisis_fast_slow_moving`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8mb4;
/*!50001 CREATE VIEW `v_analisis_fast_slow_moving` AS SELECT
 1 AS `kode_barang`,
  1 AS `nama_barang`,
  1 AS `kategori`,
  1 AS `satuan`,
  1 AS `stok_tersedia`,
  1 AS `total_terjual`,
  1 AS `status_pergerakan` */;
SET character_set_client = @saved_cs_client;

--
-- Temporary table structure for view `v_daftar_pengantaran_kurir`
--

DROP TABLE IF EXISTS `v_daftar_pengantaran_kurir`;
/*!50001 DROP VIEW IF EXISTS `v_daftar_pengantaran_kurir`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8mb4;
/*!50001 CREATE VIEW `v_daftar_pengantaran_kurir` AS SELECT
 1 AS `nomor_nota`,
  1 AS `tanggal_nota`,
  1 AS `nama_pelanggan`,
  1 AS `alamat_kirim`,
  1 AS `total_nota`,
  1 AS `kasir` */;
SET character_set_client = @saved_cs_client;

--
-- Temporary table structure for view `v_laporan_mutasi_stok`
--

DROP TABLE IF EXISTS `v_laporan_mutasi_stok`;
/*!50001 DROP VIEW IF EXISTS `v_laporan_mutasi_stok`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8mb4;
/*!50001 CREATE VIEW `v_laporan_mutasi_stok` AS SELECT
 1 AS `tanggal`,
  1 AS `no_referensi`,
  1 AS `jenis_mutasi`,
  1 AS `kode_barang`,
  1 AS `nama_barang`,
  1 AS `perubahan_stok`,
  1 AS `petugas` */;
SET character_set_client = @saved_cs_client;

--
-- Temporary table structure for view `v_peringatan_stok_minimum`
--

DROP TABLE IF EXISTS `v_peringatan_stok_minimum`;
/*!50001 DROP VIEW IF EXISTS `v_peringatan_stok_minimum`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8mb4;
/*!50001 CREATE VIEW `v_peringatan_stok_minimum` AS SELECT
 1 AS `kode_barang`,
  1 AS `nama_barang`,
  1 AS `kategori`,
  1 AS `satuan`,
  1 AS `stok`,
  1 AS `stok_minimum`,
  1 AS `kekurangan_stok` */;
SET character_set_client = @saved_cs_client;

--
-- Temporary table structure for view `v_po_butuh_persetujuan`
--

DROP TABLE IF EXISTS `v_po_butuh_persetujuan`;
/*!50001 DROP VIEW IF EXISTS `v_po_butuh_persetujuan`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8mb4;
/*!50001 CREATE VIEW `v_po_butuh_persetujuan` AS SELECT
 1 AS `nomor_po`,
  1 AS `tanggal_po`,
  1 AS `nama_supplier`,
  1 AS `dibuat_oleh`,
  1 AS `total_po`,
  1 AS `status_po` */;
SET character_set_client = @saved_cs_client;

--
-- Dumping events for database 'db_pacific_jaya'
--

--
-- Dumping routines for database 'db_pacific_jaya'
--

--
-- Current Database: `db_pacific_jaya`
--

USE `db_pacific_jaya`;

--
-- Final view structure for view `v_analisis_fast_slow_moving`
--

/*!50001 DROP VIEW IF EXISTS `v_analisis_fast_slow_moving`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`root`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `v_analisis_fast_slow_moving` AS select `b`.`kode_barang` AS `kode_barang`,`b`.`nama_barang` AS `nama_barang`,`b`.`kategori` AS `kategori`,`b`.`satuan` AS `satuan`,`b`.`stok` AS `stok_tersedia`,coalesce(sum(`dn`.`jumlah_jual`),0) AS `total_terjual`,case when coalesce(sum(`dn`.`jumlah_jual`),0) >= 10 then 'Fast Moving' when coalesce(sum(`dn`.`jumlah_jual`),0) between 1 and 9 then 'Medium Moving' else 'Slow Moving' end AS `status_pergerakan` from (`barang` `b` left join `detail_nota` `dn` on(`b`.`kode_barang` = `dn`.`kode_barang`)) group by `b`.`kode_barang`,`b`.`nama_barang`,`b`.`kategori`,`b`.`satuan`,`b`.`stok` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `v_daftar_pengantaran_kurir`
--

/*!50001 DROP VIEW IF EXISTS `v_daftar_pengantaran_kurir`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`root`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `v_daftar_pengantaran_kurir` AS select `n`.`nomor_nota` AS `nomor_nota`,`n`.`tanggal_nota` AS `tanggal_nota`,`n`.`nama_pelanggan` AS `nama_pelanggan`,`n`.`alamat_kirim` AS `alamat_kirim`,`n`.`total_nota` AS `total_nota`,`u`.`nama` AS `kasir` from (`nota` `n` join `pengguna` `u` on(`n`.`id_pengguna` = `u`.`id_pengguna`)) where `n`.`metode_kirim` = 'Diantar Kurir' */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `v_laporan_mutasi_stok`
--

/*!50001 DROP VIEW IF EXISTS `v_laporan_mutasi_stok`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`root`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `v_laporan_mutasi_stok` AS select `p`.`tanggal_terima` AS `tanggal`,`p`.`no_surat_jalan` AS `no_referensi`,'Barang Masuk' AS `jenis_mutasi`,`dp`.`kode_barang` AS `kode_barang`,`b`.`nama_barang` AS `nama_barang`,`dp`.`jumlah_diterima` AS `perubahan_stok`,`u`.`nama` AS `petugas` from (((`detail_penerimaan` `dp` join `penerimaan` `p` on(`dp`.`id_penerimaan` = `p`.`id_penerimaan`)) join `barang` `b` on(`dp`.`kode_barang` = `b`.`kode_barang`)) join `pengguna` `u` on(`p`.`id_pengguna` = `u`.`id_pengguna`)) union all select `n`.`tanggal_nota` AS `tanggal`,`n`.`nomor_nota` AS `no_referensi`,'Penjualan' AS `jenis_mutasi`,`dn`.`kode_barang` AS `kode_barang`,`b`.`nama_barang` AS `nama_barang`,-`dn`.`jumlah_jual` AS `perubahan_stok`,`u`.`nama` AS `petugas` from (((`detail_nota` `dn` join `nota` `n` on(`dn`.`id_nota` = `n`.`id_nota`)) join `barang` `b` on(`dn`.`kode_barang` = `b`.`kode_barang`)) join `pengguna` `u` on(`n`.`id_pengguna` = `u`.`id_pengguna`)) union all select `k`.`tanggal_koreksi` AS `tanggal`,`k`.`nomor_koreksi` AS `no_referensi`,'Koreksi Stok' AS `jenis_mutasi`,`dk`.`kode_barang` AS `kode_barang`,`b`.`nama_barang` AS `nama_barang`,`dk`.`selisih` AS `perubahan_stok`,`u`.`nama` AS `petugas` from (((`detail_koreksi` `dk` join `koreksi` `k` on(`dk`.`id_koreksi` = `k`.`id_koreksi`)) join `barang` `b` on(`dk`.`kode_barang` = `b`.`kode_barang`)) join `pengguna` `u` on(`k`.`id_pengguna` = `u`.`id_pengguna`)) */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `v_peringatan_stok_minimum`
--

/*!50001 DROP VIEW IF EXISTS `v_peringatan_stok_minimum`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`root`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `v_peringatan_stok_minimum` AS select `barang`.`kode_barang` AS `kode_barang`,`barang`.`nama_barang` AS `nama_barang`,`barang`.`kategori` AS `kategori`,`barang`.`satuan` AS `satuan`,`barang`.`stok` AS `stok`,`barang`.`stok_minimum` AS `stok_minimum`,`barang`.`stok_minimum` - `barang`.`stok` AS `kekurangan_stok` from `barang` where `barang`.`stok` <= `barang`.`stok_minimum` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `v_po_butuh_persetujuan`
--

/*!50001 DROP VIEW IF EXISTS `v_po_butuh_persetujuan`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`root`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `v_po_butuh_persetujuan` AS select `p`.`nomor_po` AS `nomor_po`,`p`.`tanggal_po` AS `tanggal_po`,`s`.`nama_supplier` AS `nama_supplier`,`u`.`nama` AS `dibuat_oleh`,`p`.`total_po` AS `total_po`,`p`.`status_po` AS `status_po` from ((`po` `p` join `supplier` `s` on(`p`.`id_supplier` = `s`.`id_supplier`)) join `pengguna` `u` on(`p`.`id_pengguna` = `u`.`id_pengguna`)) where `p`.`status_po` = 'Menunggu Persetujuan' */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-25 16:03:09
