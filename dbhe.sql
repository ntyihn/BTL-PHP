-- phpMyAdmin SQL Dump
-- version 5.1.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 04, 2025 at 05:05 AM
-- Server version: 10.4.18-MariaDB
-- PHP Version: 8.0.3

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dbhe`
--

-- --------------------------------------------------------

--
-- Table structure for table `loaisanpham`
--

CREATE TABLE `loaisanpham` (
  `idloai` int(11) NOT NULL,
  `tenloai` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `loaisanpham`
--

INSERT INTO `loaisanpham` (`idloai`, `tenloai`) VALUES
(1, 'Laptop'),
(2, 'Điện thoại'),
(3, 'Máy tính bảng'),
(4, 'Máy ảnh'),
(5, 'Đồng hồ thông minh');

-- --------------------------------------------------------

--
-- Table structure for table `sanpham`
--

CREATE TABLE `sanpham` (
  `idsp` int(11) NOT NULL,
  `tensp` varchar(255) NOT NULL,
  `hinhanh` varchar(255) NOT NULL,
  `giagoc` float NOT NULL,
  `giaban` float NOT NULL,
  `soluongton` int(11) NOT NULL,
  `idloai` int(11) NOT NULL,
  `idth` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `sanpham`
--

INSERT INTO `sanpham` (`idsp`, `tensp`, `hinhanh`, `giagoc`, `giaban`, `soluongton`, `idloai`, `idth`) VALUES
(1, 'MacBook Air M1', 'macbook.jpg', 20000000, 19000000, 5, 1, 1),
(2, 'ASUS ZenBook 14', 'asus.jpg', 17000000, 15000000, 3, 1, 2),
(3, 'Dell XPS 13', 'dell.jpg', 22000000, 20000000, 8, 1, 3),
(4, 'HP Pavilion 15', 'hp.jpg', 25000000, 22000000, 2, 1, 4),
(5, 'Lenovo ThinkPad', 'lenovo.jpg', 17000000, 15000000, 10, 1, 5),
(6, 'Iphone 15', 'iphone.jpg', 16000000, 15000000, 9, 2, 1),
(7, 'Samsung S25', 'samsung.jpg', 22000000, 21000000, 5, 2, 6),
(8, 'Google Pixel 6', 'googlepixel.jpg', 8000000, 7000000, 4, 2, 7),
(9, 'Oppo Reno6', 'oppo.jpg', 11000000, 9000000, 5, 2, 8),
(10, 'Vivo V21', 'vivo.jpg', 10000000, 8000000, 6, 2, 9),
(11, 'IPad Air 4', 'ipad4.jpg', 9000000, 8000000, 15, 3, 1),
(12, 'IPad 9', 'ipad9.jpg', 11000000, 8000000, 14, 3, 1),
(13, 'Samsung Tab S7', 'samsung_tab.jpg', 13000000, 12000000, 7, 3, 6),
(14, 'Lenovo Tab M10', 'lenovo_tab.jpg', 14000000, 12000000, 12, 3, 5),
(15, 'Huawei MatePad', 'huawei_matepad.jpg', 9000000, 6000000, 17, 3, 10),
(16, 'Canon EOS 1500D', 'canon.jpg', 25000000, 24000000, 2, 4, 11),
(17, 'Sony Alpha A6400', 'sony.jpg', 17000000, 15000000, 3, 4, 12),
(18, 'Nikon Z50', 'nikon.jpg', 18000000, 16000000, 1, 4, 13),
(19, 'Fujifilm X-T30', 'fuji.jpg', 23000000, 21000000, 1, 4, 14),
(20, 'Panasonic Lumix G7', 'panasonic.jpg', 16000000, 14000000, 4, 4, 15),
(21, 'Apple Watch Series 7', 'applewatch.jpg', 3500000, 3200000, 10, 5, 1),
(22, 'Samsung Watch 4', 'samsungwatch.jpg', 2700000, 2400000, 12, 5, 6),
(23, 'Huawei Watch GT', 'huaweiwatch.jpg', 1700000, 1200000, 14, 5, 10),
(24, 'Fitbit Versa 3', 'fitbit.jpg', 2300000, 2000000, 7, 5, 16),
(25, 'Amazfit GTS', '2025-07-03-06-16-47.jpg', 2800000, 2500000, 6, 5, 17);

-- --------------------------------------------------------

--
-- Table structure for table `thuonghieu`
--

CREATE TABLE `thuonghieu` (
  `idth` int(11) NOT NULL,
  `tenth` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `thuonghieu`
--

INSERT INTO `thuonghieu` (`idth`, `tenth`) VALUES
(1, 'Apple'),
(2, 'ASUS'),
(3, 'Dell'),
(4, 'HP'),
(5, 'Lenovo'),
(6, 'Samsung'),
(7, 'Google Pixel'),
(8, 'Oppo'),
(9, 'Vivo'),
(10, 'Huawei'),
(11, 'Canon'),
(12, 'Sony'),
(13, 'Nikon'),
(14, 'Fuji'),
(15, 'Panasonic'),
(16, 'Fitbit'),
(17, 'Amazfit');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `ID` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `fullname` varchar(50) NOT NULL,
  `gender` tinyint(1) NOT NULL,
  `avatar` varchar(255) NOT NULL,
  `idrole` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`ID`, `username`, `password`, `fullname`, `gender`, `avatar`, `idrole`) VALUES
(2, 'nhi', '202cb962ac59075b964b07152d234b70', 'Nguyễn Thị Yến Nhi', 1, '2025-07-04-04-45-03.jpg', NULL),
(11, 'tung', '202cb962ac59075b964b07152d234b70', 'Nguyễn Thanh Tùng', 0, '2025-07-04-04-43-41.jpg', 1),
(12, 'duyen', '202cb962ac59075b964b07152d234b70', 'Phạm Mỹ Duyên', 1, '2025-07-04-04-45-03.jpg', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `loaisanpham`
--
ALTER TABLE `loaisanpham`
  ADD PRIMARY KEY (`idloai`);

--
-- Indexes for table `sanpham`
--
ALTER TABLE `sanpham`
  ADD PRIMARY KEY (`idsp`),
  ADD KEY `idloai` (`idloai`),
  ADD KEY `idth` (`idth`);

--
-- Indexes for table `thuonghieu`
--
ALTER TABLE `thuonghieu`
  ADD PRIMARY KEY (`idth`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`ID`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `loaisanpham`
--
ALTER TABLE `loaisanpham`
  MODIFY `idloai` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `sanpham`
--
ALTER TABLE `sanpham`
  MODIFY `idsp` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `thuonghieu`
--
ALTER TABLE `thuonghieu`
  MODIFY `idth` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `sanpham`
--
ALTER TABLE `sanpham`
  ADD CONSTRAINT `sanpham_ibfk_1` FOREIGN KEY (`idloai`) REFERENCES `loaisanpham` (`idloai`);

--
-- Constraints for table `thuonghieu`
--
ALTER TABLE `thuonghieu`
  ADD CONSTRAINT `thuonghieu_ibfk_1` FOREIGN KEY (`idth`) REFERENCES `sanpham` (`idth`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
