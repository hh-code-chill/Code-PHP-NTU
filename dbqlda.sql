-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 22, 2026 at 06:18 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dbqlda`
--

DELIMITER $$
--
-- Procedures
--
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_tongNgayCong` (IN `p_MaCT` INT, OUT `p_TongSoCong` INT)   BEGIN
	SELECT SUM(SoNgayCong) INTO p_TongSoCong
    FROM tblthamgia
    WHERE tblthamgia.MaCT = p_MaCT;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_xoaNV` (IN `p_MaNV` INT)   BEGIN
	IF NOT EXISTS (
    	SELECT 1
        FROM tblnhanvien
        WHERE MaNV = p_maNV
    ) THEN
    	SELECT 'Nhan vien khong ton tai' AS thongBao;
	ELSEIF EXISTS (
    	SELECT 1
        FROM tblthamgia
        WHERE MaNV = p_maNV
    ) THEN
    	SELECT 'Nhan vien dang tham gia du an' AS thongBao;
	ELSE
    	DELETE FROM tblnhanvien
        WHERE MaNV = p_MaNV;
        SELECT 'Xoa thanh cong' AS thongBao;
	END IF;
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `tblcongtrinh`
--

CREATE TABLE `tblcongtrinh` (
  `MaCT` int(11) NOT NULL,
  `TenCT` varchar(50) NOT NULL,
  `NgayKC` date DEFAULT NULL,
  `NgayHT` date DEFAULT NULL,
  `DiaDiem` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tblcongtrinh`
--

INSERT INTO `tblcongtrinh` (`MaCT`, `TenCT`, `NgayKC`, `NgayHT`, `DiaDiem`) VALUES
(1, 'Mobie contact', '2020-08-08', '2021-09-02', 'HITC'),
(2, 'Wing', '2022-12-09', '2023-12-10', 'FPT'),
(3, 'Chung cư', '2020-11-10', '2022-10-11', 'Cầu giấy');

--
-- Triggers `tblcongtrinh`
--
DELIMITER $$
CREATE TRIGGER `trg_KT_ThemCongTrinh` BEFORE INSERT ON `tblcongtrinh` FOR EACH ROW BEGIN
	IF NEW.NgayHT <= NEW.NgayKC
    THEN
    	SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Ngay hoan thanh phai sau ngay khoi cong!';
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `tblnhanvien`
--

