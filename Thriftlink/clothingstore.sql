-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 03, 2026 at 11:16 AM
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
-- Database: `clothingstore`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbladmin`
--

CREATE TABLE `tbladmin` (
  `AdminID` int(11) NOT NULL,
  `AdminUsername` varchar(100) NOT NULL,
  `PasswordHash` varchar(255) NOT NULL,
  `CreatedAt` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbladmin`
--

INSERT INTO `tbladmin` (`AdminID`, `AdminUsername`, `PasswordHash`, `CreatedAt`) VALUES
(1, 'admin', '0192023a7bbd73250516f069df18b500', '2026-05-03 08:02:17'),
(2, 'superadmin', '4b51b9a0bfe69267577996e414fe2b37', '2026-05-03 08:02:17'),
(3, 'manager', 'f6146a517b1ab6297e32e9cd7be95460', '2026-05-03 08:02:17'),
(4, 'thriftadmin', '755863299f54ab5c1c9a16968b3cba1a', '2026-05-03 08:02:17'),
(5, 'sysadmin', 'b867bb484cbde22602707f051d2b237f', '2026-05-03 08:02:17');

-- --------------------------------------------------------

--
-- Table structure for table `tblclothes`
--

CREATE TABLE `tblclothes` (
  `ClothesID` int(11) NOT NULL,
  `SellerID` int(11) NOT NULL,
  `ItemName` varchar(200) NOT NULL,
  `Description` text DEFAULT NULL,
  `Price` decimal(10,2) NOT NULL,
  `Category` varchar(100) DEFAULT NULL,
  `Condition` enum('new','like new','good','fair','poor') DEFAULT 'good',
  `ImageURL` varchar(500) DEFAULT NULL,
  `DateListed` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblclothes`
--

INSERT INTO `tblclothes` (`ClothesID`, `SellerID`, `ItemName`, `Description`, `Price`, `Category`, `Condition`, `ImageURL`, `DateListed`) VALUES
(1, 2, 'Levi 501 Jeans', 'Classic straight-cut blue denim, size 32', 250.00, 'Bottoms', 'good', 'images/levi-jeans.jpg', '2026-05-03 08:02:45'),
(2, 2, 'Zara Floral Dress', 'Summer dress with floral print, size M', 180.00, 'Dresses', 'like new', 'images/floral-dress.jpg', '2026-05-03 08:02:45'),
(3, 4, 'Nike Air Max 90', 'Black sneakers, size 9, worn twice', 550.00, 'Shoes', 'like new', 'images/nike-airmax.jpg', '2026-05-03 08:02:45'),
(4, 4, 'H&M Oversized Hoodie', 'Grey cotton hoodie, size L', 130.00, 'Tops', 'good', 'images/hm-hoodie.jpg', '2026-05-03 08:02:45'),
(5, 7, 'Woolworths Blazer', 'Black formal blazer, size 40', 320.00, 'Outerwear', 'good', 'images/blazer.jpg', '2026-05-03 08:02:45'),
(6, 2, 'Cotton On T-Shirt Bundle', 'Set of 3 plain tees, size S', 90.00, 'Tops', 'fair', 'images/tshirt-bundle.jpg', '2026-05-03 08:02:45'),
(7, 4, 'Adidas Track Pants', 'Navy blue track pants, size M', 200.00, 'Bottoms', 'like new', 'images/adidas-pants.jpg', '2026-05-03 08:02:45');

-- --------------------------------------------------------

--
-- Table structure for table `tblmessage`
--

CREATE TABLE `tblmessage` (
  `MessageID` int(11) NOT NULL,
  `SenderID` int(11) NOT NULL,
  `ReceiverID` int(11) NOT NULL,
  `MessageContent` text NOT NULL,
  `DateSent` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblmessage`
--

INSERT INTO `tblmessage` (`MessageID`, `SenderID`, `ReceiverID`, `MessageContent`, `DateSent`) VALUES
(1, 1, 2, 'Hi, is the Levi jeans still available?', '2026-05-03 08:02:45'),
(2, 2, 1, 'Yes, still available! Would you like to buy?', '2026-05-03 08:02:45'),
(3, 3, 4, 'Are the Nike Air Max in good condition?', '2026-05-03 08:02:45'),
(4, 4, 3, 'Like new — only worn twice indoors.', '2026-05-03 08:02:45'),
(5, 5, 2, 'Can you do R150 for the floral dress?', '2026-05-03 08:02:45'),
(6, 2, 5, 'Best I can do is R170, deal?', '2026-05-03 08:02:45'),
(7, 1, 7, 'What size is the blazer exactly?', '2026-05-03 08:02:45'),
(8, 7, 1, 'It is a size 40, fits a medium-large build.', '2026-05-03 08:02:45'),
(9, 8, 9, 'Is the mini skirt stretchy?', '2026-05-03 08:02:45'),
(10, 9, 8, 'Yes, it has an elasticated waist band.', '2026-05-03 08:02:45'),
(11, 10, 11, 'Does the YD shirt come with any defects?', '2026-05-03 08:02:45'),
(12, 11, 10, 'No defects, only worn once to an interview.', '2026-05-03 08:02:45'),
(13, 12, 16, 'Is size 34 the only cargo pants size available?', '2026-05-03 08:02:45'),
(14, 16, 12, 'Yes, unfortunately that is the only size left.', '2026-05-03 08:02:45'),
(15, 14, 20, 'Can you combine shipping for the linen pants?', '2026-05-03 08:02:45'),
(16, 20, 14, 'I can offer R30 off if you collect in Pretoria.', '2026-05-03 08:02:45'),
(17, 15, 22, 'Are the New Balance 574 authentic?', '2026-05-03 08:02:45'),
(18, 22, 15, '100% authentic, bought from Sportscene.', '2026-05-03 08:02:45'),
(19, 17, 9, 'I love the denim jacket! Can you reserve it?', '2026-05-03 08:02:45'),
(20, 9, 17, 'I can hold it for 24 hours.', '2026-05-03 08:02:45'),
(21, 19, 27, 'Will the boots fit a wide foot?', '2026-05-03 08:02:45'),
(22, 27, 19, 'They run true to size, slightly wide fit.', '2026-05-03 08:02:45'),
(23, 21, 11, 'Is the bag dustbag included?', '2026-05-03 08:02:45'),
(24, 11, 21, 'Yes, dustbag and original packaging included.', '2026-05-03 08:02:45'),
(25, 23, 4, 'Do the sports bra cups run small?', '2026-05-03 08:02:45'),
(26, 4, 23, 'Yes, I recommend sizing up one.', '2026-05-03 08:02:45'),
(27, 25, 7, 'Can you post the maxi dress to Joburg?', '2026-05-03 08:02:45'),
(28, 7, 25, 'Sure, postage will be R80 extra.', '2026-05-03 08:02:45'),
(29, 26, 16, 'Is the sole worn on the Converse?', '2026-05-03 08:02:45'),
(30, 16, 26, 'Slightly worn but fully functional.', '2026-05-03 08:02:45');

-- --------------------------------------------------------

--
-- Table structure for table `tblorder`
--

CREATE TABLE `tblorder` (
  `OrderID` int(11) NOT NULL,
  `BuyerID` int(11) NOT NULL,
  `SellerID` int(11) NOT NULL,
  `ClothesID` int(11) NOT NULL,
  `PaymentStatus` enum('pending','paid','refunded') DEFAULT 'pending',
  `DeliveryStatus` enum('processing','shipped','delivered','cancelled') DEFAULT 'processing',
  `TransactionDate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblorder`
--

INSERT INTO `tblorder` (`OrderID`, `BuyerID`, `SellerID`, `ClothesID`, `PaymentStatus`, `DeliveryStatus`, `TransactionDate`) VALUES
(1, 1, 2, 1, 'paid', 'delivered', '2026-05-03 08:02:45'),
(2, 3, 4, 3, 'paid', 'shipped', '2026-05-03 08:02:45'),
(3, 5, 2, 2, 'pending', 'processing', '2026-05-03 08:02:45'),
(4, 1, 7, 5, 'paid', 'delivered', '2026-05-03 08:02:45'),
(5, 3, 2, 6, 'paid', 'processing', '2026-05-03 08:02:45'),
(6, 5, 4, 4, 'pending', 'processing', '2026-05-03 08:02:45'),
(7, 1, 4, 7, 'refunded', 'cancelled', '2026-05-03 08:02:45');

-- --------------------------------------------------------

--
-- Table structure for table `tbluser`
--

CREATE TABLE `tbluser` (
  `UserID` int(11) NOT NULL,
  `FullName` varchar(100) NOT NULL,
  `Email` varchar(150) NOT NULL,
  `PasswordHash` varchar(255) NOT NULL,
  `PhoneNumber` varchar(20) DEFAULT NULL,
  `Location` varchar(100) DEFAULT NULL,
  `AccountType` enum('buyer','seller') DEFAULT 'buyer',
  `IsVerified` tinyint(1) DEFAULT 0,
  `CreatedAt` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbluser`
--

INSERT INTO `tbluser` (`UserID`, `FullName`, `Email`, `PasswordHash`, `PhoneNumber`, `Location`, `AccountType`, `IsVerified`, `CreatedAt`) VALUES
(1, 'John Doe', 'j.doe@abc.co.za', 'b6fc8fdef4d807e921b1be61d4272491', '0712345678', 'Pretoria', 'buyer', 1, '2026-05-03 08:02:17'),
(2, 'Jane Smith', 'j.smith@gmail.com', '30f887de92856550eeeb9eb103ffb9f8', '0823456789', 'Johannesburg', 'seller', 1, '2026-05-03 08:02:17'),
(3, 'Koena Manoko', 'k.manoko@student.edu.za', 'ea650dfc11ba35ab16de045b8b1f7119', '0634567890', 'Pretoria', 'buyer', 1, '2026-05-03 08:02:17'),
(4, 'Tumi Nkosi', 't.nkosi@yahoo.com', 'e7b7fbf15ccb01d0c028e5fad94e6636', '0745678901', 'Cape Town', 'seller', 1, '2026-05-03 08:02:17'),
(5, 'Lerato Dlamini', 'l.dlamini@outlook.com', '563f3fe43773e5093ba4c83087b55277', '0856789012', 'Durban', 'buyer', 1, '2026-05-03 08:02:17'),
(6, 'Sipho Zulu', 's.zulu@webmail.co.za', 'e6f05efc5aa0364e1d9d662e62407a8d', '0967890123', 'Bloemfontein', 'buyer', 0, '2026-05-03 08:02:17'),
(7, 'Aisha Patel', 'a.patel@icloud.com', 'd4a55531b88946c3d46b01a654a08194', '0778901234', 'Port Elizabeth', 'seller', 1, '2026-05-03 08:02:17'),
(8, 'Rethabile Mokoena', 'r.mokoena@student.edu.za', '70a6c85b74b5ec196917193a4b1c3549', '0689012345', 'Johannesburg', 'buyer', 1, '2026-05-03 08:02:17'),
(9, 'Thabo Molefe', 't.molefe@gmail.com', '90f01925d5c708b95e2822f13d872e7f', '0790123456', 'Pretoria', 'seller', 1, '2026-05-03 08:02:17'),
(10, 'Nomsa Khumalo', 'n.khumalo@yahoo.co.za', 'a214abfb679aa927c2ef30d3adca5b71', '0801234567', 'Durban', 'buyer', 1, '2026-05-03 08:02:17'),
(11, 'Danika van Wyk', 'd.vanwyk@gmail.com', '7c1e3e1ffd359d2902438c58ef3ebf29', '0712340001', 'Cape Town', 'seller', 1, '2026-05-03 08:02:17'),
(12, 'Liam Hendricks', 'l.hendricks@icloud.com', '05abdbee0509ac3fdd89055ca6e3efea', '0823450002', 'Stellenbosch', 'buyer', 1, '2026-05-03 08:02:17'),
(13, 'Precious Dube', 'p.dube@webmail.co.za', '455c6469f56ad84710b2e6629830d7e0', '0934560003', 'Soweto', 'seller', 0, '2026-05-03 08:02:17'),
(14, 'Brandon Naidoo', 'b.naidoo@outlook.com', 'aaeaddc35b8e076a40dd346efdec15da', '0645670004', 'Durban', 'buyer', 1, '2026-05-03 08:02:17'),
(15, 'Zanele Sithole', 'z.sithole@student.edu.za', '64528bca46688d9ceb8e9289169b8dd2', '0756780005', 'Pietermaritzburg', 'buyer', 1, '2026-05-03 08:02:17'),
(16, 'Ethan Botha', 'e.botha@gmail.com', '73fc01b3a16ff21755e8d97c0f37417b', '0867890006', 'Bloemfontein', 'seller', 1, '2026-05-03 08:02:17'),
(17, 'Charity Banda', 'c.banda@yahoo.com', '88c1028c1894c43a329cd31716158b99', '0778900007', 'Polokwane', 'buyer', 0, '2026-05-03 08:02:17'),
(18, 'Kwame Asante', 'k.asante@gmail.com', 'd1bb038eb986d6c50de577eb5c0ee19f', '0689010008', 'Johannesburg', 'seller', 1, '2026-05-03 08:02:17'),
(19, 'Sasha Petersen', 's.petersen@icloud.com', '2f2965c7ff9039fe2cf110201e9e2997', '0790120009', 'George', 'buyer', 1, '2026-05-03 08:02:17'),
(20, 'Mpho Ramathe', 'm.ramathe@student.edu.za', 'f0bed75a993d5436517e62165914ae67', '0801230010', 'Pretoria', 'seller', 1, '2026-05-03 08:02:17'),
(21, 'Caitlin Oliver', 'c.oliver@gmail.com', 'f390c52cb7eacd95dc9d33f3356984b4', '0712340011', 'Cape Town', 'buyer', 1, '2026-05-03 08:02:17'),
(22, 'Yusuf Adams', 'y.adams@webmail.co.za', 'bad5a2622e177b5fb0d1990f45ac5378', '0823450012', 'Cape Town', 'seller', 1, '2026-05-03 08:02:17'),
(23, 'Ntombi Cele', 'n.cele@outlook.com', '5221c9edddcb2536615622170f96a3df', '0934560013', 'Durban', 'buyer', 1, '2026-05-03 08:02:17'),
(24, 'Ryan Swart', 'r.swart@gmail.com', 'ccce853270b107c4059c2565c0efa1b7', '0645670014', 'Port Elizabeth', 'seller', 0, '2026-05-03 08:02:17'),
(25, 'Fatima Vally', 'f.vally@icloud.com', 'f361d18343099565d034c6187ca98321', '0756780015', 'Johannesburg', 'buyer', 1, '2026-05-03 08:02:17'),
(26, 'Neo Ramaphosa', 'n.ramaphosa@student.edu.za', '77d3de728db9729ac4a816844b794f55', '0867890016', 'Pretoria', 'buyer', 1, '2026-05-03 08:02:17'),
(27, 'Isabelle Gerber', 'i.gerber@yahoo.com', '6c6f9b746bdffc28ce6d66dd7a29f7fd', '0778900017', 'Stellenbosch', 'seller', 1, '2026-05-03 08:02:17'),
(28, 'Lungelo Ndlovu', 'l.ndlovu@gmail.com', '6843fbf2ec000f9d4366a0fb0d114977', '0689010018', 'Pietermaritzburg', 'buyer', 1, '2026-05-03 08:02:17'),
(29, 'Tamar Jacobs', 't.jacobs@webmail.co.za', '17ed0d0df9455c6fd95d70ba63d6d29c', '0790120019', 'Cape Town', 'seller', 0, '2026-05-03 08:02:17'),
(30, 'Rendani Mulaudzi', 'r.mulaudzi@student.edu.za', 'ffbd318d2fc507893af0c50b23542924', '0801230020', 'Polokwane', 'buyer', 1, '2026-05-03 08:02:17');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbladmin`
--
ALTER TABLE `tbladmin`
  ADD PRIMARY KEY (`AdminID`),
  ADD UNIQUE KEY `AdminUsername` (`AdminUsername`);

--
-- Indexes for table `tblclothes`
--
ALTER TABLE `tblclothes`
  ADD PRIMARY KEY (`ClothesID`),
  ADD KEY `SellerID` (`SellerID`);

--
-- Indexes for table `tblmessage`
--
ALTER TABLE `tblmessage`
  ADD PRIMARY KEY (`MessageID`),
  ADD KEY `SenderID` (`SenderID`),
  ADD KEY `ReceiverID` (`ReceiverID`);

--
-- Indexes for table `tblorder`
--
ALTER TABLE `tblorder`
  ADD PRIMARY KEY (`OrderID`),
  ADD KEY `BuyerID` (`BuyerID`),
  ADD KEY `SellerID` (`SellerID`),
  ADD KEY `ClothesID` (`ClothesID`);

--
-- Indexes for table `tbluser`
--
ALTER TABLE `tbluser`
  ADD PRIMARY KEY (`UserID`),
  ADD UNIQUE KEY `Email` (`Email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbladmin`
--
ALTER TABLE `tbladmin`
  MODIFY `AdminID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tblclothes`
--
ALTER TABLE `tblclothes`
  MODIFY `ClothesID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tblmessage`
--
ALTER TABLE `tblmessage`
  MODIFY `MessageID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `tblorder`
--
ALTER TABLE `tblorder`
  MODIFY `OrderID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tbluser`
--
ALTER TABLE `tbluser`
  MODIFY `UserID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tblclothes`
--
ALTER TABLE `tblclothes`
  ADD CONSTRAINT `tblclothes_ibfk_1` FOREIGN KEY (`SellerID`) REFERENCES `tbluser` (`UserID`) ON DELETE CASCADE;

--
-- Constraints for table `tblmessage`
--
ALTER TABLE `tblmessage`
  ADD CONSTRAINT `tblmessage_ibfk_1` FOREIGN KEY (`SenderID`) REFERENCES `tbluser` (`UserID`) ON DELETE CASCADE,
  ADD CONSTRAINT `tblmessage_ibfk_2` FOREIGN KEY (`ReceiverID`) REFERENCES `tbluser` (`UserID`) ON DELETE CASCADE;

--
-- Constraints for table `tblorder`
--
ALTER TABLE `tblorder`
  ADD CONSTRAINT `tblorder_ibfk_1` FOREIGN KEY (`BuyerID`) REFERENCES `tbluser` (`UserID`) ON DELETE CASCADE,
  ADD CONSTRAINT `tblorder_ibfk_2` FOREIGN KEY (`SellerID`) REFERENCES `tbluser` (`UserID`) ON DELETE CASCADE,
  ADD CONSTRAINT `tblorder_ibfk_3` FOREIGN KEY (`ClothesID`) REFERENCES `tblclothes` (`ClothesID`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
