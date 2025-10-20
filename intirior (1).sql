-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 10, 2025 at 07:52 AM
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
-- Database: `intirior`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_login`
--

CREATE TABLE `admin_login` (
  `Id` int(11) NOT NULL,
  `Name` varchar(80) NOT NULL,
  `Email` varchar(80) NOT NULL,
  `Password` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_login`
--

INSERT INTO `admin_login` (`Id`, `Name`, `Email`, `Password`) VALUES
(1, 'admin', 'admin@gmail.com', 12345),
(2, 'shyam vadodariya', 'shyam564@gamil.com', 12345);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `Id` int(11) NOT NULL,
  `Name` varchar(80) NOT NULL,
  `Phone` varchar(11) NOT NULL,
  `Address` varchar(500) NOT NULL,
  `Email` varchar(80) NOT NULL,
  `Payment_Method` varchar(80) NOT NULL,
  `Product_Name` varchar(1000) NOT NULL,
  `Product_Size` varchar(1000) NOT NULL,
  `Product_Quantity` varchar(1000) NOT NULL,
  `Total_Item` varchar(80) NOT NULL,
  `Total` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`Id`, `Name`, `Phone`, `Address`, `Email`, `Payment_Method`, `Product_Name`, `Product_Size`, `Product_Quantity`, `Total_Item`, `Total`) VALUES
(2, 'shyam vadodariya', '7845682457', 'Jaunapur, Chattarpur, South Delhi, New Delhi, South Delhi, 110047, New Delhi,The Horizon 2,flat no 114, South Delhi, 110047, New Delhi, 110047, New Delhi', 'shyam564@gamil.com', 'Cash on Delivery', 'white bathtub', '2900cm X 2900cm', '2', '2', 500000);

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `id` int(11) NOT NULL,
  `Name` varchar(80) NOT NULL,
  `Price` int(11) NOT NULL,
  `Image` varchar(500) NOT NULL,
  `Type` varchar(80) NOT NULL,
  `Size` varchar(80) NOT NULL,
  `Quantity` int(11) NOT NULL,
  `Status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`id`, `Name`, `Price`, `Image`, `Type`, `Size`, `Quantity`, `Status`) VALUES
(18, 'OpalStone Freestanding Tub', 850000, './product/bathroom/bathtub4.jpg', 'Bathroom', '160cm X 70cm', 12, 1),
(19, 'BellaVista Classic Tub', 900000, './product/bathroom/bathtub3.jpg', 'Bathroom', '160cm X 75cm', 8, 1),
(20, 'AquaElegance Oval Tub', 1000000, './product/bathroom/bathtub2.jpg', 'Bathroom', '180cm X 80cm', 10, 1),
(21, 'ZenFlow Minimalist Tub', 890000, './product/bathroom/bathtub1.jpg', 'Bathroom', '165cm X 65cm', 12, 1),
(22, 'luxury Round Mirror ', 9500, './product/bathroom/mirror3.jpg', 'Bathroom', '50cm X 50cm', 20, 1),
(23, 'luxury Rectangular Mirror ', 15999, './product/bathroom/mirror2.jpg', 'Bathroom', '40cm X 80cm', 15, 1),
(24, 'Musical Showers', 1000000, './product/bathroom/shower1.jpg', 'Bathroom', '40cm X 100cm', 5, 1),
(25, 'Thermostatic Shower', 50000, './product/bathroom/shower2.jpg', 'Bathroom', '40cm X 80cm', 5, 1),
(27, 'Eclipse Wall Sconce', 2599, './product/livingroom/wall light1.jpg', 'Livingroom', '10cm X 15cm', 5, 1),
(28, 'Linear LED Wall Sconce ', 6999, './product/livingroom/wall light2.jpg', 'Livingroom', '12cm X 15cm', 10, 1),
(29, 'Crystal Wall Sconce', 10999, './product/livingroom/wall light4.jpg', 'Livingroom', '13cm X 15cm', 12, 1),
(30, 'Art Deco Wall Sconce ', 12999, './product/livingroom/wall light3.jpg', 'Livingroom', '18cm X 10cm', 10, 1),
(31, 'Pedestal Basin', 7599, './product/kitchen/washbasins1.jpg', 'kitchen', '13cm X 13cm', 10, 1),
(32, ' Under-Mount Basin', 8999, './product/kitchen/washbasins2.jpg', 'kitchen', '15cm X 15cm', 10, 1),
(33, 'Semi-Recessed Basin', 7899, './product/kitchen/washbasins3.jpg', 'kitchen', '12cm X 12cm', 5, 1),
(34, 'Double Basin Sink', 6999, './product/kitchen/washbasins4.jpg', 'kitchen', '14cm X 14cm', 15, 1),
(35, 'morder bed', 45999, './product/badroom/bed1.png', 'Badroom', '100cm X 220cm', 5, 1),
(36, 'homestyle', 59000, './product/badroom/bed2.png', 'Badroom', '110cm X 230cm', 3, 1),
(37, 'bestier', 900000, './product/badroom/bed3.png', 'Badroom', '120cm X 240cm', 5, 1),
(38, 'JAYDEN CREATION', 66999, './product/badroom/bed4.png', 'Badroom', '120cm X 22', 4, 1),
(39, 'Aluminum Silver', 5999, './product/badroom/wallpaper1.png', 'Badroom', '28cm X 88cm', 10, 1),
(40, 'Empire Art Direct', 8999, './product/badroom/wallpaper2.png', 'Badroom', '55cm X 160cm', 12, 1),
(41, 'Litton Lane', 6999, './product/badroom/wallpaper3.png', 'Badroom', '80cm X 100cm', 15, 1),
(42, 'Clicart', 10999, './product/badroom/wallpaper4.png', 'Badroom', '140cm X 190cm', 20, 1),
(43, 'Wardrobe Armoires Mirror', 15999, './product/wardrob/wardrob1.png', 'wardrob', '80cm X 220cm', 7, 1),
(44, 'Armoires Farmhouse', 20999, './product/wardrob/wardrob2.png', 'wardrob', '65cm X 220cm', 10, 1),
(45, 'Armoires with Hanging Rod', 25999, './product/wardrob/wardrob3.png', 'wardrob', '70cm X 230cm', 12, 1),
(46, 'Organizer Hanging Rod ', 21999, './product/wardrob/wardrob4.png', 'wardrob', '55cm X 210cm', 15, 1);

-- --------------------------------------------------------

--
-- Table structure for table `registration`
--

CREATE TABLE `registration` (
  `Id` int(11) NOT NULL,
  `Name` varchar(80) NOT NULL,
  `Email` varchar(80) NOT NULL,
  `Password` int(11) NOT NULL,
  `Phone` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `registration`
--

INSERT INTO `registration` (`Id`, `Name`, `Email`, `Password`, `Phone`) VALUES
(5, 'prem gediya', 'prem798@gmail.com', 12345, 2147483647),
(8, 'shyam vadodariya', 'shyam564@gamil.com', 12345, 2147483647);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_login`
--
ALTER TABLE `admin_login`
  ADD PRIMARY KEY (`Id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`Id`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `registration`
--
ALTER TABLE `registration`
  ADD PRIMARY KEY (`Id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_login`
--
ALTER TABLE `admin_login`
  MODIFY `Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `registration`
--
ALTER TABLE `registration`
  MODIFY `Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