CREATE TABLE `tblnhanvien` (
  `MaNV` int(11) NOT NULL,
  `TenNV` varchar(50) NOT NULL,
  `NgaySinh` date DEFAULT NULL,
  `DiaChi` varchar(50) DEFAULT NULL,
  `Luong` double DEFAULT NULL,
  `GioiTinh` bit(1) DEFAULT NULL,
  `MaPhong` int(11) DEFAULT NULL,
  `Anh` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tblnhanvien`
--

INSERT INTO `tblnhanvien` (`MaNV`, `TenNV`, `NgaySinh`, `DiaChi`, `Luong`, `GioiTinh`, `MaPhong`, `Anh`) VALUES
(1, 'Nguyễn Hải Đăng', '1997-08-02', 'Hòa Bình', 14000000, b'1', 1, 'anh1.jpg'),
(2, 'Nguyễn Ngọc Ánh', '1997-06-08', 'Hà Nội', 12500000, b'0', 2, ''),
(3, 'Lê Thị Huyền', '1996-09-12', 'Hải Phòng', 13000000, b'0', 1, ''),
(4, 'Bùi Thanh Hải', '1995-12-08', 'Hà Nội', 14000000, NULL, 2, 'anh2.jpg'),
(5, 'Nguyễn Phương Thảo', '1978-09-22', 'Hà Nội', 7800000, b'0', 3, '');

--
-- Triggers `tblnhanvien`
--
DELIMITER $$
CREATE TRIGGER `trg_delete_thamGiaItDuAn` BEFORE DELETE ON `tblnhanvien` FOR EACH ROW BEGIN
	IF EXISTS (
    	SELECT 1
        FROM tblthamgia
        WHERE OLD.MaNV = MaNV
    ) THEN
    	SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Nhan vien dang tham gia du an';
    END IF;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_log_luong` AFTER UPDATE ON `tblnhanvien` FOR EACH ROW BEGIN
	INSERT INTO tbl_log_luong(MaNV, LuongCu, LuongMoi, thoiGian)
    VALUES (OLD.MaNV, OLD.Luong, NEW.Luong, now());
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `tblphongban`
--

CREATE TABLE `tblphongban` (
  `MaPhong` int(11) NOT NULL,
  `TenPhong` varchar(50) NOT NULL,
  `NguoiQuanLy` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tblphongban`
--

INSERT INTO `tblphongban` (`MaPhong`, `TenPhong`, `NguoiQuanLy`) VALUES
(1, 'Phòng phần mềm', 11),
(2, 'Phòng kiểm thử', 11),
(3, 'Phòng thiết kế', 5),
(4, 'Cường trọc', 4),
(5, 'Vật chaat', 5);

-- --------------------------------------------------------

--
-- Table structure for table `tblthamgia`
--

CREATE TABLE `tblthamgia` (
  `MaCT` int(11) NOT NULL,
  `MaNV` int(11) NOT NULL,
  `SoNgayCong` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tblthamgia`
--

INSERT INTO `tblthamgia` (`MaCT`, `MaNV`, `SoNgayCong`) VALUES
(1, 2, 90),
(1, 3, 70),
(2, 1, 65),
(2, 3, 80),
(3, 2, 15),
(3, 4, 28);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_log_luong`
--

CREATE TABLE `tbl_log_luong` (
  `id` int(11) NOT NULL,
  `MaNV` int(11) NOT NULL,
  `LuongCu` double DEFAULT NULL,
  `LuongMoi` double DEFAULT NULL,
  `thoiGian` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_log_luong`
--

INSERT INTO `tbl_log_luong` (`id`, `MaNV`, `LuongCu`, `LuongMoi`, `thoiGian`) VALUES
(1, 1, 14000000, 1, '2026-10-08 21:07:03'),
(2, 1, 1, 14000000, '2026-10-08 21:07:22'),
(3, 1, 14000000, 14000000, '2026-12-22 11:44:47'),
(4, 1, 14000000, 14000000, '2026-12-22 11:47:08'),
(5, 1, 14000000, 14000000, '2026-12-22 11:50:27'),
(6, 6, 14000, 14000, '2026-12-22 12:14:07'),
(7, 4, 14000000, 14000000, '2026-12-22 12:14:38');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tblcongtrinh`
--
ALTER TABLE `tblcongtrinh`
  ADD PRIMARY KEY (`MaCT`);

--
-- Indexes for table `tblnhanvien`
--
ALTER TABLE `tblnhanvien`
  ADD PRIMARY KEY (`MaNV`),
  ADD KEY `MaPhong` (`MaPhong`);

--
-- Indexes for table `tblphongban`
--
ALTER TABLE `tblphongban`
  ADD PRIMARY KEY (`MaPhong`);

--
-- Indexes for table `tblthamgia`
--
ALTER TABLE `tblthamgia`
  ADD PRIMARY KEY (`MaCT`,`MaNV`),
  ADD KEY `MaNV` (`MaNV`);

--
-- Indexes for table `tbl_log_luong`
--
ALTER TABLE `tbl_log_luong`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_log_luong`
--
ALTER TABLE `tbl_log_luong`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tblnhanvien`
--
ALTER TABLE `tblnhanvien`
  ADD CONSTRAINT `tblnhanvien_ibfk_1` FOREIGN KEY (`MaPhong`) REFERENCES `tblphongban` (`MaPhong`);

--
-- Constraints for table `tblthamgia`
--
ALTER TABLE `tblthamgia`
  ADD CONSTRAINT `tblthamgia_ibfk_1` FOREIGN KEY (`MaCT`) REFERENCES `tblcongtrinh` (`MaCT`),
  ADD CONSTRAINT `tblthamgia_ibfk_2` FOREIGN KEY (`MaNV`) REFERENCES `tblnhanvien` (`MaNV`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
