-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:4306
-- Generation Time: Apr 18, 2025 at 02:14 AM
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
-- Database: `sales_tracker`
--

-- --------------------------------------------------------

--
-- Table structure for table `customer_details`
--

CREATE TABLE `customer_details` (
  `customer_id` int(11) NOT NULL,
  `first_name` varchar(25) NOT NULL,
  `last_name` varchar(25) NOT NULL,
  `phone_number` char(10) NOT NULL,
  `email_address` varchar(30) NOT NULL,
  `date_of_birth` date NOT NULL,
  `gender` enum('m','f','o') NOT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(25) DEFAULT NULL,
  `state` varchar(25) DEFAULT NULL,
  `postel_number` int(11) DEFAULT NULL,
  `country` varchar(25) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer_details`
--

INSERT INTO `customer_details` (`customer_id`, `first_name`, `last_name`, `phone_number`, `email_address`, `date_of_birth`, `gender`, `address`, `city`, `state`, `postel_number`, `country`) VALUES
(101, 'Jonathan', 'Holmes', '2155683058', 'jonathan.holmes484@gmail.com', '1958-10-21', 'o', '539 Dominguez Overpass Suite 560', 'Jorgefurt', 'Oklahoma', 36560, 'Somalia'),
(102, 'Erica', 'Russo', '2920308562', 'erica.russo584@yahoo.com', '1984-10-12', 'o', '0599 Brewer Green Apt. 012', 'North Stephanieland', 'Minnesota', 4496, 'Congo'),
(103, 'Angela', 'Webb', '6120616861', 'angela.webb958@gmail.com', '1971-05-27', 'f', '31042 Shelby Crescent Suite 252', 'Browntown', 'Georgia', 13052, 'Bhutan'),
(104, 'Sheila', 'Baker', '6682579776', 'sheila.baker35@hotmail.com', '1964-03-07', 'f', '56732 House Plains', 'Lake Cynthia', 'Rhode Island', 62960, 'Cuba'),
(105, 'Gina', 'Brown', '2442669770', 'gina.brown459@gmail.com', '1964-12-13', 'f', '28147 Anne Trail', 'Port Susanport', 'South Dakota', 85897, 'Moldova'),
(106, 'Jack', 'Pittman', '7421221678', 'jack.pittman249@yahoo.com', '1979-06-17', 'm', '9793 Diane Shoal Apt. 468', 'New Tina', 'California', 23332, 'Malawi'),
(107, 'Victor', 'Bryant', '2984536996', 'victor.bryant123@hotmail.com', '1986-11-03', 'm', '70137 Michael Crescent', 'East Deborahstad', 'Hawaii', 16317, 'Ecuador'),
(108, 'Dawn', 'Green', '8484786463', 'dawn.green284@yahoo.com', '1975-07-26', 'f', '0426 Bell Views', 'Port Donaldside', 'Tennessee', 98334, 'Gabon'),
(109, 'Yolanda', 'Gray', '5101563055', 'yolanda.gray95@gmail.com', '1982-08-20', 'f', '62147 Clayton Fall', 'Port Jennifer', 'South Carolina', 73369, 'Barbados'),
(110, 'Mark', 'Wallace', '9017436432', 'mark.wallace261@gmail.com', '1991-12-05', 'm', '8929 Samantha Bridge', 'West Alexandrafurt', 'Illinois', 43223, 'China'),
(111, 'Tina', 'Harrison', '2707728169', 'tina.harrison616@gmail.com', '1961-03-12', 'f', '253 Mary Circle Apt. 232', 'South Kimberly', 'Wyoming', 10334, 'Zambia'),
(112, 'Brittany', 'Johnson', '2315172654', 'brittany.johnson345@yahoo.com', '1980-11-28', 'f', '3567 Raymond Mission', 'West Danielborough', 'South Dakota', 47194, 'Zambia'),
(113, 'Terri', 'Weber', '8097589791', 'terri.weber687@yahoo.com', '1967-06-17', 'f', '3498 Dillon Trail Suite 466', 'North Carrieville', 'New Hampshire', 71778, 'United Kingdom'),
(114, 'Carmen', 'King', '6183148707', 'carmen.king72@yahoo.com', '1981-05-06', 'f', '78052 Hill Skyway', 'New Derrick', 'Virginia', 93568, 'Nicaragua'),
(115, 'Anna', 'Anderson', '9941972854', 'anna.anderson820@hotmail.com', '1983-07-12', 'f', '53716 Morris Brook Suite 370', 'Briannachester', 'Texas', 16936, 'Czech Republic'),
(116, 'Edward', 'Garza', '7377336776', 'edward.garza458@gmail.com', '1972-03-13', 'm', '41031 Brittney Glens', 'West Adamberg', 'Oklahoma', 66252, 'Grenada'),
(117, 'Anthony', 'Murphy', '3125889864', 'anthony.murphy247@gmail.com', '1985-12-23', 'm', '899 Cynthia Alley Suite 689', 'Melissaburgh', 'Louisiana', 66292, 'Lesotho'),
(118, 'Michael', 'Walker', '9229983917', 'michael.walker142@yahoo.com', '1987-11-27', 'm', '97187 Jeffrey Meadows', 'South Brooke', 'Virginia', 18304, 'Cote dIvoire'),
(119, 'Jeremy', 'Smith', '5522596239', 'jeremy.smith482@yahoo.com', '1982-10-19', 'm', '19430 Alexander Springs Apt. 395', 'Tracyborough', 'Florida', 13642, 'Croatia'),
(120, 'Amanda', 'Martinez', '9850242675', 'amanda.martinez319@gmail.com', '1993-09-21', 'f', '7005 Christine Trail', 'Amandaside', 'New Jersey', 28093, 'Germany'),
(121, 'Brian', 'Coleman', '7309854714', 'brian.coleman634@gmail.com', '1989-10-03', 'm', '264 Donald Ways Apt. 841', 'Andersonview', 'Missouri', 46291, 'Iceland'),
(122, 'Douglas', 'Rodriguez', '8124965359', 'douglas.rodriguez112@hotmail.c', '1973-02-17', 'm', '352 Julie Walks Suite 847', 'Smithstad', 'Arkansas', 15594, 'Australia'),
(123, 'Debra', 'Howard', '7261887092', 'debra.howard448@gmail.com', '1982-11-16', 'f', '4815 Matthew Orchard Suite 869', 'West Brittany', 'North Carolina', 91865, 'Canada'),
(124, 'Samuel', 'Scott', '6067857832', 'samuel.scott105@yahoo.com', '1984-01-10', 'm', '62700 Anthony Mission Suite 261', 'Fitzgeraldtown', 'Colorado', 87506, 'Romania'),
(125, 'Betty', 'Snyder', '3793042634', 'betty.snyder853@gmail.com', '1991-08-09', 'f', '8009 Douglas Island', 'Jenniferchester', 'Wisconsin', 10782, 'Malta'),
(126, 'Keith', 'Rivera', '7814822486', 'keith.rivera181@gmail.com', '1979-04-27', 'm', '49778 Matthew Lake', 'Brownbury', 'Nevada', 29817, 'Estonia'),
(127, 'Russell', 'Ramirez', '3027563481', 'russell.ramirez789@hotmail.com', '1981-06-05', 'm', '18027 Zachary Shores', 'Smithburgh', 'South Dakota', 87012, 'Jordan'),
(128, 'Gloria', 'Perry', '2448581433', 'gloria.perry956@yahoo.com', '1963-02-11', 'f', '1977 Joseph Falls', 'Terryburgh', 'Hawaii', 15639, 'Malawi'),
(129, 'Janet', 'Gomez', '9871139432', 'janet.gomez472@gmail.com', '1989-02-20', 'f', '12576 Burke Cliffs', 'Ryanborough', 'New Hampshire', 18141, 'India'),
(130, 'Wanda', 'Owens', '5858458039', 'wanda.owens188@gmail.com', '1990-06-01', 'f', '5087 Michael Garden', 'South Tanya', 'North Carolina', 12257, 'Greece'),
(131, 'Larry', 'Clark', '3685463349', 'larry.clark628@hotmail.com', '1965-07-23', 'm', '7119 Alicia Hollow', 'West Victor', 'Delaware', 32792, 'Kenya'),
(132, 'Sharon', 'Washington', '6071238475', 'sharon.washington187@yahoo.com', '1968-01-05', 'f', '2967 Miranda Knoll', 'Stephanieborough', 'Florida', 42866, 'Sri Lanka'),
(133, 'Katherine', 'Kelly', '7635278916', 'katherine.kelly197@hotmail.com', '1990-02-15', 'f', '82650 Bowman Lane Suite 740', 'Lake Crystal', 'Maine', 15396, 'New Zealand'),
(134, 'Christine', 'Burton', '6015879993', 'christine.burton982@hotmail.co', '1981-03-30', 'f', '1348 Hamilton Hills', 'East Julie', 'Tennessee', 17492, 'Iran'),
(135, 'Alan', 'Russell', '9632256497', 'alan.russell697@gmail.com', '1986-07-13', 'm', '975 John Glen', 'North Cherylview', 'Arizona', 36282, 'Ireland'),
(136, 'Alice', 'Matthews', '4531088883', 'alice.matthews944@gmail.com', '1970-01-24', 'f', '3163 Haynes Turnpike Suite 716', 'Paulaside', 'Montana', 28416, 'Nigeria'),
(137, 'Kenneth', 'Ramos', '5231675592', 'kenneth.ramos392@hotmail.com', '1975-09-16', 'm', '0914 Phillips Crescent', 'Port Shannon', 'Nevada', 97502, 'Switzerland'),
(138, 'Diana', 'Stone', '9471521092', 'diana.stone226@gmail.com', '1988-06-20', 'f', '306 Douglas Hill Suite 803', 'North Anthony', 'Alaska', 68205, 'Malaysia'),
(139, 'Helen', 'Willis', '9846723913', 'helen.willis238@gmail.com', '1992-05-07', 'f', '7420 Christina Knolls', 'East Johnside', 'Michigan', 31391, 'Belgium'),
(140, 'Wayne', 'Mccarthy', '6738241057', 'wayne.mccarthy420@yahoo.com', '1984-12-04', 'm', '16699 Sabrina Knoll', 'North Troy', 'New York', 52179, 'France'),
(141, 'Jose', 'Morgan', '7998359124', 'jose.morgan396@gmail.com', '1977-05-15', 'm', '308 Jonathan Park', 'West Thomasmouth', 'Ohio', 17063, 'Mexico'),
(142, 'Ralph', 'Taylor', '6501393782', 'ralph.taylor160@gmail.com', '1962-11-22', 'm', '348 Erica Crest', 'Lake Kimberlyton', 'Connecticut', 63644, 'Nepal'),
(143, 'Melissa', 'Scott', '9730588716', 'melissa.scott665@yahoo.com', '1983-06-18', 'f', '569 Ashley Trail', 'West Ronald', 'Alabama', 10451, 'Pakistan'),
(144, 'Frank', 'Barnes', '8664102177', 'frank.barnes385@gmail.com', '1988-02-06', 'm', '4931 Yvonne View', 'Davidberg', 'Indiana', 52917, 'Thailand'),
(145, 'Diane', 'Stewart', '3995212186', 'diane.stewart574@gmail.com', '1981-12-28', 'f', '6605 Wendy Club', 'Lake Brittany', 'Oregon', 38802, 'Uganda'),
(146, 'Eugene', 'Hunter', '8116935254', 'eugene.hunter660@gmail.com', '1994-09-10', 'm', '18990 Spencer Village', 'New Cheryl', 'Delaware', 98384, 'Vietnam'),
(147, 'Dorothy', 'Watson', '6754631582', 'dorothy.watson795@yahoo.com', '1990-08-15', 'f', '0576 Lisa Track Apt. 426', 'Lake Tracyfort', 'Georgia', 60112, 'Norway'),
(148, 'Lawrence', 'Nichols', '5384537091', 'lawrence.nichols621@hotmail.co', '1973-03-08', 'm', '1195 Caleb Hollow Suite 670', 'West Jason', 'Michigan', 82035, 'Brazil'),
(149, 'Ann', 'Cole', '7021873464', 'ann.cole497@hotmail.com', '1980-01-03', 'f', '4781 Steven Pass Apt. 019', 'Lake Monicaburgh', 'Oregon', 14059, 'Colombia'),
(150, 'Harold', 'Bryant', '8383259725', 'harold.bryant487@yahoo.com', '1986-08-11', 'm', '72630 Morgan Wall Apt. 998', 'Christopherville', 'Nevada', 10301, 'Philippines'),
(151, 'suresh', 'gopi', '9360128982', 'sureshgopi@gmail.com', '2004-10-28', 'm', 'salem', 'salem', 'tamilnadu', 636010, 'india'),
(152, 'niranjan', 'r', '9098787676', 'nira@gmail.com', '2025-04-01', 'm', 'virudhachalam', 'virudhachalam', 'tamilnadu', 988922, 'india'),
(153, 'prakash', 'gopal', '9876543213', 'prakash@gmail.com', '2000-01-18', 'm', 'thiruchengodu', 'erode', 'tamilnadu', 786589, 'india');

-- --------------------------------------------------------

--
-- Table structure for table `order_details`
--

CREATE TABLE `order_details` (
  `order_id` int(11) NOT NULL,
  `r_customer_id` int(11) NOT NULL,
  `r_product_id` int(11) NOT NULL,
  `count` int(11) DEFAULT 1,
  `total_price` decimal(10,3) NOT NULL,
  `order_date` datetime DEFAULT NULL,
  `status` enum('completed','pending','cancelled') NOT NULL,
  `updated_date` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_details`
--

INSERT INTO `order_details` (`order_id`, `r_customer_id`, `r_product_id`, `count`, `total_price`, `order_date`, `status`, `updated_date`) VALUES
(1, 101, 46, 2, 998.000, '0000-00-00 00:00:00', 'completed', NULL),
(2, 102, 48, 1, 25499.000, '0000-00-00 00:00:00', 'pending', NULL),
(3, 103, 51, 3, 747.000, '0000-00-00 00:00:00', 'completed', NULL),
(4, 104, 54, 5, 3995.000, '0000-00-00 00:00:00', 'cancelled', NULL),
(5, 105, 56, 2, 1598.000, '0000-00-00 00:00:00', 'completed', NULL),
(6, 106, 55, 3, 2997.000, '0000-00-00 00:00:00', 'completed', NULL),
(7, 107, 52, 1, 299.000, '0000-00-00 00:00:00', 'completed', '2025-04-17 17:40:35'),
(8, 108, 47, 4, 5396.000, '0000-00-00 00:00:00', 'completed', NULL),
(9, 109, 63, 2, 720.000, '0000-00-00 00:00:00', 'cancelled', NULL),
(10, 110, 49, 1, 2299.000, '0000-00-00 00:00:00', 'completed', NULL),
(11, 111, 50, 1, 1999.000, '0000-00-00 00:00:00', 'completed', NULL),
(12, 112, 50, 3, 5997.000, '0000-00-00 00:00:00', 'pending', NULL),
(13, 113, 48, 2, 2598.000, '0000-00-00 00:00:00', 'cancelled', NULL),
(14, 114, 54, 4, 1596.000, '0000-00-00 00:00:00', 'pending', NULL),
(15, 115, 55, 2, 1998.000, '0000-00-00 00:00:00', 'completed', NULL),
(16, 116, 46, 3, 1497.000, '0000-00-00 00:00:00', 'completed', NULL),
(17, 117, 48, 1, 899.000, '0000-00-00 00:00:00', 'completed', NULL),
(18, 118, 62, 2, 4598.000, '0000-00-00 00:00:00', 'pending', NULL),
(19, 119, 50, 5, 9995.000, '0000-00-00 00:00:00', 'cancelled', NULL),
(20, 120, 51, 2, 598.000, '0000-00-00 00:00:00', 'completed', NULL),
(21, 121, 49, 3, 6897.000, '0000-00-00 00:00:00', 'completed', NULL),
(22, 122, 63, 4, 1440.000, '0000-00-00 00:00:00', 'pending', NULL),
(23, 123, 47, 2, 2598.000, '0000-00-00 00:00:00', 'completed', NULL),
(24, 124, 62, 3, 9597.000, '0000-00-00 00:00:00', 'completed', NULL),
(25, 125, 50, 1, 799.000, '0000-00-00 00:00:00', 'completed', NULL),
(26, 126, 54, 4, 1596.000, '0000-00-00 00:00:00', 'pending', NULL),
(27, 127, 46, 1, 499.000, '0000-00-00 00:00:00', 'completed', NULL),
(28, 128, 57, 5, 2250.000, '0000-00-00 00:00:00', 'completed', NULL),
(29, 129, 55, 2, 3998.000, '0000-00-00 00:00:00', 'completed', NULL),
(30, 130, 49, 1, 2299.000, '0000-00-00 00:00:00', 'pending', NULL),
(31, 131, 51, 3, 747.000, '0000-00-00 00:00:00', 'completed', NULL),
(32, 132, 56, 4, 2396.000, '0000-00-00 00:00:00', 'completed', NULL),
(33, 133, 57, 2, 398.000, '0000-00-00 00:00:00', 'pending', NULL),
(34, 134, 63, 1, 360.000, '0000-00-00 00:00:00', 'cancelled', NULL),
(35, 135, 55, 5, 9995.000, '0000-00-00 00:00:00', 'completed', NULL),
(36, 136, 58, 3, 5997.000, '0000-00-00 00:00:00', 'pending', NULL),
(37, 137, 47, 2, 1298.000, '0000-00-00 00:00:00', 'completed', NULL),
(38, 138, 50, 2, 1598.000, '0000-00-00 00:00:00', 'cancelled', NULL),
(39, 139, 51, 1, 249.000, '0000-00-00 00:00:00', 'completed', NULL),
(40, 140, 57, 4, 1596.000, '0000-00-00 00:00:00', 'completed', NULL),
(41, 141, 54, 5, 1995.000, '0000-00-00 00:00:00', 'pending', NULL),
(42, 142, 56, 2, 1198.000, '0000-00-00 00:00:00', 'completed', NULL),
(43, 143, 52, 3, 897.000, '0000-00-00 00:00:00', 'pending', NULL),
(44, 144, 51, 2, 499.000, '0000-00-00 00:00:00', 'completed', NULL),
(45, 145, 50, 4, 3196.000, '0000-00-00 00:00:00', 'pending', NULL),
(46, 146, 49, 1, 2299.000, '0000-00-00 00:00:00', 'pending', NULL),
(47, 147, 56, 5, 1995.000, '0000-00-00 00:00:00', 'cancelled', NULL),
(48, 148, 48, 3, 2697.000, '0000-00-00 00:00:00', 'completed', NULL),
(49, 105, 66, 10, 5990.000, '0000-00-00 00:00:00', 'cancelled', '0000-00-00 00:00:00'),
(50, 105, 66, 10, 5990.000, '2025-04-17 10:44:28', 'pending', '2025-04-17 10:44:28'),
(51, 101, 59, 2, 240.000, '2025-04-17 10:50:07', 'pending', '2025-04-17 10:50:07'),
(52, 140, 56, 1, 248.900, '2025-04-17 10:52:28', 'pending', '2025-04-17 10:52:28'),
(53, 140, 56, 1, 224.100, '2025-04-17 10:55:01', 'pending', '2025-04-17 10:55:01'),
(54, 146, 90, 2, 192.000, '2025-04-17 11:16:51', 'pending', '2025-04-17 11:16:51'),
(55, 150, 93, 10, 3001.400, '2025-04-17 11:21:18', 'pending', '2025-04-17 11:21:18'),
(56, 151, 61, 5, 1242.500, '2025-04-17 14:46:59', 'completed', '2025-04-17 14:46:59'),
(57, 151, 64, 1, 959.400, '2025-04-17 14:47:32', 'completed', '2025-04-17 14:47:32'),
(58, 152, 93, 5, 1221.500, '2025-04-17 22:19:13', 'pending', '2025-04-17 22:19:13');

-- --------------------------------------------------------

--
-- Table structure for table `product_category`
--

CREATE TABLE `product_category` (
  `product_category_id` int(11) NOT NULL,
  `category` varchar(40) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_category`
--

INSERT INTO `product_category` (`product_category_id`, `category`) VALUES
(717, 'Automotive Products'),
(712, 'Baby & Childcare'),
(706, 'Beauty & Personal Care'),
(708, 'Books'),
(701, 'Clothing'),
(704, 'Electronics'),
(707, 'Food & Beverages'),
(713, 'Health & Wellness'),
(705, 'Home & Kitchen'),
(718, 'Household Cleaning'),
(703, 'Jewelry'),
(709, 'Pet Supplies'),
(702, 'Shoes'),
(710, 'Sports'),
(711, 'Toys & Games');

-- --------------------------------------------------------

--
-- Table structure for table `product_details`
--

CREATE TABLE `product_details` (
  `product_id` int(11) NOT NULL,
  `product_name` varchar(25) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `last_updates` datetime DEFAULT NULL,
  `r_product_category_id` int(11) NOT NULL,
  `stock_count` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_details`
--

INSERT INTO `product_details` (`product_id`, `product_name`, `description`, `price`, `last_updates`, `r_product_category_id`, `stock_count`) VALUES
(46, 'Men T-Shirt', 'Cotton slim-fit T-shirt.', 499.00, '2025-04-16 00:00:00', 701, 165),
(47, 'Women Dress', 'Floral knee-length dress.', 899.00, '2025-04-16 00:00:00', 701, 50),
(48, 'Running Shoes', 'Lightweight jogging shoes.', 1299.00, '2025-04-16 00:00:00', 702, 443),
(49, 'Casual Loafers', 'Men\'s brown leather loafers.', 1499.00, '2025-04-16 00:00:00', 702, 50),
(50, 'Gold Necklace', '22K gold traditional necklace.', 25499.00, '2025-04-16 00:00:00', 703, 226),
(51, 'Silver Ring', '925 sterling silver ring.', 1299.00, '2025-04-16 00:00:00', 703, 126),
(52, 'Smartphone', '6.5 display, 128GB storage.', 14999.00, '2025-04-16 00:00:00', 704, 357),
(53, 'Bluetooth Speaker', 'Waterproof, portable speaker.', 2299.00, '2025-04-16 00:00:00', 704, 50),
(54, 'Mixer Grinder', '750W heavy-duty motor.', 2899.00, '2025-04-16 00:00:00', 705, 256),
(55, 'Cookware Set', 'Non-stick 4-piece set.', 1999.00, '2025-04-16 00:00:00', 705, 106),
(56, 'Face Wash', 'Aloe vera face cleanser.', 249.00, '2025-04-16 00:00:00', 706, 357),
(57, 'Body Lotion', 'Moisturizing skin lotion.', 299.00, '2025-04-16 00:00:00', 706, 126),
(58, 'Instant Noodles', 'Spicy masala flavor.', 45.00, '2025-04-16 00:00:00', 707, 170),
(59, 'Organic Juice', '100% natural mixed fruit juice.', 120.00, '2025-04-16 00:00:00', 707, 50),
(60, 'Novel - Fiction', 'Mystery thriller best-seller.', 399.00, '2025-04-16 00:00:00', 708, 499),
(61, 'Educational Book', 'Class 10 Science guide.', 350.00, '2025-04-16 00:00:00', 708, 50),
(62, 'Dog Food', 'Chicken-flavored dry food.', 799.00, '2025-04-16 00:00:00', 709, 170),
(63, 'Cat Toy Set', 'Interactive toys for cats.', 399.00, '2025-04-16 00:00:00', 709, 126),
(64, 'Cricket Bat', 'Willow wood lightweight bat.', 1599.00, '2025-04-16 00:00:00', 710, 357),
(65, 'Football', 'FIFA standard size.', 999.00, '2025-04-16 00:00:00', 710, 106),
(66, 'Puzzle Game', '3D puzzle with 1000 pieces.', 599.00, '2025-04-16 00:00:00', 711, 256),
(67, 'Doll House', 'Mini wooden doll house.', 1999.00, '2025-04-16 00:00:00', 711, 50),
(68, 'Baby Diapers', 'Pack of 56 XL size diapers.', 799.00, '2025-04-16 00:00:00', 712, 357),
(69, 'Baby Shampoo', 'Tear-free baby shampoo.', 199.00, '2025-04-16 00:00:00', 712, 126),
(70, 'Multivitamin', 'Daily health multivitamins.', 499.00, '2025-04-16 00:00:00', 713, 226),
(71, 'Hand Sanitizer', '70% alcohol sanitizer.', 120.00, '2025-04-16 00:00:00', 713, 50),
(72, 'Car Shampoo', 'Foaming car wash solution.', 349.00, '2025-04-16 00:00:00', 717, 443),
(73, 'Car Perfume', 'Dashboard fragrance diffuser.', 199.00, '2025-04-16 00:00:00', 717, 50),
(74, 'Toilet Cleaner', 'Strong disinfectant formula.', 150.00, '2025-04-16 00:00:00', 718, 170),
(75, 'Floor Cleaner', 'Lavender-scented 1L cleaner.', 180.00, '2025-04-16 00:00:00', 718, 182),
(76, 'Women Jeans', 'High-waist stretch jeans.', 1099.00, '2025-04-16 00:00:00', 701, 357),
(77, 'Men Shorts', 'Cotton cargo shorts.', 799.00, '2025-04-16 00:00:00', 701, 50),
(78, 'Sports Shoes', 'Anti-slip running shoes.', 1599.00, '2025-04-16 00:00:00', 702, 256),
(79, 'Kids Sandals', 'Velcro strap sandals.', 499.00, '2025-04-16 00:00:00', 702, 50),
(80, 'Earrings', 'Diamond stud earrings.', 4999.00, '2025-04-16 00:00:00', 703, 413),
(81, 'Bracelet', 'Gold-plated stylish bracelet.', 1299.00, '2025-04-16 00:00:00', 703, 126),
(82, 'Smartwatch', 'Fitness tracker with heart monitor.', 3299.00, '2025-04-16 00:00:00', 704, 170),
(83, 'Earbuds', 'Wireless with charging case.', 1899.00, '2025-04-16 00:00:00', 704, 50),
(84, 'Air Fryer', 'Digital control air fryer.', 4499.00, '2025-04-16 00:00:00', 705, 443),
(85, 'Coffee Maker', '1.5L drip coffee machine.', 2899.00, '2025-04-16 00:00:00', 705, 106),
(86, 'Face Cream', 'Anti-aging cream 50ml.', 599.00, '2025-04-16 00:00:00', 706, 170),
(87, 'Hair Serum', 'Frizz control hair serum.', 499.00, '2025-04-16 00:00:00', 706, 126),
(88, 'Cereal Box', 'Multigrain breakfast cereal.', 275.00, '2025-04-16 00:00:00', 707, 357),
(89, 'Cooking Oil', 'Sunflower oil 1L.', 180.00, '2025-04-16 00:00:00', 707, 50),
(90, 'Comic Book', 'Adventure comic for kids.', 120.00, '2025-04-16 00:00:00', 708, 312),
(91, 'Exam Guide', 'Competitive exam preparation.', 599.00, '2025-04-16 00:00:00', 708, 50),
(92, 'Dog Collar', 'Adjustable dog collar.', 299.00, '2025-04-16 00:00:00', 709, 357),
(93, 'Pet Shampoo', 'Mild shampoo for pets.', 349.00, '2025-04-16 00:00:00', 709, 126),
(94, 'computer keyboard', 'keyboard', 200.00, '2025-04-17 00:00:00', 704, 500),
(98, 'keyboard', 'laptop key board', 700.00, '2025-04-17 00:00:00', 704, 400),
(99, 'Sun glasses', 'combo offer', 700.00, '2025-04-17 00:00:00', 706, 710);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `customer_details`
--
ALTER TABLE `customer_details`
  ADD PRIMARY KEY (`customer_id`),
  ADD UNIQUE KEY `phone_number` (`phone_number`);

--
-- Indexes for table `order_details`
--
ALTER TABLE `order_details`
  ADD PRIMARY KEY (`order_id`);

--
-- Indexes for table `product_category`
--
ALTER TABLE `product_category`
  ADD PRIMARY KEY (`product_category_id`),
  ADD UNIQUE KEY `category` (`category`);

--
-- Indexes for table `product_details`
--
ALTER TABLE `product_details`
  ADD PRIMARY KEY (`product_id`),
  ADD KEY `r_product_category_id` (`r_product_category_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `customer_details`
--
ALTER TABLE `customer_details`
  MODIFY `customer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=158;

--
-- AUTO_INCREMENT for table `order_details`
--
ALTER TABLE `order_details`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT for table `product_category`
--
ALTER TABLE `product_category`
  MODIFY `product_category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=719;

--
-- AUTO_INCREMENT for table `product_details`
--
ALTER TABLE `product_details`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=101;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `product_details`
--
ALTER TABLE `product_details`
  ADD CONSTRAINT `product_details_ibfk_1` FOREIGN KEY (`r_product_category_id`) REFERENCES `product_category` (`product_category_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
