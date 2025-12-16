-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Mar 21, 2025 at 12:07 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.0.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `IS310_2025`
--

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

DROP TABLE IF EXISTS `books`;
CREATE TABLE IF NOT EXISTS `books` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `author` varchar(100) NOT NULL,
  `genre` varchar(50) NOT NULL,
  `year` int(11) NOT NULL,
  `isbn` varchar(20) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`id`, `title`, `author`, `genre`, `year`, `isbn`) VALUES
(1, 'To Kill a Mockingbirds', 'Harper Lee', 'Fiction', 1960, '9780061120084'),
(2, '1984', 'George Orwell', 'Science Fiction', 1949, '9780451524935'),
(3, 'The Great Gatsby', 'F. Scott Fitzgerald', 'Fiction', 1925, '9780743273565'),
(4, 'Moby Dick', 'Herman Melville', 'Fiction', 1851, '9781503280786'),
(5, 'Pride and Prejudice', 'Jane Austen', 'Romance', 1813, '9781503290563'),
(6, 'The Catcher in the Rye', 'J.D. Salinger', 'Fiction', 1951, '9780316769488'),
(7, 'Brave New World', 'Aldous Huxley', 'Science Fiction', 1932, '9780060850524'),
(8, 'The Hobbit', 'J.R.R. Tolkien', 'Fantasy', 1937, '9780345339683'),
(9, 'Harry Potter and the Sorcerer\'s Stone', 'J.K. Rowling', 'Fantasy', 1997, '9780590353427'),
(10, 'The Lord of the Rings', 'J.R.R. Tolkien', 'Fantasy', 1954, '9780618640157'),
(11, 'The Chronicles of Narnia', 'C.S. Lewis', 'Fantasy', 1950, '9780066238500'),
(12, 'War and Peace', 'Leo Tolstoy', 'Historical', 1869, '9781400079988'),
(13, 'Crime and Punishment', 'Fyodor Dostoevsky', 'Fiction', 1866, '9780486415871'),
(14, 'The Alchemist', 'Paulo Coelho', 'Fiction', 1988, '9780061122415'),
(15, 'Jane Eyre', 'Charlotte Bronte', 'Romance', 1847, '9780141441146'),
(16, 'The Picture of Dorian Gray', 'Oscar Wilde', 'Fiction', 1890, '9780141439570'),
(17, 'Frankenstein', 'Mary Shelley', 'Horror', 1818, '9780486282114'),
(18, 'Dracula', 'Bram Stoker', 'Horror', 1897, '9780486411095'),
(19, 'The Divine Comedy', 'Dante Alighieri', 'Poetry', 1320, '9780142437223'),
(20, 'The Odyssey', 'Homer', 'Mythology', -700, '9780140268867'),
(28, 'The Odysseyss', 'Homer', 'Mystery', 100, '9780140268867');

-- --------------------------------------------------------

--
-- Table structure for table `soft_drinks`
--

DROP TABLE IF EXISTS `soft_drinks`;
CREATE TABLE IF NOT EXISTS `soft_drinks` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `brand` varchar(100) DEFAULT NULL,
  `category` enum('wholesale','retail') NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit` varchar(50) DEFAULT 'bottle',
  `expiry_date` date DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `soft_drinks`
--

INSERT INTO `soft_drinks` (`id`, `name`, `brand`, `category`, `price`, `quantity`, `unit`, `expiry_date`) VALUES
(1, 'Coca-Cola', 'Coca-Cola', 'retail', 1.50, 100, 'bottle', '2025-12-31'),
(2, 'Pepsi', 'PepsiCo', 'retail', 1.40, 120, 'bottle', '2025-11-30'),
(3, 'Sprite', 'Coca-Cola', 'retail', 1.50, 80, 'bottle', '2025-10-15'),
(4, 'Fanta Orange', 'Coca-Cola', 'retail', 1.50, 90, 'bottle', '2025-09-20'),
(5, 'Mountain Dew', 'PepsiCo', 'retail', 1.60, 70, 'bottle', '2025-08-25'),
(6, 'Coca-Cola (Carton)', 'Coca-Cola', 'wholesale', 15.00, 50, 'carton', '2025-12-31'),
(7, 'Pepsi (Carton)', 'PepsiCo', 'wholesale', 14.00, 60, 'carton', '2025-11-30'),
(8, 'Sprite (Carton)', 'Coca-Cola', 'wholesale', 15.00, 40, 'carton', '2025-10-15'),
(9, 'Fanta Orange (Carton)', 'Coca-Cola', 'wholesale', 15.00, 45, 'carton', '2025-09-20'),
(10, 'Mountain Dew (Carton)', 'PepsiCo', 'wholesale', 16.00, 55, 'carton', '2025-08-25');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_brand`
--

DROP TABLE IF EXISTS `tbl_brand`;
CREATE TABLE IF NOT EXISTS `tbl_brand` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_brand`
--

INSERT INTO `tbl_brand` (`id`, `name`) VALUES
(1, 'Apple'),
(2, 'Samsung'),
(3, 'Huawei'),
(4, 'Sony'),
(5, 'Oppo'),
(6, 'LG'),
(7, 'Vivo'),
(8, 'Nokia'),
(9, 'Acer'),
(10, 'Google'),
(11, 'Xiaomi');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_cars`
--

DROP TABLE IF EXISTS `tbl_cars`;
CREATE TABLE IF NOT EXISTS `tbl_cars` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `price` int(11) NOT NULL,
  `color` varchar(10) NOT NULL,
  `brand` varchar(10) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_color`
--

DROP TABLE IF EXISTS `tbl_color`;
CREATE TABLE IF NOT EXISTS `tbl_color` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_color`
--

INSERT INTO `tbl_color` (`id`, `name`) VALUES
(1, 'White'),
(2, 'Black'),
(3, 'Silver'),
(4, 'Gold'),
(5, 'Rose Gold'),
(6, 'Blue'),
(7, 'Green');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_product`
--

DROP TABLE IF EXISTS `tbl_product`;
CREATE TABLE IF NOT EXISTS `tbl_product` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `price` int(11) NOT NULL,
  `brand_id` int(11) NOT NULL,
  `color_id` int(11) NOT NULL,
  `image` varchar(250) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_product`
--

INSERT INTO `tbl_product` (`id`, `name`, `price`, `brand_id`, `color_id`, `image`) VALUES
(1, 'iPhone 15 promax', 1200, 1, 6, ''),
(2, 'iPhone 15 promax', 1200, 1, 6, ''),
(3, 'iPhone 15 promax', 1456, 1, 1, 'desert-titanium-1726818848FBBCx.png'),
(4, 'samasung', 1454, 1, 1, 'no_image.jpg'),
(5, 'Samsung Galaxy Fold6s', 1231, 1, 1, 'titanium-silver-1729245065hGDAt.png');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_student`
--

DROP TABLE IF EXISTS `tbl_student`;
CREATE TABLE IF NOT EXISTS `tbl_student` (
  `stu_id` int(11) NOT NULL AUTO_INCREMENT,
  `stu_name` varchar(30) NOT NULL,
  `stu_gender` varchar(1) NOT NULL,
  `stu_dob` date NOT NULL,
  `stu_address` varchar(50) NOT NULL,
  PRIMARY KEY (`stu_id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_student`
--

INSERT INTO `tbl_student` (`stu_id`, `stu_name`, `stu_gender`, `stu_dob`, `stu_address`) VALUES
(4, 'Dim Chanveasna', 'M', '2002-01-08', 'Kandal'),
(5, 'Chay Kimsor', 'F', '2005-02-01', 'Phnom Penh'),
(8, 'San Sovannarith', 'M', '2025-02-03', 'Phnom Penh');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
