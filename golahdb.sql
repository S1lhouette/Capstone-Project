-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 01, 2025 at 09:46 AM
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
-- Database: `golahdb`
--
CREATE DATABASE IF NOT EXISTS `golahdb` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `golahdb`;

-- --------------------------------------------------------

--
-- Table structure for table `attractionspot`
--

CREATE TABLE `attractionspot` (
  `spotID` varchar(11) NOT NULL,
  `userIDadmin` varchar(11) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `picture` longtext DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attractionspot`
--

INSERT INTO `attractionspot` (`spotID`, `userIDadmin`, `city`, `description`, `picture`) VALUES
('SPOT0000002', 'U000000001', 'Johor', 'Discover Johor, Malaysia\'s southern gateway, a vibrant state where modernity meets natural splendor. From thrilling theme parks like LEGOLAND Malaysia and Desaru Coast to pristine islands off Mersing, and the lush rainforests of Endau-Rompin National Park, Johor offers an adventure for every traveler. Explore its rich heritage in Johor Bahru, indulge in delicious local cuisine, and enjoy duty-free shopping. Johor is a perfect blend of excitement, nature, and culture.', '[\"\\/Capstone\\/uploads\\/attraction_images\\/attraction_6863453c0b29d.jpg\"]'),
('SPOT0000003', 'U000000001', 'Pahang', 'Pahang, the largest state in Peninsular Malaysia, is a treasure trove of natural wonders. Ascend to the cool heights of Genting Highlands for entertainment and resorts, or explore the rolling tea plantations and temperate climate of Cameron Highlands. Venture into Taman Negara, one of the world\'s oldest rainforests, for unparalleled wildlife encounters. Along its eastern coast, discover charming fishing villages and beautiful beaches like Cherating, offering serene getaways. Pahang is an ideal destination for nature lovers, adventure seekers, and those looking for a refreshing escape.', '[\"\\/Capstone\\/uploads\\/attraction_images\\/attraction_686345952aef3.jpg\"]'),
('SPOT0000004', 'U000000001', 'Klang Valley', 'The dynamic Klang Valley, anchored by the bustling capital Kuala Lumpur, is the vibrant pulse of Malaysia. Here, iconic skyscrapers like the Petronas Twin Towers pierce the skyline, alongside historical landmarks and diverse cultural enclaves. Immerse yourself in a world of endless shopping, tantalizing international and local cuisines, and a thriving arts and entertainment scene. With its efficient public transport and modern amenities, the Klang Valley offers an exhilarating urban adventure where tradition seamlessly blends with innovation.', '[\"\\/Capstone\\/uploads\\/attraction_images\\/attraction_6863475fabc32.jpg\"]'),
('SPOT0000005', 'U000000001', 'Sabah', 'Embark on an extraordinary adventure to Borneo Malaysia, encompassing the states of Sabah and Sarawak. Here, ancient rainforests meet pristine islands, offering unparalleled natural beauty and incredible biodiversity. Conquer Southeast Asia\'s highest peak, Mount Kinabalu, in Sabah, or explore the awe-inspiring caves of Mulu National Park in Sarawak. Encounter iconic wildlife, including orangutans, discover vibrant indigenous cultures, and relax on stunning tropical beaches. Borneo Malaysia promises an unforgettable journey into the heart of nature and authentic heritage.\r\n', '[\"\\/Capstone\\/uploads\\/attraction_images\\/attraction_686347b897e30.jpg\"]'),
('SPOT0000006', 'U000000001', 'Penang', 'Step into Penang, often hailed as the \'Pearl of the Orient,\' where old-world charm meets modern vibrancy. Its capital, George Town, is a UNESCO World Heritage Site, famed for its beautifully preserved colonial architecture, captivating street art, and a rich blend of cultures. Prepare your taste buds for a culinary adventure – Penang is a world-renowned food paradise, especially celebrated for its incredible street food. From historical temples and bustling markets to scenic beaches and the cool summit of Penang Hill, this island gem offers a feast for the senses and soul.', '[\"\\/Capstone\\/uploads\\/attraction_images\\/attraction_686347d1261de.jpg\"]');

--
-- Triggers `attractionspot`
--
DELIMITER $$
CREATE TRIGGER `before_insert_attractionspot` BEFORE INSERT ON `attractionspot` FOR EACH ROW BEGIN
  DECLARE next_id INT;
  SET next_id = 1;
  
  SELECT IFNULL(MAX(CAST(SUBSTRING(spotID, 5) AS UNSIGNED)), 0) + 1 INTO next_id 
  FROM attractionspot;
  
  SET NEW.spotID = CONCAT('SPOT', LPAD(next_id, 7, '0'));
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `booking`
--

CREATE TABLE `booking` (
  `bookingID` varchar(11) NOT NULL,
  `userIDtourist` varchar(11) DEFAULT NULL,
  `tripID` varchar(11) DEFAULT NULL,
  `status` enum('Completed','Pending','Confirmed','Cancelled') NOT NULL DEFAULT 'Pending',
  `adultNum` int(11) DEFAULT NULL,
  `elderlyNum` int(11) DEFAULT NULL,
  `childNum` int(11) DEFAULT NULL,
  `startDate` date DEFAULT NULL,
  `endDate` date DEFAULT NULL,
  `requestTime` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `booking`
--

INSERT INTO `booking` (`bookingID`, `userIDtourist`, `tripID`, `status`, `adultNum`, `elderlyNum`, `childNum`, `startDate`, `endDate`, `requestTime`) VALUES
('B0000000001', 'U000000007', 'TRIP0000015', 'Completed', 2, 2, 0, '2025-07-10', '2025-07-11', '2025-07-01 05:52:42'),
('B0000000002', 'U000000007', 'TRIP0000019', 'Confirmed', 10, 4, 3, '2025-09-10', '2025-09-14', '2025-07-01 05:56:18'),
('B0000000003', 'U000000007', 'TRIP0000041', 'Pending', 2, 0, 2, '2025-08-29', '2025-08-31', '2025-07-01 05:58:29'),
('B0000000004', 'U000000006', 'TRIP0000004', 'Confirmed', 10, 2, 0, '2025-08-02', '2025-08-03', '2025-07-01 05:59:56'),
('B0000000005', 'U000000006', 'TRIP0000007', 'Pending', 3, 2, 2, '2025-10-04', '2025-10-05', '2025-07-01 06:00:43'),
('B0000000006', 'U000000006', 'TRIP0000013', 'Pending', 4, 0, 2, '2025-12-13', '2025-12-13', '2025-07-01 06:01:33'),
('B0000000007', 'U000000008', 'TRIP0000033', 'Cancelled', 2, 0, 0, '2025-07-02', '2025-07-02', '2025-07-01 07:44:38'),
('B0000000008', 'U000000011', 'TRIP0000029', 'Pending', 2, 0, 0, '2025-07-26', '2025-07-27', '2025-07-01 07:49:05'),
('B0000000009', 'U000000007', 'TRIP0000011', 'Completed', 2, 2, 2, '2025-07-02', '2025-07-02', '2025-07-01 09:20:12'),
('B0000000010', 'U000000006', 'TRIP0000001', 'Completed', 2, 2, 0, '2025-07-03', '2025-07-04', '2025-07-01 09:21:30'),
('B0000000011', 'U000000006', 'TRIP0000009', 'Completed', 5, 0, 3, '2025-07-05', '2025-07-06', '2025-07-01 09:22:20');

--
-- Triggers `booking`
--
DELIMITER $$
CREATE TRIGGER `before_insert_booking` BEFORE INSERT ON `booking` FOR EACH ROW BEGIN
  DECLARE next_id INT;
  SET next_id = 1;
  
  SELECT IFNULL(MAX(CAST(SUBSTRING(bookingID, 2) AS UNSIGNED)), 0) + 1 INTO next_id 
  FROM booking;
  
  SET NEW.bookingID = CONCAT('B', LPAD(next_id, 10, '0'));
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `favourite`
--

CREATE TABLE `favourite` (
  `favouriteID` varchar(11) NOT NULL,
  `userID` varchar(11) NOT NULL,
  `tripID` varchar(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `favourite`
--

INSERT INTO `favourite` (`favouriteID`, `userID`, `tripID`) VALUES
('FAV00000001', 'U000000007', 'TRIP0000026'),
('FAV00000002', 'U000000007', 'TRIP0000041'),
('FAV00000003', 'U000000007', 'TRIP0000015'),
('FAV00000004', 'U000000007', 'TRIP0000019'),
('FAV00000005', 'U000000011', 'TRIP0000029');

--
-- Triggers `favourite`
--
DELIMITER $$
CREATE TRIGGER `before_insert_favourite` BEFORE INSERT ON `favourite` FOR EACH ROW BEGIN
  DECLARE next_id INT;
  SET next_id = 1;
  
  SELECT IFNULL(MAX(CAST(SUBSTRING(favouriteID, 4) AS UNSIGNED)), 0) + 1 INTO next_id 
  FROM favourite;
  
  SET NEW.favouriteID = CONCAT('FAV', LPAD(next_id, 8, '0'));
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `itineraryitems`
--

CREATE TABLE `itineraryitems` (
  `itemID` varchar(11) NOT NULL,
  `tripID` varchar(11) DEFAULT NULL,
  `dayLabel` varchar(100) DEFAULT NULL,
  `activityText` text DEFAULT NULL,
  `position` int(11) DEFAULT NULL,
  `time` varchar(100) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `latitude` double DEFAULT NULL,
  `longitude` double DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `itineraryitems`
--

INSERT INTO `itineraryitems` (`itemID`, `tripID`, `dayLabel`, `activityText`, `position`, `time`, `location`, `description`, `latitude`, `longitude`) VALUES
('ITEM0000001', 'TRIP0000001', 'Day 1', 'Breakfast at Sai Kee Kopi 434', 1, '09:00', '121, Jalan Maharani, 84000 Muar, Johor', 'Famous for its Elephant brand coffee; try the local kopi-o and roti bakar.', NULL, NULL),
('ITEM0000002', 'TRIP0000001', 'Day 1', 'Visit Muar Clock Tower & Town Walk', 2, '10:30', 'Jalan Othman, Bandar Maharani', 'A symbol of Muar, near Sultan Ibrahim Jamek Mosque; explore murals around the town.', NULL, NULL),
('ITEM0000003', 'TRIP0000001', 'Day 1', 'Lunch at Chung Hwa Restaurant', 3, '12:00', '41, Jalan Ali, 84000 Muar', 'Local restaurant well-known for authentic Johorean dishes(otak-otak & mee bandung).', NULL, NULL),
('ITEM0000004', 'TRIP0000001', 'Day 1', 'Check-in + Rest', 4, '13:30', 'Muo Boutique Hotel or Classic Hotel', 'Relax & freshen up', NULL, NULL),
('ITEM0000005', 'TRIP0000001', 'Day 1', 'Tanjung Emas Park', 5, '15:00', 'Tanjung Emas, 84000 Muar', 'Scenic park along the Muar River with ferry rides and a view of mangroves.', NULL, NULL),
('ITEM0000006', 'TRIP0000001', 'Day 1', 'Street Art Hunt & Kuih Shopping', 6, '16:30', 'Jalan Yahya & nearby', 'Explore Jalan Yahya mural street and grab local kuih from “Kedai Kek Hock Kee”', NULL, NULL),
('ITEM0000007', 'TRIP0000001', 'Day 1', 'Dinner at Glutton Street (Jalan Haji Abu)', 7, '18:00', 'Jalan Haji Abu', 'Try satay, wantan mee, fried oyster, carrot cake, and more at this vibrant street.', NULL, NULL),
('ITEM0000008', 'TRIP0000001', 'Day 1', 'Muar River Cruise', 8, '20:00', 'Tanjung Emas Jetty', 'Enjoy sunset views and riverside lights (available on weekends/holidays).', NULL, NULL),
('ITEM0000009', 'TRIP0000001', 'Day 2', 'Breakfast at Ah Niu Handmade Pau', 9, '08:30', 'Jalan Bentayan, 84000 Muar', 'Try local steamed buns and dim sum.', NULL, NULL),
('ITEM0000010', 'TRIP0000001', 'Day 2', 'Sultan Ibrahim Jamek Mosque Visit', 10, '09:30', 'Jalan Petri, 84000 Muar', 'Iconic colonial-era mosque beside the river with Moorish and Western architecture.', NULL, NULL),
('ITEM0000011', 'TRIP0000001', 'Day 2', 'Visit Don Hu Jurassic Garden', 11, '10:15', 'Jalan Pintasan Muar, Parit Jawa', 'Family-friendly dinosaur-themed park', NULL, NULL),
('ITEM0000012', 'TRIP0000001', 'Day 2', 'Lunch at Asam Pedas Parit Jawa', 12, '13:30', 'Parit Jawa, Muar', 'Try the famous spicy & sour asam pedas with stingray or ikan pari.', NULL, NULL),
('ITEM0000013', 'TRIP0000001', 'Day 2', 'Buy Local Products at Muar Yuen Fatt Biscuit Shop', 13, '15:00', '147, Jalan Maharani, Muar', 'Get famous Xiang Bing (fragrant biscuits) and other local snacks.', NULL, NULL),
('ITEM0000014', 'TRIP0000002', 'Day 1', 'Breakfast at Restoran Hua Mui (Since 1946)', NULL, '09:00', '131, Jalan Trus, Bandar Johor Bahru', 'Classic Hainanese toast, coffee, and chicken chop.', NULL, NULL),
('ITEM0000015', 'TRIP0000002', 'Day 1', 'Visit Johor Bahru Chinese Heritage Museum', NULL, '10:30', '42, Jalan Ibrahim, Bandar JB', 'Learn JB’s Chinese settlement history through photos and artifacts.', NULL, NULL),
('ITEM0000016', 'TRIP0000002', 'Day 1', 'Lunch at IT Roo Café', NULL, '12:00', 'Jalan Dhoby', 'Award-winning chicken chop, local Western-Malay fusion.', NULL, NULL),
('ITEM0000017', 'TRIP0000002', 'Day 1', 'Explore JB Old Town & Jalan Dhoby', NULL, '13:30', 'Chaiwalla Container Café, Roost Repurposed, Shakespeare Milkshakes', 'Murals, vintage shops, souvenir stores, and local desserts.', NULL, NULL),
('ITEM0000018', 'TRIP0000002', 'Day 1', 'Check-in + Rest', NULL, '15:30', 'Amari JB / Holiday Villa / Suasana Suites', 'Rest for 2 hours.', NULL, NULL),
('ITEM0000019', 'TRIP0000002', 'Day 1', 'Dinner at Medan Selera Meldrum Walk', NULL, '18:00', 'Jalan Wong Ah Fook', 'Hidden food street behind Jalan Wong Ah Fook – satay, grilled fish, nasi lemak.', NULL, NULL),
('ITEM0000020', 'TRIP0000002', 'Day 1', 'Stroll at JB Waterfront or R&F Marina', NULL, '20:00', 'JB Waterfront', 'Chill walk with sunset views, cafés, bars, and nightlife', NULL, NULL),
('ITEM0000021', 'TRIP0000002', 'Day 2', 'Breakfast at Hotel / Kin Wah Coffee Shop', NULL, '08:30', 'Jalan Tan Hiok Nee', 'Nasi lemak, half-boiled eggs, kopi.', NULL, NULL),
('ITEM0000022', 'TRIP0000002', 'Day 2', 'LEGOLAND Malaysia', NULL, '09:30', 'Nusajaya, Iskandar Puteri', 'Theme park with rides, water park, and SEA LIFE aquarium.', NULL, NULL),
('ITEM0000023', 'TRIP0000002', 'Day 2', 'Late Lunch / Snack at The Mall, Mid Valley Southkey', NULL, '15:30', 'Mid Valley Southkey', 'Modern shopping mall with cafes, restaurants, and stores.', NULL, NULL),
('ITEM0000024', 'TRIP0000002', 'Day 2', 'Dinner at Warung Saga', NULL, '18:00', 'Jalan Mahmoodiah', 'Malay-style kampung dishes in a vintage political-themed eatery.', NULL, NULL),
('ITEM0000025', 'TRIP0000002', 'Day 2', 'Toppen Shopping Centre Rooftop (The Topp)', NULL, '20:00', 'The Topp', 'Open-air rooftop park, lights, skate park, and family zones.', NULL, NULL),
('ITEM0000026', 'TRIP0000002', 'Day 3', 'Breakfast at Bukit Chagar Hawker Centre', NULL, '08:30', 'Bukit Chagar Hawker Centre', 'Roti canai, lontong kering, Johor laksa, and kopi.', NULL, NULL),
('ITEM0000027', 'TRIP0000002', 'Day 3', 'Sultan Abu Bakar State Mosque Visit', NULL, '10:00', 'Jalan Gertak Merah', 'Stunning Victorian-Moorish mosque on a hilltop with sea view.', NULL, NULL),
('ITEM0000028', 'TRIP0000002', 'Day 3', 'Visit to Kilang Bateri (Local Creative Hub)', NULL, '11:00', 'Jalan Tampoi', 'Artisanal market with local clothing, coffee, snaks, and indie goods...', NULL, NULL),
('ITEM0000029', 'TRIP0000002', 'Day 3', 'Lunch at Banana Leaf Restaurant (Sri Alam / Sri Tebrau)', NULL, '13:00', 'Sri Alam / Sri Tebrau', 'Authentic Indian cuisine on banana leaves.', NULL, NULL),
('ITEM0000030', 'TRIP0000002', 'Day 3', 'Last-Minute Shopping at Johor Premium Outlets', NULL, '14:30', 'Kulai (30-min drive)', 'Branded goods at factory prices (Coach, Nike, Levi’s, etc.).', NULL, NULL),
('ITEM0000031', 'TRIP0000003', 'Day 1', 'Breakfast at Restoran Selera Rasa Segar', 1, '09:00', 'Jalan Niaga Utama, Kota Tinggi', 'Local nasi lemak, mee rebus, and hot kopi kampung.', NULL, NULL),
('ITEM0000032', 'TRIP0000003', 'Day 1', 'Kota Tinggi Waterfalls', 2, '10:00', 'Jalan Tepi Sungai, Kampung Johor Lama', 'Floating riverside restaurant offering fresh seafood and Malay dishes.', NULL, NULL),
('ITEM0000033', 'TRIP0000003', 'Day 1', 'Visit Kota Tinggi Museum', 3, '14:00', 'Kota Tinggi Town', 'Small but rich museum showcasing Johor Sultanate history and local heritage.', NULL, NULL),
('ITEM0000034', 'TRIP0000003', 'Day 1', 'Check-in + Rest', 4, '15:00', 'Mayres Hotel Kota Tinggi or Kota Rainforest Resort', 'Rest for 2 hours.', NULL, NULL),
('ITEM0000035', 'TRIP0000003', 'Day 1', 'Kota Tinggi Firefly River Cruise', 5, '17:00', 'Kampung Rengit, Kota Tinggi Firefly Park', 'Magical evening boat ride to witness glowing fireflies in mangrove surroundings.', NULL, NULL),
('ITEM0000036', 'TRIP0000003', 'Day 1', 'Dinner at D’Terapung BBQ & Steamboat', 6, '18:00', 'Near Firefly Park', 'Open-air BBQ dinner by the water; seafood, grilled chicken, and more.', NULL, NULL),
('ITEM0000037', 'TRIP0000003', 'Day 2', 'Breakfast at local warung ', 7, '08:00', 'Any warung', 'Enjoy traditional kampung-style breakfast like roti canai, lontong, and teh tarik.', NULL, NULL),
('ITEM0000038', 'TRIP0000003', 'Day 2', 'Tanjung Balau Fishermen Museum', 8, '09:30', '40 mins from Kota Tinggi, toward Desaru', 'Learn about Johor\\\'s fishing culture, boat models, and folklore.', NULL, NULL),
('ITEM0000039', 'TRIP0000003', 'Day 2', 'Short visit to Desaru Beach', 9, '11:00', 'Desaru Beach', 'Relax or walk along the beach; optional ATV or horse rides.', NULL, NULL),
('ITEM0000040', 'TRIP0000003', 'Day 2', 'Lunch at Nelayan Seafood by the Coast', 10, '12:30', 'Nelayan Seafood', 'Fresh seafood with beachside view near Desaru or Sedili.', NULL, NULL),
('ITEM0000120', 'TRIP0000010', 'Day 1', 'Ferry to Redang', 1, '09:00', 'Shahbandar Jetty', 'Depart from Kuala Terengganu Jetty to Pulau Redang', NULL, NULL),
('ITEM0000121', 'TRIP0000010', 'Day 1', 'Arrival & Check-in', 2, '11:00', 'Redang Island Resort', 'Arrival, welcome drink, and resort check-in', NULL, NULL),
('ITEM0000122', 'TRIP0000010', 'Day 1', 'Lunch', 3, '12:30', 'Island Café', 'Buffet lunch at resort', NULL, NULL),
('ITEM0000123', 'TRIP0000010', 'Day 1', 'Guided Snorkeling Trip', 4, '14:00', 'Marine Park Zone', 'Explore coral reefs and marine life (mask & vest provided)', NULL, NULL),
('ITEM0000124', 'TRIP0000010', 'Day 1', 'Free Time', 5, '16:00', 'Pasir Panjang Beach', 'Beach volleyball, kayaking, or chill on the beach', NULL, NULL),
('ITEM0000125', 'TRIP0000010', 'Day 1', 'BBQ Dinner', 6, '19:00', 'Resort Dining Area', 'Island-style BBQ dinner with live music', NULL, NULL),
('ITEM0000126', 'TRIP0000010', 'Day 2', 'Sunrise Walk', 7, '06:30', 'Teluk Dalam', 'Optional walk to enjoy sunrise and beach breeze', NULL, NULL),
('ITEM0000127', 'TRIP0000010', 'Day 2', 'Breakfast', 8, '08:00', 'Island Café', 'Buffet breakfast at resort', NULL, NULL),
('ITEM0000128', 'TRIP0000010', 'Day 2', 'Snorkeling Round 2', 9, '10:00', 'Turtle Bay', 'Second snorkeling trip (different reef spot)', NULL, NULL),
('ITEM0000129', 'TRIP0000010', 'Day 2', 'Check-out', 10, '12:00', 'Resort Lobby', 'Pack up and prepare for ferry back', NULL, NULL),
('ITEM0000130', 'TRIP0000010', 'Day 2', 'Ferry Departure', 11, '13:00', 'Shahbandar Jetty', 'Ferry returns to mainland Terengganu', NULL, NULL),
('ITEM0000131', 'TRIP0000011', 'Day 1', 'Arrival & Briefing', 1, '09:00', 'Jalan Kampung Cina', 'Meet at Chinatown arch, short briefing by guide', NULL, NULL),
('ITEM0000132', 'TRIP0000011', 'Day 1', 'Dukduk Car Ride', 2, '09:30', 'Chinatown streets', 'Ride the traditional colorful “dukduk” motor trishaw', NULL, NULL),
('ITEM0000133', 'TRIP0000011', 'Day 1', 'Umbrella Walkway', 3, '10:00', 'Jalan Kampung Cina Alleyway', 'Take photos under the vibrant umbrella alley', NULL, NULL),
('ITEM0000134', 'TRIP0000011', 'Day 1', 'Turtle Mural Wall', 4, '10:30', 'Turtle Alley (off Chinatown)', 'Visit and snap pictures with the famous Terengganu turtle mural', NULL, NULL),
('ITEM0000135', 'TRIP0000011', 'Day 1', 'Cultural Shop Visit', 5, '11:00', 'Along Chinatown', 'Browse local Chinese medicine halls, antique shops, snacks', NULL, NULL),
('ITEM0000136', 'TRIP0000011', 'Day 1', 'Lunch', 6, '12:00', 'Local Café', 'Local Chinese-Muslim lunch with Hainan chicken or laksa', NULL, NULL),
('ITEM0000137', 'TRIP0000011', 'Day 1', 'Souvenir Time', 7, '13:30', 'Chinatown Craft Shops', 'Buy handmade crafts or turtle-themed souvenirs', NULL, NULL),
('ITEM0000138', 'TRIP0000011', 'Day 1', 'Free & Easy', 8, '14:30', 'Chinatown', 'Free time for coffee, snack, or explore more alleys', NULL, NULL),
('ITEM0000139', 'TRIP0000011', 'Day 1', 'End of Trip', 9, '15:30', 'Chinatown Arch', 'Group photo and tour wrap-up', NULL, NULL),
('ITEM0000140', 'TRIP0000012', 'Day 1', 'Meet-up & Briefing', 1, '09:00', 'Terengganu Drawbridge', 'Meet at drawbridge entrance, short tour briefing', NULL, NULL),
('ITEM0000141', 'TRIP0000012', 'Day 1', 'Drawbridge Walk & View', 2, '09:15', 'Terengganu Drawbridge', 'Walk across the bridge, take photos of river and architecture', NULL, NULL),
('ITEM0000142', 'TRIP0000012', 'Day 1', 'Visit Floating Mosque', 3, '10:00', 'Masjid Tengku Tengah Zaharah', 'Visit the famous mosque floating on the lagoon', NULL, NULL),
('ITEM0000143', 'TRIP0000012', 'Day 1', 'Crystal Mosque Visit', 4, '11:30', 'Masjid Kristal, Taman Tamadun Islam', 'Visit the glass-domed mosque and Islamic Civilization Park', NULL, NULL),
('ITEM0000144', 'TRIP0000012', 'Day 1', 'Lunch by the River', 5, '12:30', 'TTI River Café', 'Local lunch with view of the Terengganu River', NULL, NULL),
('ITEM0000145', 'TRIP0000012', 'Day 1', 'Masjid Abidin (White Mosque)', 6, '14:00', 'Masjid Abidin', 'Explore the oldest royal mosque in Terengganu', NULL, NULL),
('ITEM0000146', 'TRIP0000012', 'Day 1', 'End of Tour', 7, '15:00', 'City Center', 'Group photo and drop-off', NULL, NULL),
('ITEM0000147', 'TRIP0000013', 'Day 1', 'Departure', 1, '08:00', 'Kuching', 'Pickup from Kuching City', NULL, NULL),
('ITEM0000148', 'TRIP0000013', 'Day 1', 'Orangutan Encounter', 2, '09:00', 'Observe semi-wild orangutans during feeding', 'Observe semi-wild orangutans during feeding', NULL, NULL),
('ITEM0000149', 'TRIP0000013', 'Day 1', 'Proboscis Monkey Trail', 3, '11:00', 'Bako National Park', 'Guided walk to spot rare proboscis monkeys', NULL, NULL),
('ITEM0000150', 'TRIP0000013', 'Day 1', 'Picnic Lunch', 4, '13:00', 'Bako Beach', 'Enjoy lunch surrounded by coastal jungle vibes', NULL, NULL),
('ITEM0000151', 'TRIP0000013', 'Day 1', 'Hornbill Spotting', 5, '14:30', 'Bako Jungle Trail', 'Look out for hornbills and other exotic birds', NULL, NULL),
('ITEM0000152', 'TRIP0000013', 'Day 1', 'Return to City', 6, '16:30', 'Kuching', 'End of tour and transfer back to hotel', NULL, NULL),
('ITEM0000153', 'TRIP0000014', 'Day 1', 'Cultural Village Tour', 1, '09:00', 'Sarawak Cultural Village', 'Hands-on experience with Sarawak’s traditional ethnic homes', NULL, NULL),
('ITEM0000154', 'TRIP0000014', 'Day 1', 'Cave Exploration', 2, '11:30', 'Wind/Fairy Cave, Bau', 'Explore limestone formations in a majestic natural cave', NULL, NULL),
('ITEM0000155', 'TRIP0000014', 'Day 1', 'Local Lunch', 3, '13:00', 'Bau Town', 'Traditional Sarawak lunch in a nearby kampung eatery', NULL, NULL),
('ITEM0000156', 'TRIP0000014', 'Day 1', 'Jungle Waterfall Hike', 4, '14:30', 'Kubah or Matang', 'Light trek to enjoy a scenic jungle waterfall', NULL, NULL),
('ITEM0000157', 'TRIP0000014', 'Day 1', 'Return Trip', 5, '16:30', 'Kuching', 'Head back to Kuching', NULL, NULL),
('ITEM0000158', 'TRIP0000015', 'Day 1', 'Departure to Basecamp', 1, '08:00', 'Near Batang Ai or Mulu', 'Pickup and scenic ride to jungle eco-lodge', NULL, NULL),
('ITEM0000159', 'TRIP0000015', 'Day 1', 'Elephant Watching', 2, '10:30', 'Forest Reserve', 'Wildlife spotting at a protected conservation zone', NULL, NULL),
('ITEM0000160', 'TRIP0000015', 'Day 1', 'Local Lunch', 3, '12:30', 'Basecamp or village', 'Eco-lunch in a nature lodge or longhouse', NULL, NULL),
('ITEM0000161', 'TRIP0000015', 'Day 1', 'Jungle Trekking', 4, '14:30', 'Forest Trail', 'Short nature walk for flora & fauna spotting', NULL, NULL),
('ITEM0000162', 'TRIP0000015', 'Day 1', 'Overnight Stay', 5, '18:00', 'Eco-Lodge', 'Check-in, dinner, rest at rainforest lodge', NULL, NULL),
('ITEM0000163', 'TRIP0000015', 'Day 2', 'Transfer to Coast', 6, '07:00', 'Sematan or Santubong Coast', 'Early ride to coastal dive/snorkel site', NULL, NULL),
('ITEM0000164', 'TRIP0000015', 'Day 2', 'Snorkeling Session', 7, '09:00', 'Coral Reef Area', 'Explore coral reef & marine life with guide', NULL, NULL),
('ITEM0000165', 'TRIP0000015', 'Day 2', 'Lunch & Rest', 8, '12:00', 'Coastal Café', 'Simple lunch and free time by the beach', NULL, NULL),
('ITEM0000166', 'TRIP0000015', 'Day 2', 'Return to City', 9, '14:00', 'Kuching', 'End of trip and transfer back to Kuching', NULL, NULL),
('ITEM0000167', 'TRIP0000016', 'Day 1', 'Check-in', 1, '14:00', 'Spring Garden Kundasang', 'Arrival and check-in at Spring Garden', NULL, NULL),
('ITEM0000168', 'TRIP0000016', 'Day 1', 'Nature Walk', 2, '16:00', 'Spring Garden Grounds', 'Guided nature walk around the garden', NULL, NULL),
('ITEM0000169', 'TRIP0000016', 'Day 1', 'BBQ Dinner', 3, '19:00', 'Garden BBQ Area', 'Local BBQ dinner under the stars', NULL, NULL),
('ITEM0000170', 'TRIP0000016', 'Day 2', 'Sunrise View', 4, '06:00', 'Viewing Point', 'Early morning view of Mt. Kinabalu', NULL, NULL),
('ITEM0000171', 'TRIP0000016', 'Day 2', 'Breakfast', 5, '08:00', 'Café Spring Garden', 'Breakfast with local delicacies', NULL, NULL),
('ITEM0000172', 'TRIP0000016', 'Day 2', 'Flower Tour', 6, '10:00', 'Flower Trail', 'Visit to seasonal flower sections', NULL, NULL),
('ITEM0000173', 'TRIP0000016', 'Day 2', 'Check-out', 7, '12:00', 'Spring Garden Lobby', 'End of trip and check-out', NULL, NULL),
('ITEM0000174', 'TRIP0000017', 'Day 1', 'Check-in', 1, '14:00', 'Semporna Town', 'Arrive at Semporna town, check-in to hotel', NULL, NULL),
('ITEM0000175', 'TRIP0000017', 'Day 1', 'Free & Easy', 2, '17:00', 'Semporna Waterfront', 'Explore local seafood markets and town', NULL, NULL),
('ITEM0000176', 'TRIP0000017', 'Day 2', 'Island Hopping', 3, '08:00', 'Semporna Jetty', 'Visit to Mataking, Timba-Timba, and Pom Pom Islands', NULL, NULL),
('ITEM0000177', 'TRIP0000017', 'Day 2', 'Snorkeling Tour', 4, '10:00', 'Mataking Island', 'Snorkeling in pristine coral reefs', NULL, NULL),
('ITEM0000178', 'TRIP0000017', 'Day 2', 'Picnic Lunch', 5, '12:30', 'Timba-Timba Island', 'Lunch served on the island beach', NULL, NULL),
('ITEM0000179', 'TRIP0000017', 'Day 2', 'Sunset Cruise', 6, '17:30', 'Semporna Coastline', 'Relaxing sunset view on boat', NULL, NULL),
('ITEM0000180', 'TRIP0000017', 'Day 3', 'Village Visit', 7, '10:30', 'Maiga Island', 'Visit to Bajau Laut (Sea Gypsy) water village', NULL, NULL),
('ITEM0000181', 'TRIP0000017', 'Day 3', 'Return & Check-out', 8, '13:00', 'Semporna Town', 'End of trip and check-out', NULL, NULL),
('ITEM0000182', 'TRIP0000018', 'Day 1', 'Departure', 1, '07:00', 'Kota Kinabalu', 'Pick-up from Kota Kinabalu town', NULL, NULL),
('ITEM0000183', 'TRIP0000018', 'Day 1', 'Arrival & Briefing', 2, '09:00', 'Kinabalu Park HQ', 'Arrive at Kinabalu Park, tour briefing', NULL, NULL),
('ITEM0000184', 'TRIP0000018', 'Day 1', 'Mountain Garden Tour', 3, '09:30', 'Mountain Garden', 'Explore flora like orchids, pitcher plants & ferns', NULL, NULL),
('ITEM0000185', 'TRIP0000018', 'Day 1', 'Silau-Silau Trail', 4, '10:30', 'Silau-Silau Trail', 'Nature trek through mossy forest trail', NULL, NULL),
('ITEM0000186', 'TRIP0000018', 'Day 1', 'Lunch', 5, '12:30', 'Liwagu Restaurant', 'Local lunch at the park’s restaurant', NULL, NULL),
('ITEM0000187', 'TRIP0000018', 'Day 1', 'Desa daily farm visit', 6, '13:50', 'Desa Daily Farm', 'Watch milking process, feed calves/goats, and enjoy fresh yogurt', NULL, NULL),
('ITEM0000188', 'TRIP0000018', 'Day 1', 'Masjid Visit', 7, '15:30', 'Masjid Bandaraya Likas', 'Visit the floating mosque and take scenic photos', NULL, NULL),
('ITEM0000189', 'TRIP0000018', 'Day 1', 'Return Trip', 8, '16:00', 'Kota Kinabalu', 'Head back to Kota Kinabalu', NULL, NULL),
('ITEM0000190', 'TRIP0000019', 'Day 1', 'Arrival & Check-in', 1, '12:00', 'Cenang Beach Area', 'Arrive at Langkawi International Airport (LGK), transfer to your chosen resort/hotel in the Cenang Beach area, and settle in.', NULL, NULL),
('ITEM0000191', 'TRIP0000019', 'Day 1', 'Lunch & Cenang Beach Relaxation', 2, '14:00', 'Cenang Beach', 'Enjoy a casual lunch at one of the many beachfront eateries. Spend the afternoon relaxing on the iconic Cenang Beach, swimming, or simply soaking up the sun.', NULL, NULL),
('ITEM0000192', 'TRIP0000019', 'Day 1', 'Duty-Free Shopping (Cenang Walk)	', 3, '17:00', 'Cenang Walk', 'Explore the various duty-free shops along Cenang Walk, offering a range of chocolates, liquor, perfumes, and souvenirs.', NULL, NULL),
('ITEM0000193', 'TRIP0000019', 'Day 1', 'Dinner & Sunset View	', 4, '19:00', 'Cenang Beach Restaurant', 'Indulge in fresh seafood dinner at a beachfront restaurant while enjoying the beautiful Langkawi sunset.', NULL, NULL),
('ITEM0000194', 'TRIP0000019', 'Day 2', 'Langkawi Cable Car & SkyBridge', 5, '09:00', 'Oriental Village, Pantai Kok', 'Take a thrilling ride on the Langkawi Cable Car up to Gunung Mat Cincang for breathtaking panoramic views of the island. Walk across the iconic SkyBridge, suspended high above the rainforest canopy, for an unforgettable experience.', NULL, NULL),
('ITEM0000195', 'TRIP0000019', 'Day 2', 'Lunch at Oriental Village', 6, '13:00', 'Oriental Village', 'Have lunch at one of the diverse restaurants within the Oriental Village complex, offering various cuisines.', NULL, NULL),
('ITEM0000196', 'TRIP0000019', 'Day 2', 'Telaga Tujuh Waterfalls (Seven Wells)', 7, '14:30', 'Near Oriental Village', 'Visit the beautiful multi-tiered waterfalls (note: water levels vary by season). You can hike up to the different pools or just admire from below.', NULL, NULL),
('ITEM0000197', 'TRIP0000019', 'Day 2', 'Langkawi Craft Complex', 8, '16:30', 'Teluk Yu, Jalan Datai', 'Discover traditional Malay crafts, batik, and souvenirs. Learn about local artistry and perhaps buy some unique, handcrafted gifts.', NULL, NULL),
('ITEM0000198', 'TRIP0000019', 'Day 2', 'Dinner in Pantai Kok Area', 9, '19:00', 'Pantai Kok Area', 'Explore the dining options around Pantai Kok, which offers some more upscale or unique dining experiences.', NULL, NULL),
('ITEM0000199', 'TRIP0000019', 'Day 3', 'Island Hopping Tour', 10, '09:00', 'Jetty at Cenang or Kuah', 'Embark on a boat tour to explore nearby islands. Visit Pulau Dayang Bunting (Pregnant Maiden Island) with its unique freshwater lake, enjoy swimming at Pulau Beras Basah, and witness eagle feeding demonstrations', NULL, NULL),
('ITEM0000200', 'TRIP0000019', 'Day 3', 'Lunch during Island Hopping', 11, '13:00', 'Designated Island Stop', 'A simple packed lunch is typically provided as part of the island hopping tour, or at a designated stop.', NULL, NULL),
('ITEM0000201', 'TRIP0000019', 'Day 3', 'Underwater World Langkawi', 12, '15:00', 'Cenang Beach', 'Visit one of the largest marine and freshwater aquariums in Southeast Asia, home to over 200 different species of marine life, including giant arapaima and penguins.', NULL, NULL),
('ITEM0000202', 'TRIP0000019', 'Day 3', 'Dinner & Cenang Nightlife', 13, '19:30', 'Cenang Beachfront', 'Enjoy dinner at a lively restaurant in Cenang, and perhaps experience the relaxed nightlife with live music or beachfront bars.	', NULL, NULL),
('ITEM0000203', 'TRIP0000019', 'Day 4', 'Kilim Karst Geoforest Park Mangrove Tour', 14, '09:00', 'Kilim Jetty', 'Take a comprehensive boat tour through the stunning mangrove forests of Kilim, exploring ancient limestone caves (like Bat Cave or Crocodile Cave), observe unique wildlife including eagles, monkeys, and monitor lizards.', NULL, NULL),
('ITEM0000204', 'TRIP0000019', 'Day 4', 'Lunch at a Floating Restaurant', 15, '13:00', 'Kilim Geoforest Park (Floating Restaurant)', 'Enjoy a unique lunch experience at one of the floating restaurants within the Kilim Geoforest Park, often serving fresh seafood.', NULL, NULL),
('ITEM0000205', 'TRIP0000019', 'Day 4', 'Black Sand Beach & Craft Shops', 16, '15:00', 'Black Sand Beach, Pantai Pasir Hitam', 'Visit the unique Black Sand Beach and nearby craft shops. It\\\'s a picturesque spot with local legends.', NULL, NULL),
('ITEM0000206', 'TRIP0000019', 'Day 4', 'Mardi Agro Technology Park ', 17, '17:00', 'Mardi Agro Technology Park', 'For those interested in agriculture, explore the Mardi Agro Technology Park to learn about tropical fruit cultivation and farming techniques.', NULL, NULL),
('ITEM0000207', 'TRIP0000019', 'Day 4', 'Farewell Dinner (Specialty Restaurant)', 18, '19:00', 'Various locations in Kuah/Cenang', 'Enjoy a special farewell dinner at a higher-end restaurant or one known for its specific cuisine in Kuah or Cenang.', NULL, NULL),
('ITEM0000208', 'TRIP0000019', 'Day 5', 'Kuah Town Exploration & Duty-Free', 19, '09:00', 'Kuah Town / Dataran Lang', 'Explore Kuah Town, the main town of Langkawi. Visit Dataran Lang (Eagle Square) for iconic photos and indulge in more duty-free shopping for liquor, chocolates, and household items.', NULL, NULL),
('ITEM0000209', 'TRIP0000019', 'Day 5', 'Galeria Perdana', 20, '11:30', 'Kuah Town', 'Visit Galeria Perdana, a museum showcasing gifts and awards received by Malaysia\\\'s 4th (and 7th) Prime Minister, Tun Dr. Mahathir Mohamad.', NULL, NULL),
('ITEM0000210', 'TRIP0000019', 'Day 5', 'Departure', 21, '13:00', 'Langkawi International Airport (LGK)', 'Transfer to Langkawi International Airport (LGK) for your onward journey, filled with memories of your island paradise escape.', NULL, NULL),
('ITEM0000211', 'TRIP0000020', 'Day 1', 'Arrival in Alor Setar & Check-in', 1, '10:00', 'Alor Setar City Centre', 'Arrive at Alor Setar (Sultan Abdul Halim Airport - AOR) or bus terminal, transfer to your hotel and check-in.', NULL, NULL),
('ITEM0000212', 'TRIP0000020', 'Day 1', 'Lunch: Local Delights', 2, '12:00', 'Alor Setar Town', 'Enjoy a traditional Kedahan lunch at a popular local eatery, perhaps trying Nasi Ulam or Laksa Kedah.', NULL, NULL),
('ITEM0000213', 'TRIP0000020', 'Day 1', 'Zahir Mosque', 3, '14:00', 'Alor Setar City Centre', 'Visit one of Malaysia\\\'s most beautiful mosques, a stunning architectural masterpiece with black domes and intricate carvings.', NULL, NULL),
('ITEM0000214', 'TRIP0000020', 'Day 1', 'Menara Alor Setar (Alor Setar Tower)', 4, '15:30', 'Alor Setar City Centre', 'Ascend this prominent telecommunication tower for panoramic views of Alor Setar city and the surrounding paddy fields.', NULL, NULL),
('ITEM0000215', 'TRIP0000020', 'Day 1', 'Royal Museum (Muzium Diraja Kedah)', 5, '17:00', 'Alor Setar City Centre', 'Explore the former Istana Kota Setar, now a museum showcasing the history and artifacts of the Kedah Sultanate.', NULL, NULL),
('ITEM0000216', 'TRIP0000020', 'Day 1', 'Dinner & Pekan Rabu Market', 6, '19:00', 'Pekan Rabu, Alor Setar', 'Enjoy dinner in Alor Setar. Afterwards, explore Pekan Rabu, a famous local market offering traditional food, crafts, and batik.', NULL, NULL),
('ITEM0000217', 'TRIP0000020', 'Day 2', 'Paddy Museum (Muzium Padi)', 7, '09:00', 'Gunung Keriang, Alor Setar', 'Learn about the history and methods of rice cultivation through interactive exhibits, dioramas, and a magnificent 360-degree mural depicting a paddy field.', NULL, NULL),
('ITEM0000218', 'TRIP0000020', 'Day 2', 'Kg. Nelayan Kuala Kedah (Fisherman\\\'s Village)', 8, '11:30', 'Kuala Kedah', 'Visit a traditional fishing village and see the daily life of local fishermen. You might find fresh seafood stalls here.', NULL, NULL),
('ITEM0000219', 'TRIP0000020', 'Day 2', 'Lunch: Fresh Seafood', 9, '13:00', 'Kuala Kedah Restaurant', 'Enjoy lunch with fresh catches from the sea, prepared in local style.', NULL, NULL),
('ITEM0000220', 'TRIP0000020', 'Day 2', 'Kedah State Museum', 10, '15:00', 'Jalan Bakar Bata, Alor Setar', 'Delve deeper into Kedah\\\'s history, culture, and natural heritage through various exhibits and artifacts.', NULL, NULL),
('ITEM0000221', 'TRIP0000020', 'Day 2', 'Rural Drive & Sunset View', 11, '17:00', 'Rural areas surrounding Alor Setar', 'Take a scenic drive through the vast green paddy fields, experiencing the tranquility of Kedah\\\'s countryside. Find a spot for a beautiful sunset view.	', NULL, NULL),
('ITEM0000222', 'TRIP0000020', 'Day 2', 'Dinner: Authentic Malay Cuisine', 12, '19:30', 'Alor Setar', 'Savor a dinner featuring authentic Malay dishes in a local restaurant.', NULL, NULL),
('ITEM0000223', 'TRIP0000020', 'Day 3', 'Bukit Kayu Hitam Duty-Free Comple', 13, '09:00', 'Bukit Kayu Hitam', 'For those interested in border shopping, a trip to the duty-free complex near the Thailand border offers a variety of goods.', NULL, NULL),
('ITEM0000224', 'TRIP0000020', 'Day 3', 'Lunch & Last-minute Souvenirs', 14, '12:00', 'Alor Setar / Bukit Kayu Hitam', 'Enjoy a final meal in Kedah and pick up any last-minute souvenirs from local shops.', NULL, NULL),
('ITEM0000225', 'TRIP0000020', 'Day 3', 'Departure', 15, '14:00', 'Alor Setar / Airport', 'Transfer to Alor Setar Airport (AOR) or bus terminal for your onward journey.', NULL, NULL),
('ITEM0000226', 'TRIP0000021', 'Day 1', 'Arrival in Sungai Petani & Check-in', 1, '10:00', 'Sungai Petani', 'Arrive in Sungai Petani (accessible by train or bus), transfer to your hotel and check-in.', NULL, NULL),
('ITEM0000227', 'TRIP0000021', 'Day 1', 'Lunch: Local Nasi Kandar', 2, '12:00', 'Sungai Petani', 'Enjoy a hearty lunch of Nasi Kandar, a popular Malaysian dish with various curries and side dishes.', NULL, NULL),
('ITEM0000228', 'TRIP0000021', 'Day 1', 'Bujang Valley Archaeological Museum', 3, '14:00', 'Merbok, Sungai Petani', 'Discover the remnants of an ancient Hindu-Buddhist civilization, believed to be Southeast Asia\\\'s oldest. Explore the museum and various excavation sites nearby.', NULL, NULL),
('ITEM0000229', 'TRIP0000021', 'Day 1', 'Taman Rekreasi Sungai Petani (Lagenda Heights)', 4, '16:30', 'Sungai Petani', 'Relax at a local park, suitable for a leisurely stroll or enjoying the green surroundings.', NULL, NULL),
('ITEM0000230', 'TRIP0000021', 'Day 1', 'Dinner & Leisure in Sungai Petani', 5, '19:00', 'Sungai Petani', 'Explore the evening dining options in Sungai Petani town.', NULL, NULL),
('ITEM0000231', 'TRIP0000021', 'Day 2', 'Journey to Gunung Jerai', 6, '09:00', 'Gunung Jerai', 'Begin your ascent up Gunung Jerai, Kedah\\\'s highest peak. Enjoy the scenic drive and cooler temperatures as you climb.', NULL, NULL),
('ITEM0000232', 'TRIP0000021', 'Day 2', 'Gunung Jerai Botanical Park / Forest Museum', 7, '10:30', 'Gunung Jerai Summit', 'Explore the cool mountain air and rich biodiversity. Visit the botanical park or the forest museum to learn about the mountain\\\'s flora and fauna.', NULL, NULL),
('ITEM0000233', 'TRIP0000021', 'Day 2', 'Lunch at The Regency Jerai Hill Resort', 8, '13:00', 'The Regency Jerai Hill Resort', 'Enjoy lunch at the resort on the summit, offering refreshing mountain air and panoramic views of the coastal plains and the sea.', NULL, NULL),
('ITEM0000234', 'TRIP0000021', 'Day 2', 'Viewpoint Exploration & Photography', 9, '15:00', 'Gunung Jerai Viewpoints', 'Spend time at various viewpoints on Gunung Jerai, capturing stunning vistas of the surrounding landscape, including paddy fields and the Straits of Malacca.', NULL, NULL),
('ITEM0000235', 'TRIP0000021', 'Day 2', 'Descent from Gunung Jerai & Check-in at Yan/Coastal area', 10, '17:00', 'Yan / Coastal area near Gunung Jerai', 'Descend the mountain and transfer to accommodation closer to the coast (e.g., Yan) for a different ambiance.', NULL, NULL),
('ITEM0000236', 'TRIP0000021', 'Day 2', 'Dinner: Local Seafood	', 11, '19:00', 'Yan / Coastal restaurant', 'Enjoy a fresh seafood dinner at a local restaurant near the coast.', NULL, NULL),
('ITEM0000237', 'TRIP0000021', 'Day 3', 'Lembah Bujang Archaeological Sites (Outdoor)', 12, '09:00', 'Merbok, Sungai Petani', 'Visit more of the outdoor archaeological sites around Bujang Valley not covered by the museum, such as Candi Bukit Batu Pahat, to see the ancient temple foundations.', NULL, NULL),
('ITEM0000238', 'TRIP0000021', 'Day 3', 'Pulau Bidan / Small Island Visit', 13, '11:30', 'Coastal area, near Merbok', 'If time and weather permit, a short boat trip to a nearby small island for a quick escape and sea breeze.', NULL, NULL),
('ITEM0000239', 'TRIP0000021', 'Day 3', 'Lunch & Last-minute Souvenirs', 14, '13:00', 'Sungai Petani', 'Enjoy a final lunch in Sungai Petani and pick up any local crafts or snacks.', NULL, NULL),
('ITEM0000240', 'TRIP0000021', 'Day 3', 'Departure', 15, '14:30', 'Sungai Petani', 'Transfer to Sungai Petani train station or bus terminal for your onward journey.', NULL, NULL),
('ITEM0000241', 'TRIP0000022', 'Day 1', 'Pasar Siti Khadijah (Central Market)', 1, '09:00', 'Kota Bharu Central Market', 'Explore Kelantan\\\'s famous multi-tiered market, known for its vibrant atmosphere, fresh produce, local delicacies, and the predominant presence of women vendors. Try local snacks like Nasi Kerabu.', NULL, NULL),
('ITEM0000242', 'TRIP0000022', 'Day 1', 'Handicraft Village & Craft Museum', 2, '11:30', 'Handicraft Village & Craft Museum', 'Discover traditional Malay crafts such as batik, songket weaving, and wood carving. The museum provides insights into the history and techniques of these arts, with live demonstrations often available.', NULL, NULL),
('ITEM0000243', 'TRIP0000022', 'Day 1', 'Lunch: Authentic Kelantanese Cuisine', 3, '13:00', 'Local Eatery (e.g., Restoran Nasi Ulam Cikgu)', 'Enjoy a traditional Kelantanese lunch at a popular local eatery. Sample dishes like Nasi Dagang, Ayam Percik, and refreshing iced drinks.', NULL, NULL),
('ITEM0000244', 'TRIP0000022', 'Day 1', 'Istana Jahar (Royal Museum)', 4, '15:00', 'Jalan Sultan, Kota Bharu', 'Visit the wooden palace built in 1887, now a museum showcasing Kelantan\\\'s royal history, traditional weaponry, and ceremonial artifacts. Its intricate wood carvings are a highlight.', NULL, NULL),
('ITEM0000245', 'TRIP0000022', 'Day 1', 'Wau (Kite) Making Workshop', 5, '17:00', 'Local Cultural Centre / Workshop', 'Participate in a hands-on workshop to learn about the traditional Malay kite, Wau Bulan. Get a chance to decorate or even assemble your own small wau to take home.', NULL, NULL),
('ITEM0000246', 'TRIP0000022', 'Day 1', 'Dinner: Ikan Bakar & Seafood	', 6, '19:00', 'Along the riverfront or a local seafood restaurant', 'Indulge in fresh grilled fish and other seafood dishes, a popular dinner choice among locals.', NULL, NULL),
('ITEM0000247', 'TRIP0000022', 'Day 2', 'Gelanggang Seni (Cultural Centre)', 7, '09:00', 'Jalan Mahmood, Kota Bharu', 'If available, catch morning cultural performances (scheduled days vary). Otherwise, explore the centre\\\'s grounds and learn about traditional music and dance instruments.', NULL, NULL),
('ITEM0000248', 'TRIP0000022', 'Day 2', 'Pantai Cahaya Bulan (Moonlight Beach)', 8, '10:30', 'PCB (Moonlight Beach), Kota Bharu', 'Relax by the popular local beach, enjoy the sea breeze, and perhaps try some Keropok Lekor (fish crackers) from the stalls. It\\\'s a great spot for a leisurely stroll.', NULL, NULL),
('ITEM0000249', 'TRIP0000022', 'Day 2', 'Lunch: Nasi Kerabu & Local Delights', 9, '12:30', 'Local Food Stall / Restaurant', 'Another chance to savor Kelantan\\\'s iconic Nasi Kerabu, served with various accompaniments, along with other local favorites.', NULL, NULL),
('ITEM0000250', 'TRIP0000022', 'Day 2', 'Shopping for Souvenirs', 10, '14:00', 'Various souvenir shops in Kota Bharu', 'Final opportunity to purchase local products, traditional crafts, and food items as souvenirs from various shops around Kota Bharu.', NULL, NULL),
('ITEM0000251', 'TRIP0000023', 'Day 1', 'Arrival & Transfer to Accommodation', 1, '10:00', 'Coastal Area Hotel / Resort', 'Arrive in Kelantan and check into your accommodation. Settle in before starting your coastal adventure.', NULL, NULL),
('ITEM0000252', 'TRIP0000023', 'Day 1', 'Lunch: Seafood by the Beach', 2, '12:00', 'Coastal Restaurant', 'Enjoy a fresh seafood lunch at a restaurant overlooking the South China Sea.', NULL, NULL),
('ITEM0000253', 'TRIP0000023', 'Day 1', 'Pantai Senok (Pulau Nami Malaysia)', 3, '14:00', 'Pantai Senok, Bachok', 'Visit the picturesque Pantai Senok, known for its rows of Casuarina trees that resemble South Korea\\\'s Nami Island, perfect for scenic walks and photography.', NULL, NULL),
('ITEM0000254', 'TRIP0000023', 'Day 1', 'Explore a Fishing Village', 4, '16:30', 'Kuala Besar or a nearby fishing village', 'Witness the daily life of local fishermen as they bring in their catch. Learn about traditional fishing methods and experience the authentic rhythm of coastal life.', NULL, NULL),
('ITEM0000255', 'TRIP0000023', 'Day 1', 'Dinner: Local Eateries in Bachok', 5, '19:00', 'Bachok Town', 'Explore the local food scene in Bachok, trying different Kelantanese dishes away from the main city.', NULL, NULL),
('ITEM0000256', 'TRIP0000023', 'Day 2', 'Kite Flying & Wau Demonstration', 6, '09:00', 'Open field near Bachok / Beach area', 'Head to a local field or beach where you can observe professional wau (kite) flyers and perhaps try your hand at flying these magnificent traditional kites', NULL, NULL),
('ITEM0000257', 'TRIP0000023', 'Day 2', 'Songket Weaving Village Visit', 7, '11:00', 'Kampung Penambang or nearby weaving village', 'Visit a village known for its intricate songket weaving. Learn about the painstaking process of creating these beautiful traditional brocades and have the opportunity to purchase authentic pieces.	', NULL, NULL),
('ITEM0000258', 'TRIP0000023', 'Day 2', 'Lunch: Village Style Cooking', 8, '13:00', 'Rural Kelantan Village', 'Experience a home-cooked, authentic village-style lunch, possibly arranged at a local\\\'s home or a traditional eatery', NULL, NULL),
('ITEM0000259', 'TRIP0000023', 'Day 2', 'Muzium Negeri Kelantan (Kelantan State Museum)', 9, '15:00', 'Jalan Hospital, Kota Bharu', 'Located in Kota Bharu, this museum provides a comprehensive overview of Kelantan\\\'s history, culture, and natural heritage, showcasing artifacts and exhibits.', NULL, NULL),
('ITEM0000260', 'TRIP0000023', 'Day 2', 'Pasar Malam (Night Market) Experience', 10, '17:00', 'Various locations in Kota Bharu (e.g., Stadium Sultan Muhammad IV)', 'Explore a lively night market, sampling various street foods, fresh fruits, and Browse local goods. Experience the vibrant evening atmosphere.', NULL, NULL),
('ITEM0000261', 'TRIP0000023', 'Day 2', 'Dinner at a Famous Local Restaurant', 11, '19:30', 'Popular Restaurant in Kota Bharu', 'Enjoy dinner at a renowned restaurant in Kota Bharu, perhaps one famous for its \\\'Nasi Kerabu\\\' or \\\'Ayam Percik\\\'.	', NULL, NULL),
('ITEM0000262', 'TRIP0000023', 'Day 3', 'Cultural Performance (if available)', 12, '09:00', 'Gelanggang Seni or local cultural hall', 'Depending on schedules, attend a traditional Kelantanese cultural performance like Silat, Gamelan, or Mak Yong.', NULL, NULL),
('ITEM0000263', 'TRIP0000023', 'Day 3', 'Last-minute Souvenir Shopping', 13, '11:00', 'Kota Bharu town / shops', 'Purchase any last-minute gifts or local delicacies to bring home.	', NULL, NULL),
('ITEM0000264', 'TRIP0000023', 'Day 3', 'Departure', 14, '13:00', 'Kota Bharu / Airport', 'Enjoy a final Kelantanese lunch before heading to the airport or bus terminal for your departure.', NULL, NULL),
('ITEM0000265', 'TRIP0000024', 'Day 1', 'Arrival & Transfer to Riverside Lodge', 1, '09:00', 'Riverside area, outside Kota Bharu (e.g., near Pasir Mas)', 'Arrive in Kelantan and check into a charming riverside guesthouse or traditional kampung stay.', NULL, NULL),
('ITEM0000266', 'TRIP0000024', 'Day 1', 'Boat Cruise on Kelantan River', 2, '11:00', 'Kelantan River', 'Embark on a serene boat trip along the Kelantan River, observing daily life along the banks, traditional houses, and the lush surrounding landscape.', NULL, NULL),
('ITEM0000267', 'TRIP0000024', 'Day 1', 'Lunch: Kampung Style Meal', 3, '13:00', 'Local Kampung / Riverside Eatery', 'Enjoy a delicious, home-cooked meal prepared with fresh local ingredients at a traditional kampung house or a riverside eatery.', NULL, NULL),
('ITEM0000268', 'TRIP0000024', 'Day 1', 'Traditional Shadow Puppet (Wayang Kulit) Workshop', 4, '14:30', 'Traditional Cultural House / Workshop', 'Learn about the intricate art of Wayang Kulit. Meet a Tok Dalang (master puppeteer), understand the characters, and perhaps try manipulating a puppet or designing a small cut-out.', NULL, NULL),
('ITEM0000269', 'TRIP0000024', 'Day 1', 'Visit to a Rubber Plantation / Paddy Field', 5, '17:00', 'Rural areas of Kelantan', 'Experience the rural charm by visiting a rubber plantation or vast paddy fields. Learn about the process of rubber tapping or rice cultivation (seasonal).', NULL, NULL),
('ITEM0000270', 'TRIP0000024', 'Day 1', 'Dinner: Riverside BBQ or Traditional Feast	', 6, '19:00', 'Riverside Lodge / Traditional Eatery', 'Enjoy a delightful dinner by the river, possibly a BBQ or a traditional Kelantanese feast featuring various local dishes.', NULL, NULL),
('ITEM0000271', 'TRIP0000024', 'Day 2', 'Morning Walk & Local Breakfast', 7, '09:00', 'Local Kampung / Homestay', 'Take a leisurely walk around the kampung, interacting with locals and observing daily village life. Enjoy a simple, traditional Kelantanese breakfast like \\\'roti titab\\\' or \\\'pulut pagi\\\'.', NULL, NULL),
('ITEM0000272', 'TRIP0000024', 'Day 2', 'Pottery Making at Kampung Berangan', 8, '10:30', 'Kampung Berangan, Tumpat', 'Visit Kampung Berangan, known for its traditional pottery. Observe artisans at work and try your hand at shaping clay into traditional Kelantanese pottery.', NULL, NULL),
('ITEM0000273', 'TRIP0000024', 'Day 2', 'Lunch: Famous Mee Celup / Laksam', 9, '12:30', 'Local Eatery in Tumpat / Kota Bharu outskirts', 'Head to a local eatery renowned for its Mee Celup (noodle soup with meat) or Laksam (rice noodles in fish gravy), two popular Kelantanese noodle dishes.', NULL, NULL),
('ITEM0000274', 'TRIP0000024', 'Day 2', 'Visit Wat Phothivihan (Reclining Buddha Temple)	', 10, '14:00', 'Tumpat, Kelantan', 'Explore this magnificent Thai Buddhist temple housing one of the largest reclining Buddha statues in Southeast Asia. Appreciate the intricate architecture and serene ambiance.', NULL, NULL),
('ITEM0000275', 'TRIP0000024', 'Day 2', 'Departure', 11, '16:00', 'Kota Bharu / Airport', 'Head to the airport or bus terminal for your journey home, carrying memories of Kelantan\\\'s tranquil and traditional side.', NULL, NULL),
('ITEM0000276', 'TRIP0000025', 'Day 1', 'Arrival & Check-in', 1, '11:00', 'Victoria (Labuan Town)', 'Arrive at Labuan Airport (LBU), transfer to your hotel in Victoria (Labuan Town), and check in.', NULL, NULL),
('ITEM0000277', 'TRIP0000025', 'Day 1', 'Lunch: Local Delights', 2, '13:00', 'Victoria (Labuan Town) Restaurant', 'Enjoy a local Labuan lunch at a popular eatery, perhaps trying fresh seafood or traditional Malay dishes.', NULL, NULL),
('ITEM0000278', 'TRIP0000025', 'Day 1', 'Labuan War Cemetery', 3, '14:30', 'Jalan Tanjung Batu, Labuan', 'Pay respects at this solemn memorial, the final resting place for Commonwealth soldiers who perished during World War II.', NULL, NULL),
('ITEM0000279', 'TRIP0000025', 'Day 1', 'Peace Park & Surrender Point', 4, '16:00', 'Layang-Layang Beach', 'Visit the beautiful Peace Park, a memorial dedicated to the end of World War II in Borneo, located near the actual site where the Japanese forces surrendered.\\r\\n', NULL, NULL),
('ITEM0000280', 'TRIP0000025', 'Day 1', 'Layang-Layang Beach Sunset', 5, '17:30', 'Layang-Layang Beach', 'Relax and enjoy the tranquil atmosphere and stunning sunset views at Layang-Layang Beach.', NULL, NULL),
('ITEM0000281', 'TRIP0000025', 'Day 1', 'Dinner: Seafood Feast', 6, '19:00', 'Victoria (Labuan Town) Seafood Restaurant', 'Indulge in a fresh seafood dinner at one of Labuan\\\'s renowned seafood restaurants.', NULL, NULL),
('ITEM0000282', 'TRIP0000025', 'Day 2', 'The Chimney', 7, '09:00', 'Kampong Lubok Temiang, Labuan', 'Explore The Chimney, a mysterious red-brick stack from Labuan\\\'s coal mining era, now a historical landmark with an interpretive museum.', NULL, NULL),
('ITEM0000283', 'TRIP0000025', 'Day 2', 'Labuan Museum', 8, '10:30', 'Jalan Dewan, Victoria (Labuan Town)', 'Discover Labuan\\\'s diverse history, from its pre-colonial past to its role as a free port and financial hub, through engaging exhibits.', NULL, NULL),
('ITEM0000284', 'TRIP0000025', 'Day 2', 'Lunch & Duty-Free Shopping', 9, '12:00', 'Victoria (Labuan Town)', 'Enjoy lunch in town. Afterwards, dive into Labuan\\\'s famous duty-free shopping. Focus on liquor, chocolates, and electronics at various shops.', NULL, NULL),
('ITEM0000285', 'TRIP0000025', 'Day 2', 'Financial Park Complex (Duty-Free)', 10, '15:00', 'Victoria (Labuan Town)', 'Continue your duty-free shopping experience at the largest shopping mall in Labuan, offering a wider range of products.', NULL, NULL),
('ITEM0000286', 'TRIP0000025', 'Day 2', 'Departure', 11, '17:00', 'Labuan Airport (LBU)', 'Transfer to Labuan Airport (LBU) for your onward journey.', NULL, NULL),
('ITEM0000287', 'TRIP0000026', 'Day 1', 'Arrival & Check-in', 1, '11:00', 'Victoria (Labuan Town)', 'Arrive at Labuan Airport (LBU), transfer to your hotel, and check in.', NULL, NULL),
('ITEM0000288', 'TRIP0000026', 'Day 1', 'Lunch & Town Exploration', 2, '13:00', 'Victoria (Labuan Town)', 'Enjoy lunch in Victoria town. Afterwards, take a leisurely stroll around the town center, perhaps visiting the Labuan Square or the old market area.', NULL, NULL),
('ITEM0000289', 'TRIP0000026', 'Day 1', 'Labuan Botanical Garden', 3, '15:00', 'Jalan Dewan, Victoria', 'Explore the lush Botanical Garden, a serene escape with various plant species, a replica traditional house, and a colonial-era cottage.', NULL, NULL),
('ITEM0000290', 'TRIP0000026', 'Day 1', 'Relaxation at Hotel / Duty-Free', 4, '17:00', 'Victoria (Labuan Town)', 'Enjoy some leisure time at your hotel or do some early duty-free shopping for essentials.', NULL, NULL),
('ITEM0000291', 'TRIP0000026', 'Day 1', 'Dinner: Local Flavors', 5, '19:00', 'Victoria (Labuan Town) Restaurant', 'Savor dinner at a local restaurant offering a mix of Malay, Chinese, and Indian cuisines.', NULL, NULL),
('ITEM0000292', 'TRIP0000026', 'Day 2', 'Labuan Marine Park Island Hopping', 6, '08:30', 'Labuan International Ferry Terminal / Marina', 'Embark on a boat trip to Labuan Marine Park, visiting islands like Rusukan Besar, Rusukan Kecil, and Kuraman Island. These islands offer pristine beaches and excellent snorkeling spots.', NULL, NULL),
('ITEM0000293', 'TRIP0000026', 'Day 2', 'Snorkeling / Swimming at Rusukan Besar', 7, '10:00', 'Rusukan Besar Island', 'Enjoy swimming and snorkeling in the crystal-clear waters, discovering vibrant coral reefs and marine life. Equipment will be provided.', NULL, NULL),
('ITEM0000294', 'TRIP0000026', 'Day 2', 'Island Picnic Lunch', 8, '12:30', 'Rusukan Kecil or Kuraman Island', 'Enjoy a packed picnic lunch on one of the serene island beaches.', NULL, NULL),
('ITEM0000295', 'TRIP0000026', 'Day 2', 'Beach Relaxation & Exploration', 9, '14:00', 'Kuraman Island', 'Spend the afternoon relaxing on the beach, sunbathing, or exploring the small islands.', NULL, NULL),
('ITEM0000296', 'TRIP0000026', 'Day 2', 'Return to Mainland', 10, '16:30', 'Labuan International Ferry Terminal / Marina', 'Head back to Labuan mainland after a day of island adventures.', NULL, NULL),
('ITEM0000297', 'TRIP0000026', 'Day 2', 'Dinner: Seafood Galore', 11, '19:00', 'Victoria (Labuan Town) Seafood Restaurant', 'Treat yourself to a lavish seafood dinner, sampling the freshest catches of Labuan.', NULL, NULL),
('ITEM0000298', 'TRIP0000026', 'Day 3', 'Labuan Wet Market', 12, '09:00', 'Labuan Wet Market, Victoria', 'Experience the lively atmosphere of the local wet market, where you can see a variety of fresh produce, seafood, and local snacks.', NULL, NULL),
('ITEM0000299', 'TRIP0000026', 'Day 3', 'Anjung Bersejarah (Historical Promenade)', 13, '10:30', 'Victoria (Labuan Town) Waterfront', 'Take a walk along the waterfront promenade, learning about Labuan\\\'s maritime history and enjoying the sea breeze.', NULL, NULL),
('ITEM0000300', 'TRIP0000026', 'Day 3', 'Lunch & Last-minute Souvenirs', 14, '12:00', 'Victoria (Labuan Town)', 'Enjoy a final Labuan lunch. Do some last-minute shopping for duty-free items or local crafts.', NULL, NULL),
('ITEM0000301', 'TRIP0000026', 'Day 3', 'Departure', 15, '14:00', 'Labuan Airport (LBU)', 'Transfer to Labuan Airport (LBU) for your onward journey.', NULL, NULL),
('ITEM0000302', 'TRIP0000027', 'Day 1', 'Arrival & Check-in', 1, '10:00', 'Victoria (Labuan Town)', 'Arrive at Labuan Airport (LBU), transfer to your comfortable accommodation, and check in.', NULL, NULL),
('ITEM0000303', 'TRIP0000027', 'Day 1', 'Lunch: Food Court Exploration', 2, '12:00', 'Victoria (Labuan Town) Food Court', 'Head to a popular local food court in Victoria to sample a wide array of Labuan\\\'s various cuisines, from Malay to Chinese and Indian dishes.', NULL, NULL),
('ITEM0000304', 'TRIP0000027', 'Day 1', 'Labuan Bird Park', 3, '14:00', 'Near Layang-Layang Beach', 'Visit the Labuan Bird Park, home to various species of tropical birds in a lush, natural setting. Enjoy a leisurely walk and observe the birds.', NULL, NULL),
('ITEM0000305', 'TRIP0000027', 'Day 1', 'Relaxation at Tanjung Batu Beach (Pancur Hitam)', 4, '16:00', 'Tanjung Batu (Pancur Hitam) Beach', 'Enjoy the serene ambiance of Tanjung Batu Beach, a local favorite for its calm waters and beautiful views, away from the more crowded areas.', NULL, NULL),
('ITEM0000306', 'TRIP0000027', 'Day 1', 'Sunset Watching & Drinks', 5, '18:00', 'Layang-Layang Beach / Hotel rooftop bar', 'Find a nice spot at a beachfront cafe or a elevated viewpoint to enjoy the sunset with a refreshing drink.', NULL, NULL),
('ITEM0000307', 'TRIP0000027', 'Day 1', 'Dinner: Unique Labuan Dishes', 6, '19:30', 'Victoria (Labuan Town) Restaurant', 'Seek out restaurants known for unique Labuan dishes or fresh grilled seafood specialties.', NULL, NULL),
('ITEM0000308', 'TRIP0000027', 'Day 2', 'Traditional Breakfast & Coffee', 7, '08:30', 'Victoria (Labuan Town) Kopitiam', 'Start your day with a traditional Labuan breakfast experience at a kopitiam (coffee shop), trying local toasts and coffee.', NULL, NULL),
('ITEM0000309', 'TRIP0000027', 'Day 2', 'Gurun Emas (Gold Mine) Site', 8, '09:30', 'Near Rancha-Rancha, Labuan', 'Visit the lesser-known historical site of Gurun Emas, remnants of Labuan\\\'s past as a gold mining area, offering a glimpse into its industrial heritage.', NULL, NULL),
('ITEM0000310', 'TRIP0000027', 'Day 2', 'Labuan Museum & Dataran Labuan', 9, '11:00', 'Victoria (Labuan Town)', 'Revisit the Labuan Museum if you wish for a deeper dive or explore Dataran Labuan, the main square, for its architecture and surrounding shops.', NULL, NULL),
('ITEM0000311', 'TRIP0000027', 'Day 2', 'Lunch & Duty-Free Souvenirs', 10, '12:30', 'Victoria (Labuan Town)', 'Enjoy a final Labuan meal. Spend time picking up duty-free chocolates, local snacks, or other souvenirs to take home.', NULL, NULL),
('ITEM0000312', 'TRIP0000027', 'Day 2', 'Departure', 11, '14:30', 'Labuan Airport (LBU)', 'Transfer to Labuan Airport (LBU) for your onward journey.', NULL, NULL),
('ITEM0000332', 'TRIP0000028', 'Day 1', 'Petronas Twin Towers & KLCC Park', NULL, '09:00', 'KLCC, Kuala Lumpur', 'Start your day with a visit to Malaysia\\\\\\\'s most iconic landmark. Opt for a visit to the Skybridge and Observation Deck for breathtaking panoramic views of the city. Afterwards, enjoy a stroll through the lush KLCC Park, featuring a children\\\\\\\'s playground and musical fountain.', NULL, NULL);
INSERT INTO `itineraryitems` (`itemID`, `tripID`, `dayLabel`, `activityText`, `position`, `time`, `location`, `description`, `latitude`, `longitude`) VALUES
('ITEM0000333', 'TRIP0000028', 'Day 1', 'Suria KLCC Shopping & Lunch', NULL, '11:30', 'Suria KLCC, Kuala Lumpur', 'Explore the high-end shops at Suria KLCC or grab lunch at one of its many restaurants or the food court, offering a wide variety of cuisines.', NULL, NULL),
('ITEM0000334', 'TRIP0000028', 'Day 1', 'Central Market & Kasturi Walk', NULL, '14:00', 'Central Market, Kuala Lumpur', 'Immerse yourself in Malaysian arts and crafts at Central Market. Browse for souvenirs, traditional Batik, and local handicrafts. Adjacent to it, Kasturi Walk offers more local snacks and souvenirs.', NULL, NULL),
('ITEM0000335', 'TRIP0000028', 'Day 2', 'Batu Caves', NULL, '09:00', 'Gombak, Selangor', 'A majestic limestone hill featuring a series of caves and cave temples. Climb the 272 colorful steps to the main temple cave, guarded by a massive golden statue of Lord Murugan.', NULL, NULL),
('ITEM0000336', 'TRIP0000028', 'Day 2', 'Lunch in Brickfields (Little India) & Thean Hou Temple', NULL, '12:30', 'Brickfields & Seputeh, Kuala Lumpur', 'Head to Brickfields, Kuala Lumpur\\\\\\\'s Little India, for an authentic Indian lunch. Afterwards, visit Thean Hou Temple, one of the largest Chinese temples in Southeast Asia, with intricate architecture and city views.', NULL, NULL),
('ITEM0000337', 'TRIP0000028', 'Day 2', 'Jalan Alor Street Food', NULL, '19:30', 'Jalan Alor, Bukit Bintang, Kuala Lumpur', 'Experience a quintessential Kuala Lumpur night at Jalan Alor, a vibrant street food haven. Indulge in local delicacies like satay, char kway teow, grilled seafood, and fresh fruits.', NULL, NULL),
('ITEM0000338', 'TRIP0000029', 'Day 1', 'Perdana Botanical Gardens & Deer Park', NULL, '09:00', 'Kuala Lumpur', 'Start your day with a refreshing walk-through Kuala Lumpur\\\\\\\'s sprawling green lung. Explore various themed gardens, including the beautiful Orchid and Hibiscus Gardens, and visit the deer park.', NULL, NULL),
('ITEM0000339', 'TRIP0000029', 'Day 1', 'KL Bird Park & Lunch', NULL, '12:00', 'Perdana Botanical Gardens, Kuala Lumpur', 'Immerse yourselves in one of the world\\\\\\\'s largest free-flight aviaries. Observe a diverse collection of birds, enjoy feeding sessions, and capture memorable photos. Have lunch at one of the park\\\\\\\'s eateries or a nearby restaurant.', NULL, NULL),
('ITEM0000340', 'TRIP0000029', 'Day 1', 'Dinner in Bangsar & Explore', NULL, '19:00', 'Bangsar, Kuala Lumpur', 'Enjoy a relaxed dinner in the trendy Bangsar area, known for its diverse culinary scene and vibrant nightlife. Take a leisurely stroll after dinner.', NULL, NULL),
('ITEM0000341', 'TRIP0000029', 'Day 2', 'Zoo Negara Malaysia', NULL, '09:00', 'Hulu Kelang, Selangor', 'Spend the morning at Malaysia\\\\\\\'s National Zoo. See a wide array of animals, including the famous giant pandas, and catch one of the live animal shows.', NULL, NULL),
('ITEM0000342', 'TRIP0000029', 'Day 2', 'Lunch & Farm in the City', NULL, '13:00', 'Seri Kembangan, Selangor', 'Have lunch on the way to or at Farm in the City. This unique petting zoo offers close encounters with exotic animals and farm creatures in a natural, village-like setting.', NULL, NULL),
('ITEM0000343', 'TRIP0000029', 'Day 2', 'Dinner in Sri Kembangan', NULL, '19:00', 'Seri Kembangan, Selangor', 'Enjoy a casual dinner at a local restaurant in Seri Kembangan, offering various local delights.', NULL, NULL),
('ITEM0000344', 'TRIP0000030', 'Day 1', 'Putra Mosque & Perdana Putra (Prime Minister\\\\\\\'s Office)', NULL, '10:00', 'Putrajaya', 'Begin your exploration of Malaysia\\\\\\\'s administrative capital. Visit the iconic, pink-domed Putra Mosque and admire the grand architecture of Perdana Putra, the Prime Minister\\\\\\\'s Office (external view).', NULL, NULL),
('ITEM0000345', 'TRIP0000030', 'Day 1', 'Putrajaya Lake Cruise & Lunch', NULL, '12:30', 'Putrajaya', 'Enjoy a leisurely cruise on the man-made Putrajaya Lake, offering unique perspectives of the city\\\\\\\'s impressive bridges and buildings. Have lunch at a lakeside eatery.', NULL, NULL),
('ITEM0000346', 'TRIP0000030', 'Day 1', 'Putrajaya Botanical Garden', NULL, '15:00', 'Putrajaya', 'Explore the serene and beautifully landscaped Putrajaya Botanical Garden, featuring various themed gardens and lush greenery. Perfect for a relaxing afternoon stroll.', NULL, NULL),
('ITEM0000347', 'TRIP0000030', 'Day 2', 'Agriculture Heritage Park (Taman Warisan Pertanian)', NULL, '09:30', 'Putrajaya', 'Discover Malaysia\\\\\\\'s agricultural heritage at this park, showcasing traditional crops like rubber, oil palm, and various fruit trees. Learn about traditional farming methods.', NULL, NULL),
('ITEM0000348', 'TRIP0000030', 'Day 2', 'Lunch in Putrajaya & Cruise Tasik Putrajaya (Traditional Boat)', NULL, '12:30', 'Putrajaya', 'Enjoy lunch in Putrajaya. Afterwards, experience a more traditional ride on a \\\\\\\"Perahu Dondang Sayang\\\\\\\" for a different perspective of the lake.', NULL, NULL),
('ITEM0000349', 'TRIP0000030', 'Day 3', 'Kuala Gandah Elephant Conservation Centre', NULL, '09:00', 'Lanchang, Pahang (Day trip from Klang Valley, approx. 1.5-2 hours drive)', 'A heartwarming experience at this conservation centre dedicated to rescued elephants. Learn about their rehabilitation, watch feeding sessions, and observe them in a semi-wild environment.', NULL, NULL),
('ITEM0000350', 'TRIP0000030', 'Day 3', 'Lunch near Kuala Gandah & Depart', NULL, '13:00', 'Lanchang/nearby town', 'Have lunch at a local eatery near the conservation center before beginning your journey back and departing from Klang Valley.', NULL, NULL),
('ITEM0000351', 'TRIP0000031', 'Day 1', 'Arrival in Port Dickson & Hotel Check-in', 1, '10:00', 'Port Dickson, Negeri Sembilan', 'Arrive in Port Dickson and check into your chosen beach resort or hotel.', NULL, NULL),
('ITEM0000352', 'TRIP0000031', 'Day 1', 'Lunch at Local Seafood Restaurant & Army Museum', 2, '12:30', 'Port Dickson', 'Enjoy fresh seafood lunch with a view of the sea. Afterwards, explore the rich military history of Malaysia at the Army Museum, featuring tanks, fighter jets, and historical exhibits.', NULL, NULL),
('ITEM0000353', 'TRIP0000031', 'Day 1', 'Relax at Teluk Kemang Beach & PD Waterfront Dinner', 3, '16:30', 'Teluk Kemang & PD Waterfront, Port Dickson', 'Enjoy swimming or sunbathing at Teluk Kemang, one of Port Dickson\\\'s most popular beaches. Later, have dinner at the PD Waterfront, a popular spot for evening strolls and F&B.', NULL, NULL),
('ITEM0000354', 'TRIP0000031', 'Day 2', 'Cape Rachado Lighthouse (Tanjung Tuan)', 4, '09:00', 'Tanjung Tuan, Port Dickson', 'Hike up to Malaysia\\\'s oldest lighthouse, offering stunning panoramic views of the coastline and the Strait of Malacca. It\\\'s also a bird sanctuary.', NULL, NULL),
('ITEM0000355', 'TRIP0000031', 'Day 2', 'PD Ostrich Show Farm & Lunch', 5, '11:30', 'Port Dickson', 'Get up close with ostriches, feed them, and even try riding one (for kids/light adults). There are also other farm animals. Have a casual lunch nearby.', NULL, NULL),
('ITEM0000356', 'TRIP0000031', 'Day 2', 'Blue Lagoon Beach & Dinner', 6, '15:00', 'Blue Lagoon, Port Dickson', 'A quieter and more picturesque beach, ideal for a relaxing afternoon swim or simply enjoying the tranquil surroundings. Enjoy a final dinner in Port Dickson, perhaps catching the sunset.', NULL, NULL),
('ITEM0000357', 'TRIP0000031', 'Day 3', 'Seri Menanti Royal Museum (Istana Lama)', 7, '09:30', 'Seri Menanti, Kuala Pilah, Negeri Sembilan', 'Visit the stunning traditional wooden palace, built without nails, which now serves as a museum showcasing the state\\\'s royal history and Minangkabau architecture.', NULL, NULL),
('ITEM0000358', 'TRIP0000031', 'Day 3', 'Lunch in Seremban & Depart', 8, '13:30', 'Seremban town', 'Try famous Seremban delicacies like Seremban Siew Pau (baked buns with meat filling) or Seremban Hakka Mee for lunch before departing from Negeri Sembilan.', NULL, NULL),
('ITEM0000359', 'TRIP0000032', 'Day 1', 'Arrival in Seremban & State Museum', 1, '10:00', 'Seremban, Negeri Sembilan', 'Arrive in Seremban, the capital of Negeri Sembilan. Start by visiting the State Museum (Muzium Negeri Sembilan) to learn about the history and unique Minangkabau culture of the state.', NULL, NULL),
('ITEM0000360', 'TRIP0000032', 'Day 1', 'Lunch at Pasar Besar Seremban & Seri Menanti Royal Museum', 2, '12:30', 'Seremban & Seri Menanti, Kuala Pilah, Negeri Sembilan', 'Experience a bustling local market for lunch. Afterwards, drive to Seri Menanti, the royal capital, to explore the impressive Istana Lama, a magnificent wooden palace reflecting Minangkabau architecture.', NULL, NULL),
('ITEM0000361', 'TRIP0000032', 'Day 1', 'Dinner in Seremban', 3, '19:00', 'Seremban', 'Enjoy a traditional Malay dinner at a local restaurant in Seremban.', NULL, NULL),
('ITEM0000362', 'TRIP0000032', 'Day 2', 'Jeram Toi Waterfall & Picnic Lunch', 4, '09:00', 'Jelebu, Negeri Sembilan', 'Head to Jeram Toi Waterfall, a multi-tiered waterfall in a serene rainforest setting. Enjoy a refreshing dip and have a packed picnic lunch amidst nature.', NULL, NULL),
('ITEM0000363', 'TRIP0000032', 'Day 2', 'Muzium Adat (Customs Museum), Kuala Klawang & Dinner', 5, '14:30', 'Kuala Klawang, Jelebu, Negeri Sembilan', 'Learn about the \\\"Adat Perpatih\\\" matrilineal customs unique to Negeri Sembilan at this museum. Enjoy dinner at a local restaurant in Kuala Klawang or Seremban.', NULL, NULL),
('ITEM0000364', 'TRIP0000032', 'Day 3', 'Lenggeng Eco Agro Farm', 6, '09:30', 'Lenggeng, Negeri Sembilan', 'Visit an agro farm for fruit picking (seasonal), honey harvesting, or learn about organic farming. They often have petting zoos and fun activities.', NULL, NULL),
('ITEM0000365', 'TRIP0000032', 'Day 3', 'Lunch & Depart', 7, '12:00', 'Local restaurant', 'Enjoy a simple local lunch before departing from Negeri Sembilan.', NULL, NULL),
('ITEM0000366', 'TRIP0000033', 'Day 1', 'Seri Menanti Royal Museum (Istana Lama)', 1, '09:30', 'Seri Menanti, Kuala Pilah, Negeri Sembilan', 'visiting the magnificent Istana Lama, a traditional wooden palace built without nails, now serving as a museum showcasing the state\\\'s royal history and unique Minangkabau architecture.', NULL, NULL),
('ITEM0000367', 'TRIP0000033', 'Day 1', 'Lunch in Kuala Pilah Town', 2, '12:30', 'Kuala Pilah, Negeri Sembilan', 'Head to the nearby Kuala Pilah town for a traditional Negeri Sembilan lunch. Look for local eateries serving Masak Lemak Cili Api (spicy coconut milk curry) or Rendang Minang.', NULL, NULL),
('ITEM0000368', 'TRIP0000033', 'Day 1', 'Ulu Bendul Recreational Park', 3, '14:30', 'Kuala Pilah, Negeri Sembilan', 'After lunch, journey to Ulu Bendul Recreational Park. Enjoy the serene rainforest environment, take a refreshing dip in the cool river, or simply relax amidst nature. It\\\'s an ideal spot for a leisurely stroll and fresh air.', NULL, NULL),
('ITEM0000369', 'TRIP0000034', 'Day 1', 'Arrival & Welcome Briefing', 1, '08:00', 'Kuantan Town', 'Meet and greet at Kuantan, itinerary briefing', NULL, NULL),
('ITEM0000370', 'TRIP0000034', 'Day 1', 'Visit Masjid Sultan Ahmad Shah', 2, '10:00', 'Kuantan', 'Visit the iconic state mosque with Islamic architecture', NULL, NULL),
('ITEM0000371', 'TRIP0000034', 'Day 1', 'Lunch', 3, '12:00', 'Kuantan', 'Local Malay cuisine', NULL, NULL),
('ITEM0000372', 'TRIP0000034', 'Day 1', 'Cherating Turtle Sanctuary Visit', 4, '14:00', 'Cherating', 'Learn about turtle conservation', NULL, NULL),
('ITEM0000373', 'TRIP0000034', 'Day 1', 'Beach Time & Batik Workshop', 5, '16:00', 'Cherating', 'Relax and join a traditional batik painting class', NULL, NULL),
('ITEM0000374', 'TRIP0000034', 'Day 1', 'Dinner & Hotel Check-in', 6, '19:00', 'Cherating', 'Seaside dinner and overnight stay', NULL, NULL),
('ITEM0000375', 'TRIP0000034', 'Day 2', 'Depart to Taman Negara', 7, '08:00', 'Jerantut', 'Travel to Taman Negara via Jerantut', NULL, NULL),
('ITEM0000376', 'TRIP0000034', 'Day 2', 'Lunch', 8, '12:30', 'Kuala Tahan', 'Traditional rainforest lunch', NULL, NULL),
('ITEM0000377', 'TRIP0000034', 'Day 2', 'Jungle Trek & Canopy Walk', 9, '14:00', 'Taman Negara', 'Explore the rainforest trail and walk above the trees', NULL, NULL),
('ITEM0000378', 'TRIP0000034', 'Day 2', 'River Cruise', 10, '17:00', 'Taman Negara', 'Evening boat ride on Sungai Tembeling', NULL, NULL),
('ITEM0000379', 'TRIP0000034', 'Day 2', 'Dinner', 11, '19:30', 'Taman Negara', 'Night jungle BBQ', NULL, NULL),
('ITEM0000380', 'TRIP0000034', 'Day 3', 'Orang Asli Village Visit', 12, '08:00', 'Taman Negara', 'Cultural immersion with the indigenous Batek tribe', NULL, NULL),
('ITEM0000381', 'TRIP0000034', 'Day 3', 'Checkout & Return', 13, '11:00', 'Departure from Jerantut', 'Return journey with packed lunch', NULL, NULL),
('ITEM0000382', 'TRIP0000035', 'Day 1', 'Depart to Genting Highlands', 1, '08:30', 'Awana Station', 'Travel to Awana Skyway and ride the cable car', NULL, NULL),
('ITEM0000383', 'TRIP0000035', 'Day 1', 'Chin Swee Temple Visit', 2, '10:00', 'Chin Swee Temple', 'Scenic mountaintop temple visit', NULL, NULL),
('ITEM0000384', 'TRIP0000035', 'Day 1', 'Lunch', 3, '12:30', 'Genting Highlands', 'Dine at temple café or SkyAvenue', NULL, NULL),
('ITEM0000385', 'TRIP0000035', 'Day 1', 'Theme Park Leisure', 4, '14:00', 'Genting Highlands', 'Explore Genting SkyWorlds or indoor rides', NULL, NULL),
('ITEM0000386', 'TRIP0000035', 'Day 1', 'Shopping at Premium Outlets', 5, '18:00', 'Genting Premium Outlets', 'Optional luxury shopping', NULL, NULL),
('ITEM0000387', 'TRIP0000035', 'Day 1', 'Hotel Check-in & Dinner', 6, '20:00', 'Genting First World Hotel', 'Relax at hotel and enjoy mountain air', NULL, NULL),
('ITEM0000388', 'TRIP0000035', 'Day 2', 'Depart to Cameron Highlands', 7, '08:30', '-', 'Scenic 3–4 hour drive to the next highland destination', NULL, NULL),
('ITEM0000389', 'TRIP0000035', 'Day 2', 'Lunch Stop', 8, '12:30', 'Tanah Rata', 'Eat at local restaurant en route or in Tanah Rata', NULL, NULL),
('ITEM0000390', 'TRIP0000035', 'Day 2', 'Tea Plantation Tour', 9, '14:00', 'BOH Plantation', 'Guided walk at BOH Tea Gardens with tasting', NULL, NULL),
('ITEM0000391', 'TRIP0000035', 'Day 2', 'Strawberry Farm Visit', 10, '16:00', 'Brinchang', 'Enjoy strawberry picking and shopping', NULL, NULL),
('ITEM0000392', 'TRIP0000035', 'Day 2', 'Steamboat Dinner', 11, '19:00', 'Tanah Rata', 'Hotpot dinner in cool weather', NULL, NULL),
('ITEM0000393', 'TRIP0000035', 'Day 2', 'Overnight Stay', 12, '21:00', 'Cameron Highlands', 'Rest at hillside hotel', NULL, NULL),
('ITEM0000394', 'TRIP0000035', 'Day 3', 'Mossy Forest Walk', 13, '09:00', 'Mossy Forest', 'Explore misty forest on Mount Brinchang', NULL, NULL),
('ITEM0000395', 'TRIP0000035', 'Day 3', 'Lavender Garden', 14, '11:00', 'Lavender Garden', 'Enjoy colorful garden and photo ops', NULL, NULL),
('ITEM0000396', 'TRIP0000035', 'Day 3', 'Local Market Shopping', 15, '13:00', 'Kea Farm Market', 'Buy fresh produce and souvenirs', NULL, NULL),
('ITEM0000397', 'TRIP0000035', 'Day 3', 'Depart for City', 16, '15:00', 'Departure Point', 'Return to original departure point', NULL, NULL),
('ITEM0000398', 'TRIP0000036', 'Day 1', 'Depart to Gunung Senyum', 1, '07:00', 'Gunung Senyum', 'Early trip to ancient limestone hills', NULL, NULL),
('ITEM0000399', 'TRIP0000036', 'Day 1', 'Cave Exploration', 2, '10:00', 'Gunung Senyum', 'Guided tour of limestone caves and legends', NULL, NULL),
('ITEM0000400', 'TRIP0000036', 'Day 1', 'Picnic Lunch', 3, '13:00', 'Gunung Senyum Base', 'Packed local lunch near the cave', NULL, NULL),
('ITEM0000401', 'TRIP0000036', 'Day 1', 'Drive to Jerangkang Falls', 4, '15:00', 'Jerangkang', 'Transfer to waterfall site', NULL, NULL),
('ITEM0000402', 'TRIP0000036', 'Day 1', 'Waterfall Trekking & Camping', 5, '17:00', 'Jerangkang Waterfall', 'Set up camp and enjoy waterfall swimming', NULL, NULL),
('ITEM0000403', 'TRIP0000036', 'Day 2', 'Depart to Mersing Jetty', 6, '08:00', 'Mersing', 'Travel for Tioman Island ferry', NULL, NULL),
('ITEM0000404', 'TRIP0000036', 'Day 2', 'Ferry to Tioman Island', 7, '12:00', 'Pulau Tioman', 'Scenic boat ride', NULL, NULL),
('ITEM0000405', 'TRIP0000036', 'Day 2', 'Snorkeling Session', 8, '15:00', 'Tioman Marine Park', 'Explore vibrant coral reefs', NULL, NULL),
('ITEM0000406', 'TRIP0000036', 'Day 2', 'Dinner & Homestay', 9, '18:00', 'Kampung Tekek', 'Settle in and enjoy island cuisine', NULL, NULL),
('ITEM0000407', 'TRIP0000036', 'Day 3', 'Island Hopping', 10, '09:00', 'Tioman', 'Visit nearby beaches and villages', NULL, NULL),
('ITEM0000408', 'TRIP0000036', 'Day 3', 'Seafood Lunch', 11, '12:00', 'Tioman Local Restaurant', 'Fresh seafood by the beach', NULL, NULL),
('ITEM0000409', 'TRIP0000036', 'Day 3', 'Jungle Trail Hike', 12, '14:00', 'Tioman Forest Trail', 'Short guided hike into the rainforest', NULL, NULL),
('ITEM0000410', 'TRIP0000036', 'Day 3', 'Cultural Night', 13, '19:00', 'Tioman Village', 'Watch local performances or games', NULL, NULL),
('ITEM0000411', 'TRIP0000036', 'Day 4', 'Ferry Return', 14, '08:00', 'Mersing', 'Depart from island', NULL, NULL),
('ITEM0000412', 'TRIP0000036', 'Day 4', 'Lunch and Goodbye', 15, '12:00', 'Mersing or onboard', 'Conclude trip with meal', NULL, NULL),
('ITEM0000413', 'TRIP0000037', 'Day 1', 'Depart to Batu Gajah', 1, '08:00', 'Perak', 'Begin journey from Ipoh or KL', NULL, NULL),
('ITEM0000414', 'TRIP0000037', 'Day 1', 'Visit Kellie’s Castle', 2, '10:00', 'Batu Gajah', 'Explore the mysterious Scottish mansion ruins', NULL, NULL),
('ITEM0000415', 'TRIP0000037', 'Day 1', 'Lunch', 3, '12:00', 'Batu Gajah', 'Local cuisine by the riverside', NULL, NULL),
('ITEM0000416', 'TRIP0000037', 'Day 1', 'Travel to Teluk Intan', 4, '14:00', 'Teluk Intan', 'Drive to heritage town', NULL, NULL),
('ITEM0000417', 'TRIP0000037', 'Day 1', 'Visit Leaning Tower', 5, '15:30', 'Teluk Intan', 'Explore and photograph the iconic leaning clock tower', NULL, NULL),
('ITEM0000418', 'TRIP0000037', 'Day 1', 'Dinner & Hotel Check-in', 6, '18:30', 'Teluk Intan', 'Traditional Perak meal and rest', NULL, NULL),
('ITEM0000419', 'TRIP0000037', 'Day 2', 'Head to Pasir Salak', 7, '08:00', 'Pasir Salak', 'Cultural landmark visit', NULL, NULL),
('ITEM0000420', 'TRIP0000037', 'Day 2', 'Pasir Salak Historical Complex', 8, '09:00', 'Pasir Salak', 'Learn about Malay warriors and colonial history', NULL, NULL),
('ITEM0000421', 'TRIP0000037', 'Day 2', 'Local Product Stop', 9, '11:30', 'Kampung Gajah', 'Buy souvenirs and snacks', NULL, NULL),
('ITEM0000422', 'TRIP0000037', 'Day 2', 'Return', 10, '12:30', 'Departure location', 'End of cultural trip', NULL, NULL),
('ITEM0000423', 'TRIP0000038', 'Day 1', 'Depart to Gua Tempurung', 1, '08:00', 'Gopeng', 'Start from Ipoh or KL', NULL, NULL),
('ITEM0000424', 'TRIP0000038', 'Day 1', 'Cave Exploration', 2, '09:30', 'Gua Tempurung', 'Guided trek inside limestone caves', NULL, NULL),
('ITEM0000425', 'TRIP0000038', 'Day 1', 'Lunch', 3, '12:00', 'Gopeng', 'Local lunch at Gopeng town', NULL, NULL),
('ITEM0000426', 'TRIP0000038', 'Day 1', 'Water Rafting / Optional River Dip', 4, '13:30', 'Kampar River', 'Optional light water activity', NULL, NULL),
('ITEM0000427', 'TRIP0000038', 'Day 1', 'Travel to Tambun', 5, '16:30', 'Tambun', 'Move to hotel near Lost World', NULL, NULL),
('ITEM0000428', 'TRIP0000038', 'Day 1', 'Check-in & Dinner', 6, '18:30', 'Tambun', 'Dinner near hot springs area', NULL, NULL),
('ITEM0000429', 'TRIP0000038', 'Day 1', 'Night Hot Spring Soak', 7, '20:00', 'Lost World Hot Springs', 'Relax in natural hot springs', NULL, NULL),
('ITEM0000430', 'TRIP0000038', 'Day 2', 'Theme Park Time', 8, '09:00', 'Lost World of Tambun', 'Fun rides, petting zoo, and water park', NULL, NULL),
('ITEM0000431', 'TRIP0000038', 'Day 2', 'Lunch', 9, '12:30', 'Tambun', 'Lunch in theme park café', NULL, NULL),
('ITEM0000432', 'TRIP0000038', 'Day 2', 'Return Journey', 10, '14:00', 'Departure location', 'Trip ends with full recharge', NULL, NULL),
('ITEM0000433', 'TRIP0000039', 'Day 1', 'Depart to Lumut Jetty', 1, '08:00', 'Lumut', 'Travel to Pangkor Island ferry', NULL, NULL),
('ITEM0000434', 'TRIP0000039', 'Day 1', 'Ferry to Pangkor Island', 2, '10:00', 'Pangkor', 'Scenic 30-minute boat ride', NULL, NULL),
('ITEM0000435', 'TRIP0000039', 'Day 1', 'Check-in & Island Tour', 3, '11:00', 'Pangkor', 'Hotel check-in, island sightseeing', NULL, NULL),
('ITEM0000436', 'TRIP0000039', 'Day 1', 'Seafood Lunch', 4, '13:00', 'Pangkor Town', 'Fresh catch of the day', NULL, NULL),
('ITEM0000437', 'TRIP0000039', 'Day 1', 'Dutch Fort Visit', 5, '15:00', 'Teluk Gedung', 'Explore 17th-century Dutch fortress ruins', NULL, NULL),
('ITEM0000438', 'TRIP0000039', 'Day 1', 'Beach Leisure', 6, '17:00', 'Coral Beach', 'Relax or enjoy beach activities', NULL, NULL),
('ITEM0000439', 'TRIP0000039', 'Day 1', 'Island Dinner', 7, '19:00', 'Pangkor', 'Dinner by the sea', NULL, NULL),
('ITEM0000440', 'TRIP0000039', 'Day 2', 'Ferry Back to Mainland', 8, '08:00', 'Lumut', 'Depart back to Lumut', NULL, NULL),
('ITEM0000441', 'TRIP0000039', 'Day 2', 'Travel to Taiping', 9, '10:00', 'Taiping', 'Road trip to colonial town', NULL, NULL),
('ITEM0000442', 'TRIP0000039', 'Day 2', 'Lunch in Old Town', 10, '12:00', 'Taiping', 'Dine in classic café', NULL, NULL),
('ITEM0000443', 'TRIP0000039', 'Day 2', 'Taiping Old Street Tour', 11, '14:00', 'Taiping', 'Visit colonial buildings and galleries', NULL, NULL),
('ITEM0000444', 'TRIP0000039', 'Day 2', 'Taiping Lake Garden Walk', 12, '16:30', 'Taiping', 'Scenic walk in Malaysia’s oldest public garden', NULL, NULL),
('ITEM0000445', 'TRIP0000039', 'Day 2', 'Dinner & Stay', 13, '19:00', 'Taiping', 'Rest in heritage hotel', NULL, NULL),
('ITEM0000446', 'TRIP0000039', 'Day 3', 'Zoo Taiping Visit', 14, '08:30', 'Taiping Zoo', 'Optional wildlife visit', NULL, NULL),
('ITEM0000447', 'TRIP0000039', 'Day 3', 'Souvenir Stop & Return', 15, '11:00', 'Departure', 'Last photo and shopping', NULL, NULL),
('ITEM0000448', 'TRIP0000004', 'Day 1', 'Arrival & Hotel Check-in', NULL, '08:00', 'Arau KTM Station or Kangar Bus Terminal', 'Begin your Perlis adventure. After checking in or dropping off luggage, you\\\\\\\'ll be ready to start exploring', NULL, NULL),
('ITEM0000449', 'TRIP0000004', 'Day 1', 'Breakfast at local eatery ', NULL, '08:30', 'Arau Kopi Perlis', 'Indulge in local delights like Nasi Lemak, Roti Canai, or Laksa Perlis to kickstart your day.', NULL, NULL),
('ITEM0000450', 'TRIP0000004', 'Day 1', 'Explore Gua Kelam ', NULL, '10:30', 'Gua Kelam, Kaki Bukit', 'Discover Gua Kelam, a fascinating limestone cave known for its unique rock formations and a 370-meter wooden walkway. Learn about its history as a tin mining route.', NULL, NULL),
('ITEM0000451', 'TRIP0000004', 'Day 1', 'Enjoy local cuisine', NULL, '12:30', 'Cili Kampung', 'Have lunch at a local restaurant, perhaps trying some of Perlis\\\\\\\'s famous grilled fish dishes.', NULL, NULL),
('ITEM0000452', 'TRIP0000004', 'Day 1', 'Wildlife interaction and education', NULL, '15:00', 'Perlis Snake and Reptile Farm', 'Get up close with various species of snakes and other reptiles. This farm is also a research facility for anti-venom production.', NULL, NULL),
('ITEM0000453', 'TRIP0000004', 'Day 1', 'Dinner at Kuala Perlis', NULL, '18:00', 'Indulge in fresh seafood. The fishing town is known for good and affordable seafood', 'Indulge in fresh seafood. The fishing town is known for good and affordable seafood.', NULL, NULL),
('ITEM0000454', 'TRIP0000004', 'Day 2', 'Visit Perlis State Park', NULL, '08:00', 'Taman Negeri Perlis', 'Explore the natural beauty of the park. Choose from various activities like jungle trekking, bird watching or cave exploration.', NULL, NULL),
('ITEM0000455', 'TRIP0000004', 'Day 2', 'Shopping and Lunch at Padang Besar', NULL, '12:00', 'Padang Besar', 'Indulge in some retail therapy at Padang Besar, a bustling border town famous for its markets (Arked Niaga Padang Besar, Padang Waremart). You can find various goods from both Malaysia and Thailand, from clothing to local products.', NULL, NULL),
('ITEM0000456', 'TRIP0000004', 'Day 2', 'Panoramic views and photography', NULL, '14:00', 'Wang Kelian,Padang Besar', 'Ascend to Wang Kelian Viewpoint for breathtaking panoramic views of the Malaysia-Thailand border and the surrounding hills. On clear days, you might even see the \\\\\\\"sea of clouds\\\\\\\" phenomenon.', NULL, NULL),
('ITEM0000457', 'TRIP0000004', 'Day 2', 'Head back to a central location or directly to your departure point', NULL, '16:30', 'Kangar/Arau/Departure point', 'Prepare for your departure from Perlis, carrying memories of its serene charm.', NULL, NULL),
('ITEM0000458', 'TRIP0000005', 'Day 1', 'Arrival & Hotel Check-in', NULL, '08:00', 'Arau KTM Station or Kangar Bus Terminal', 'Arrive in Perlis (e.g., Arau KTM Station or Kangar Bus Terminal). Meet your guide/driver and transfer to your hotel for check-in and luggage drop-off.', NULL, NULL),
('ITEM0000459', 'TRIP0000005', 'Day 1', 'Enjoy a traditional Malaysian breakfast', NULL, '09:30', 'Sadiah Cafe', 'Start your day with local favorites like Nasi Lemak, Roti Canai, or local kuih, accompanied by Malaysian-style coffee or tea.', NULL, NULL),
('ITEM0000460', 'TRIP0000005', 'Day 1', 'Visit the Perlis Royal Palace and Royal Mosque', NULL, '11:00', 'Istana Arau & Royal Mosque, Arau', 'Discover the majestic Istana Arau, the official residence of the Raja of Perlis, and the beautiful Royal Mosque, showcasing unique architectural styles.', NULL, NULL),
('ITEM0000461', 'TRIP0000005', 'Day 1', 'Enjoy local lunch', NULL, '13:00', 'Restoran Api-Api Ikan Bakar', 'Have lunch at a local restaurant, trying some of Perlis\\\\\\\'s famous grilled fish dishes.', NULL, NULL),
('ITEM0000462', 'TRIP0000005', 'Day 1', 'Cultural and historical exploration', NULL, '14:30', 'Kota Kayang Museum', 'Delve into Perlis\\\\\\\'s rich past at the Kota Kayang Museum, which exhibits ancient artifacts, royal regalia, and traditional crafts, offering insights into the state\\\\\\\'s heritage.', NULL, NULL),
('ITEM0000463', 'TRIP0000005', 'Day 1', 'Leisurely stroll and sunset viewing', NULL, '17:30', 'Kuala Perlis Waterfront', 'Enjoy the calm ambiance of Kuala Perlis Waterfront. Watch the fishing boats, relax by the sea, and possibly catch a beautiful sunset.', NULL, NULL),
('ITEM0000464', 'TRIP0000005', 'Day 2', 'Enjoy breakfast at your hotel', NULL, '08:00', 'Hotel or nearby cafe', 'Fuel up for a day of exploration.', NULL, NULL),
('ITEM0000465', 'TRIP0000005', 'Day 2', 'Explore the famous limestone cave', NULL, '10:00', 'Gua Kelam', 'Walk through the intriguing 370-meter wooden walkway inside Gua Kelam, a unique \\\\\\\"cave of darkness\\\\\\\" historically used for tin mining.', NULL, NULL),
('ITEM0000466', 'TRIP0000005', 'Day 2', 'Visit a unique research and exhibition farm', NULL, '12:00', 'Perlis Snake & Reptile Farm', 'See various species of snakes and other reptiles up close. This farm plays a role in anti-venom production.', NULL, NULL),
('ITEM0000467', 'TRIP0000005', 'Day 2', 'Lunch in Kaki Bukit/Padang Besar Area', NULL, '13:30', 'Wantour Corner', 'Enjoy a hearty lunch at a local restaurant, perhaps trying some regional specialties.', NULL, NULL),
('ITEM0000468', 'TRIP0000005', 'Day 2', 'Scenic overlook and photography', NULL, '15:00', 'Wang Kelian, Padang Besar', 'Ascend to Wang Kelian Viewpoint for stunning panoramic vistas of the Malaysia-Thailand border and lush landscapes. On a clear day, you might experience a \\\\\\\"sea of clouds.\\\\\\\"', NULL, NULL),
('ITEM0000469', 'TRIP0000005', 'Day 2', 'Border Shopping at Padang Besar', NULL, '16:30', 'Padang Besar', 'Explore the bustling border town of Padang Besar, famous for its markets (Arked Niaga Padang Besar, Padang Waremart) offering a variety of goods from both countries.', NULL, NULL),
('ITEM0000470', 'TRIP0000005', 'Day 3', 'Enjoy your final breakfast in Perlis', NULL, '08:30', 'Hotel or Kafe Tepi Rumah', 'Savor local breakfast dishes or opt for hotel breakfast.', NULL, NULL),
('ITEM0000471', 'TRIP0000005', 'Day 3', 'Agro-tourism and local product tasting', NULL, '10:00', 'Ladang Nipah Kipli', 'Visit a unique nipah palm plantation. Learn about the process of extracting nipah sap and try the refreshing \\\\\\\'Air Nira Nipah\\\\\\\' (nipah sap drink), a local specialty.', NULL, NULL),
('ITEM0000472', 'TRIP0000005', 'Day 3', 'Relaxing walk and photography', NULL, '11:30', 'Tasik Melati Recreational Park', 'Enjoy the peaceful ambiance of Tasik Melati, a beautiful lake park with numerous small islands, perfect for a leisurely stroll and photo opportunities.', NULL, NULL),
('ITEM0000473', 'TRIP0000005', 'Day 3', 'Final Perlis lunch', NULL, '13:00', 'Restoran Anjung Keli', 'Enjoy authentic Malay food especially the sambal here.', NULL, NULL),
('ITEM0000474', 'TRIP0000005', 'Day 3', 'Departure', NULL, '15:00', 'Arau KTM Station or Kangar Bus Terminal ', 'Transfer to Arau KTM Station or Kangar Bus Terminal for your departure. Bid farewell to Perlis, taking with you memories of its serene beauty and unique charm.', NULL, NULL),
('ITEM0000475', 'TRIP0000006', 'Day 1', 'Arrival & Guesthouse Check-in', NULL, '08:00', 'Chinta Chinta Cottage, Arau', 'Arrive in Perlis (e.g., Arau KTM Station). Meet your tour guide/driver and transfer to your unique guesthouse.', NULL, NULL),
('ITEM0000476', 'TRIP0000006', 'Day 1', 'Breakfast at a Traditional \\\\\\\'Warung\\\\\\\'', NULL, '08:30', 'Warung Kak Zah Nasi Lemak', 'Savor authentic local breakfast dishes like \\\\\\\'nasi lemak bungkus\\\\\\\' or \\\\\\\'roti canai\\\\\\\' with a cup of \\\\\\\'kopi-o\\\\\\\' at a beloved local spot.', NULL, NULL),
('ITEM0000477', 'TRIP0000006', 'Day 1', 'Explore a vibrant paper flower garden', NULL, '10:30', 'Taman Bunga Kertas Tuanku Lailatul Shahreen, Arau', 'Wander through this beautiful garden dedicated to various types of bougainvillea (paper flowers), offering a colorful and serene experience. It\\\\\\\'s a less crowded alternative to more popular parks.', NULL, NULL),
('ITEM0000478', 'TRIP0000006', 'Day 1', 'Enjoy fresh seafood or local dishes by the river', NULL, '12:30', 'Restoran Nelayan, Kuala Perlis', 'Indulge in fresh catch, especially grilled fish (\\\\\\\'ikan bakar\\\\\\\') or \\\\\\\'mentarang\\\\\\\' (razor clams, if in season), enjoying the calming riverine views.', NULL, NULL),
('ITEM0000479', 'TRIP0000006', 'Day 1', 'Restoran Nelayan, Kuala Perlis', NULL, '15:00', 'Ladang Burung Unta Perlis (Perlis Ostrich Farm), Kangar', 'A unique agro-tourism experience where you can get up close with ostriches, feed them, and learn about ostrich farming. Great for families and animal lovers.', NULL, NULL),
('ITEM0000480', 'TRIP0000006', 'Day 1', 'Enjoy scenic views and a light snack/coffee', NULL, '18:00', 'Bukit Chabang, Beseri', 'Often compared to a \\\\\\\'miniature New Zealand\\\\\\\', Bukit Chabang offers stunning views with its unique twin limestone outcrops. Find a spot to enjoy the landscape and maybe a local snack.', NULL, NULL),
('ITEM0000481', 'TRIP0000006', 'Day 1', 'Enjoy a local dinner', NULL, '19:00', 'Restoran Anjung Keli', 'Experience a cozy dinner at a well-regarded local restaurant known for its authentic Perlis cuisine.', NULL, NULL),
('ITEM0000482', 'TRIP0000006', 'Day 2', 'Enjoy a modern breakfast with local twists', NULL, '08:00', 'Ngopi, Kangar', 'Experience Perlis\\\\\\\'s growing cafe scene, offering a blend of traditional flavors and contemporary settings.', NULL, NULL),
('ITEM0000483', 'TRIP0000006', 'Day 2', 'Explore a vast collection of medicinal plants', NULL, '10:00', 'Taman Herba (Perlis Herbal Forest), Kangar', 'Wander through this extensive herbal forest, home to over 6,000 species of herbs, spices, and traditional medicinal plants. It\\\\\\\'s an educational and serene experience.', NULL, NULL),
('ITEM0000484', 'TRIP0000006', 'Day 2', 'Visit a local vineyard and taste grape products', NULL, '12:00', 'Taman Anggur Perlis, Padang Siding', 'Surprising find in Perlis! Learn about grape cultivation in a tropical climate and sample fresh grapes or grape-based products.', NULL, NULL),
('ITEM0000485', 'TRIP0000006', 'Day 2', 'Savor authentic village-style cooking', NULL, '14:00', 'Restoran Suri Masakan Melayu Asli', 'Enjoy a traditional Malay meal, often served \\\\\\\"buffet-style\\\\\\\" with a wide variety of dishes, giving you a true taste of local home cooking.', NULL, NULL),
('ITEM0000486', 'TRIP0000006', 'Day 2', 'Head back to a central location or directly to your departure point', NULL, '16:30', 'Arau KTM Station or Kangar Bus Terminal (Departure Point)', 'Conclude your Perlis adventure with memories of its hidden natural beauty and unique local experiences.', NULL, NULL),
('ITEM0000487', 'TRIP0000007', 'Day 1', 'Arrival & Hotel Check-in', NULL, '09:00', 'The Blue Mansion (Cheong Fatt Tze)', 'Settle into the charming ambiance of a heritage hotel, ideally located within the UNESCO World Heritage Zone for easy walking access to attractions.', NULL, NULL),
('ITEM0000488', 'TRIP0000007', 'Day 1', 'Savor a classic Penang breakfast', NULL, '10:00', 'Toh Soon Cafe', 'Indulge in charcoal-toasted bread with kaya (coconut jam) and butter, soft-boiled eggs, and aromatic Hainanese coffee. A true local start to your day.', NULL, NULL),
('ITEM0000489', 'TRIP0000007', 'Day 1', 'Explore historic waterfront settlements and iconic murals', NULL, '11:30', 'Chew Jetty, Armenian Street and Lebuh Ah Quee', 'Wander through Chew Jetty, one of the famous clan jetties built on stilts, offering a glimpse into traditional Chinese community life. Then, lose yourself in the labyrinthine lanes of Armenian Street and its surroundings, seeking out Ernest Zacharevic\\\\\\\'s famous murals and other unique iron caricatures.', NULL, NULL),
('ITEM0000490', 'TRIP0000007', 'Day 1', 'Experience Penang\\\\\\\'s quintessential rice and curry dish', NULL, '13:45', 'Nasi Kandar Line Clear', 'Choose from a bewildering array of curries, fried chicken, fish, and vegetables to top your rice, all drenched in a flavorful mix of gravies (\\\\\\\"kuah banjir\\\\\\\").', NULL, NULL),
('ITEM0000491', 'TRIP0000007', 'Day 1', 'Step into the opulent world of the Peranakan community.', NULL, '15:00', 'Pinang Peranakan Mansion, Church Street.', 'Explore this lavishly restored mansion, once the home of a wealthy Baba merchant. It showcases thousands of antiques, intricate furniture, and a deep insight into the unique Baba-Nyonya culture.', NULL, NULL),
('ITEM0000492', 'TRIP0000007', 'Day 1', 'Dinner - George Town Hawker Food Extravaganza', NULL, '19:00', 'New Lane Hawker Centre', 'Sample a diverse range of Penang\\\\\\\'s best street food, from Char Koay Teow to Hokkien Mee, Rojak, and Satay. The atmosphere is bustling and lively.', NULL, NULL),
('ITEM0000493', 'TRIP0000007', 'Day 2', 'Enjoy a contemporary breakfast in a stylish cafe setting', NULL, '08:30', 'ChinaHouse', 'Experience George Town\\\\\\\'s thriving cafe culture, where traditional flavors meet modern aesthetics.', NULL, NULL),
('ITEM0000494', 'TRIP0000007', 'Day 2', 'Visit one of the most magnificent clan temples', NULL, '10:00', 'Khoo Kongsi, Cannon Square', 'Marvel at the intricate architecture, elaborate carvings, and rich history of the Khoo Kongsi, a testament to the Chinese clan associations in Penang. It\\\\\\\'s a UNESCO World Heritage site property.', NULL, NULL),
('ITEM0000495', 'TRIP0000007', 'Day 2', 'Immerse yourself in the sights, sounds, and smells of Little India', NULL, '12:00', 'Little India & Sri Mahamariamman Temple', 'Wander through the colorful streets of Little India, filled with textile shops, spice vendors, and flower garlands. Visit the stunning Sri Mahamariamman Temple, Penang\\\\\\\'s oldest Hindu temple, adorned with elaborate sculptures.', NULL, NULL),
('ITEM0000496', 'TRIP0000007', 'Day 2', 'Enjoy a traditional South Indian meal served on a banana leaf', NULL, '13:30', 'Restoran Thali NR', 'A vibrant and flavorful culinary experience. Choose from a variety of curries, vegetables, and side dishes.', NULL, NULL),
('ITEM0000497', 'TRIP0000007', 'Day 2', 'Discover traditional Penang pastries and pick up local souvenirs', NULL, '15:00', 'Him Heang and Steward Lane', 'Learn about the traditional methods of making famous Penang biscuits like Tambun Piah or Beh Teh Sor. Then, explore nearby shops for local crafts and unique souvenirs.', NULL, NULL),
('ITEM0000498', 'TRIP0000007', 'Day 2', 'Transfer to Penang International Airport (PEN) or your onward destination', NULL, '16:30', 'George Town to Penang International Airport (PEN)', 'Conclude your heritage and art immersion tour of George Town, carrying unforgettable memories and flavors of Penang.', NULL, NULL),
('ITEM0000499', 'TRIP0000008', 'Day 1', 'Arrival & Hotel Check-in', NULL, '09:00', 'The Edison George Town or Hotel Penaga', 'Arrive in Penang. Transfer to your George Town hotel.', NULL, NULL),
('ITEM0000500', 'TRIP0000008', 'Day 1', 'Indulge in an iconic Penang breakfast', NULL, '10:00', 'Cecil Street Market', 'Experience the energetic atmosphere of a popular hawker center and try a classic Penang breakfast dish.', NULL, NULL),
('ITEM0000501', 'TRIP0000008', 'Day 1', 'Take the funicular up Penang Hill and enjoy nature.', NULL, '11:30', 'Penang Hill Funicular Station, Air Itam', 'Ride the historic funicular railway to the summit of Penang Hill. Explore The Habitat, a rainforest discovery centre with a stunning canopy walk and treetop walk offering breathtaking views.', NULL, NULL),
('ITEM0000502', 'TRIP0000008', 'Day 1', 'Enjoy local lunch', NULL, '14:00', 'Air Itam Laksa', 'Taste local favorites in the Air Itam area, known for its hawker food.', NULL, NULL),
('ITEM0000503', 'TRIP0000008', 'Day 1', 'Visit Southeast Asia\\\\\\\\\\\\\\\'s largest Buddhist temple', NULL, '16:00', 'Kek Lok Si Temple, Air Itam', 'Explore the impressive Kek Lok Si Temple complex, with its pagoda, numerous statues, and beautiful prayer halls.', NULL, NULL),
('ITEM0000504', 'TRIP0000008', 'Day 1', 'Enjoy a sophisticated dinner with panoramic city or sea views', NULL, '19:30', 'Three Sixty Revolving Restaurant and Rooftop Bar', 'Indulge in a memorable dining experience, perfect for winding down after a day of exploration.', NULL, NULL),
('ITEM0000505', 'TRIP0000008', 'Day 2', 'Enjoy breakfast in a beautifully restored heritage building', NULL, '09:00', 'Wheeler\\\\\\\\\\\\\\\'s Coffee', 'Have a relaxed breakfast in a cafe that blends modern comfort with old-world charm.', NULL, NULL),
('ITEM0000506', 'TRIP0000008', 'Day 2', 'Explore an architectural masterpiece', NULL, '10:30', 'Khoo Kongsi, Cannon Square', 'Visit the magnificent Khoo Kongsi, one of the most elaborate clan temples in Malaysia, showcasing intricate craftsmanship and rich history.', NULL, NULL),
('ITEM0000507', 'TRIP0000008', 'Day 2', 'Dive into the vibrant tastes of Indian cuisine', NULL, '12:00', 'Restoran Tajuddin Hussain ', 'Experience the bustling atmosphere and aromatic spices of Little India.', NULL, NULL),
('ITEM0000508', 'TRIP0000008', 'Day 2', 'Take a guided tour of an iconic indigo-blue mansion', NULL, '14:30', 'Cheong Fatt Tze Mansion, Lebuh Leith', 'Discover the fascinating history and architectural beauty of the Cheong Fatt Tze Mansion, a UNESCO heritage building that tells tales of Penang\\\\\\\\\\\\\\\'s past.', NULL, NULL),
('ITEM0000509', 'TRIP0000008', 'Day 2', 'Explore hidden alleys, street art, and traditional trades', NULL, '16:00', 'Lorong Lumut, Nagore Square', 'Walk through lesser-known lanes like Lorong Lumut or explore areas around Beach Street, discovering unique street art, traditional shophouses, and local businesses.', NULL, NULL),
('ITEM0000510', 'TRIP0000008', 'Day 2', 'Dinner - A Fusion of Flavors', NULL, '19:30', 'Kebaya Dining Room', 'Enjoy a dinner combining traditional tastes with modern culinary approaches.', NULL, NULL),
('ITEM0000511', 'TRIP0000008', 'Day 3', 'Breakfast - Local Market Immersion', NULL, '09:00', 'Chowrasta Market', 'Dive into a local wet market and food court for a truly authentic breakfast experience.', NULL, NULL),
('ITEM0000512', 'TRIP0000008', 'Day 3', 'Relax and explore the lush botanical gardens.', NULL, '10:30', 'Penang Botanic Gardens, Jalan Air Terjun', 'Enjoy a leisurely walk through the \\\\\\\\\\\\\\\"Waterfall Gardens,\\\\\\\\\\\\\\\" admire the diverse plant collections, and perhaps spot some wild monkeys (be cautious!).', NULL, NULL),
('ITEM0000513', 'TRIP0000008', 'Day 3', 'Lunch - Gurney Drive Hawker Centre', NULL, '13:00', 'Gurney Drive Hawker Centre', 'Relish a final taste of Penang\\\\\\\\\\\\\\\'s famous hawker food, enjoying the sea breeze.', NULL, NULL),
('ITEM0000514', 'TRIP0000008', 'Day 3', 'Souvenir Shopping at Local Craft Stores', NULL, '14:30', 'George Town Heritage Gallery', 'Browse through local craft shops for unique keepsakes, traditional handicrafts, or local delicacies.', NULL, NULL),
('ITEM0000515', 'TRIP0000008', 'Day 3', 'Departure', NULL, '16:30', 'George Town to Penang International Airport (PEN)', 'Depart from Penang, carrying fond memories of its diverse attractions and delicious food.', NULL, NULL),
('ITEM0000516', 'TRIP0000009', 'Day 1', 'Arrival & Hotel Check-in', NULL, '09:00', 'Shangri-La Rasa Sayang, Penang', 'Settle into your comfortable beachside accommodation, ready to embrace the coastal vibes.', NULL, NULL),
('ITEM0000517', 'TRIP0000009', 'Day 1', 'Breakfast with a Sea View', NULL, '10:00', 'Spice Market Cafe at Shangri-La Rasa Sayang', 'Start your day with a delicious meal in a relaxed setting, soaking in the morning sea breeze.', NULL, NULL),
('ITEM0000518', 'TRIP0000009', 'Day 1', 'Discover a fragrant world of herbs and spices', NULL, '11:30', 'Tropical Spice Garden, Teluk Bahang', 'Wander through this award-winning garden, learning about various spices, herbs, and tropical plants through self-guided audio tours or guided walks. It\\\\\\\'s a sensory delight.', NULL, NULL),
('ITEM0000519', 'TRIP0000009', 'Day 1', 'Savor the freshest catch of the day', NULL, '13:30', 'End of the World Seafood, Teluk Bahang', 'Indulge in a delicious seafood meal, prepared in local styles, enjoying the proximity to the fishing village.', NULL, NULL),
('ITEM0000520', 'TRIP0000009', 'Day 1', 'Enjoy exhilarating outdoor activities and water slides', NULL, '15:00', 'Spend the afternoon at ESCAPE, an eco-friendly adventure park designed for all ages, featuring thrilling zip lines, obstacle courses, and the world\\\\\\\'s longest tube water slide', 'Spend the afternoon at ESCAPE, an eco-friendly adventure park designed for all ages, featuring thrilling zip lines, obstacle courses, and the world\\\\\\\'s longest tube water slide.', NULL, NULL),
('ITEM0000521', 'TRIP0000009', 'Day 1', 'Dinner & Batu Ferringhi Night Market Stroll', NULL, '19:30', 'Batu Ferringhi Night Market', 'Browse for souvenirs, local crafts, and street fashion at the lively night market. Afterward, choose from a variety of dining options along the main strip.', NULL, NULL),
('ITEM0000522', 'TRIP0000009', 'Day 2', 'Breakfast at a Local Favorite', NULL, '08:00', 'Long Beach Cafe', 'Start your second day with a taste of local breakfast specialties in a more casual, authentic setting.', NULL, NULL),
('ITEM0000523', 'TRIP0000009', 'Day 2', 'Hike through lush rainforest to a secluded beach', NULL, '10:00', 'Penang National Park Entrance, Teluk Bahang', 'Explore Malaysia\\\\\\\'s smallest national park. You can choose to hike to Monkey Beach or Pantai Kerachut . You can opt for a boat ride back from either beach.', NULL, NULL),
('ITEM0000524', 'TRIP0000009', 'Day 2', 'Lunch - Post-Hike Refuel', NULL, '13:00', 'Restoran Sungai Pinang', 'Replenish your energy with local Malaysian dishes.', NULL, NULL),
('ITEM0000525', 'TRIP0000009', 'Day 2', 'Immerse yourself in a world of butterflies and invertebrates', NULL, '14:30', 'Entopia by Penang Butterfly Farm, Teluk Bahang', 'Visit this award-winning, state-of-the-art natureland, home to thousands of free-flying butterflies, diverse insects, and reptiles within beautifully designed indoor and outdoor exhibits. It\\\\\\\'s both educational and visually stunning.', NULL, NULL),
('ITEM0000526', 'TRIP0000009', 'Day 2', 'Departure Prep', NULL, '16:30', 'Transfer from Teluk Bahang/Batu Ferringhi to Penang International Airport (PEN) or your next destination', 'Take your final moments to reflect on the natural beauty and adventure experienced in Penang\\\\\\\'s coastal region before heading to your departure point.', NULL, NULL),
('ITEM0000527', 'TRIP0000040', 'Day 1', 'Breakfast at Sai Kee Kopi 434', 1, '09:00', '121, Jalan Maharani, 84000 Muar, Johor', 'Famous for its Elephant brand coffee; try the local kopi-o and roti bakar.', NULL, NULL),
('ITEM0000528', 'TRIP0000040', 'Day 1', 'Visit Muar Clock Tower & Town Walk', 2, '10:30', 'Jalan Othman, Bandar Maharani', 'A symbol of Muar, near Sultan Ibrahim Jamek Mosque; explore murals around the town.', NULL, NULL),
('ITEM0000529', 'TRIP0000040', 'Day 1', 'Lunch at Chung Hwa Restaurant', 3, '12:00', '41, Jalan Ali, 84000 Muar', 'ocal restaurant well-known for authentic Johorean dishes(otak-otak & mee bandung).', NULL, NULL),
('ITEM0000530', 'TRIP0000040', 'Day 1', 'Check-in + Rest', 4, '13:30', 'Muo Boutique Hotel or Classic Hotel', 'Relax & freshen up', NULL, NULL),
('ITEM0000531', 'TRIP0000040', 'Day 1', 'Tanjung Emas Park', 5, '15:00', 'Tanjung Emas, 84000 Muar', 'Scenic park along the Muar River with ferry rides and a view of mangroves.', NULL, NULL),
('ITEM0000532', 'TRIP0000040', 'Day 1', 'Street Art Hunt & Kuih Shopping', 6, '16:30', 'Jalan Yahya & nearby', 'Explore Jalan Yahya mural street and grab local kuih from “Kedai Kek Hock Kee”', NULL, NULL),
('ITEM0000533', 'TRIP0000040', 'Day 1', 'Dinner at Glutton Street (Jalan Haji Abu)', 7, '18:00', 'Jalan Haji Abu', 'Try satay, wantan mee, fried oyster, carrot cake, and more at this vibrant street.', NULL, NULL),
('ITEM0000534', 'TRIP0000040', 'Day 1', 'Muar River Cruise', 8, '20:00', 'Tanjung Emas Jetty', 'Enjoy sunset views and riverside lights (available on weekends/holidays).', NULL, NULL),
('ITEM0000535', 'TRIP0000040', 'Day 2', 'Breakfast at Ah Niu Handmade Pau', 9, '08:30', 'Jalan Bentayan, 84000 Muar', 'Try local steamed buns and dim sum.', NULL, NULL),
('ITEM0000536', 'TRIP0000040', 'Day 2', 'Sultan Ibrahim Jamek Mosque Visit', 10, '09:30', 'Jalan Petri, 84000 Muar', 'Iconic colonial-era mosque beside the river with Moorish and Western architecture.', NULL, NULL),
('ITEM0000537', 'TRIP0000040', 'Day 2', 'Visit Don Hu Jurassic Garden', 11, '10:15', 'Jalan Pintasan Muar, Parit Jawa', 'Family-friendly dinosaur-themed park', NULL, NULL),
('ITEM0000538', 'TRIP0000040', 'Day 2', 'Lunch at Asam Pedas Parit Jawa', 12, '13:30', 'Parit Jawa, Muar', 'Try the famous spicy & sour asam pedas with stingray or ikan pari.', NULL, NULL),
('ITEM0000539', 'TRIP0000040', 'Day 2', 'Buy Local Products at Muar Yuen Fatt Biscuit Shop', 13, '15:00', '147, Jalan Maharani, Muar', 'Get famous Xiang Bing (fragrant biscuits) and other local snacks.', NULL, NULL),
('ITEM0000540', 'TRIP0000041', 'Day 1', 'Breakfast at Restoran Hua Mui (Since 1946)', 1, '09:00', '131, Jalan Trus, Bandar Johor Bahru', 'Classic Hainanese toast, coffee, and chicken chop.', NULL, NULL),
('ITEM0000541', 'TRIP0000041', 'Day 1', 'Visit Johor Bahru Chinese Heritage Museum', 2, '10:30', '42, Jalan Ibrahim, Bandar JB', 'Learn JB’s Chinese settlement history through photos and artifacts.', NULL, NULL),
('ITEM0000542', 'TRIP0000041', 'Day 1', 'Lunch at IT Roo Café', 3, '12:00', 'Jalan Dhoby', 'Award-winning chicken chop, local Western-Malay fusion.', NULL, NULL),
('ITEM0000543', 'TRIP0000041', 'Day 1', 'Explore JB Old Town & Jalan Dhoby', 4, '13:30', 'Chaiwalla Container Café, Roost Repurposed, Shakespeare Milkshakes', 'Murals, vintage shops, souvenir stores, and local desserts.', NULL, NULL),
('ITEM0000544', 'TRIP0000041', 'Day 1', 'Check-in + Rest', 5, '15:30', 'Amari JB / Holiday Villa / Suasana Suites', 'Rest for 2 hours.', NULL, NULL),
('ITEM0000545', 'TRIP0000041', 'Day 1', 'Dinner at Medan Selera Meldrum Walk', 6, '18:00', 'Jalan Wong Ah Fook', 'Hidden food street behind Jalan Wong Ah Fook – satay, grilled fish, nasi lemak.', NULL, NULL),
('ITEM0000546', 'TRIP0000041', 'Day 1', 'Stroll at JB Waterfront or R&F Marina', 7, '20:00', 'JB Waterfront', 'Chill walk with sunset views, cafés, bars, and nightlife', NULL, NULL),
('ITEM0000547', 'TRIP0000041', 'Day 2', 'Breakfast at Hotel / Kin Wah Coffee Shop', 8, '08:30', 'Jalan Tan Hiok Nee', 'Nasi lemak, half-boiled eggs, kopi.', NULL, NULL),
('ITEM0000548', 'TRIP0000041', 'Day 2', 'LEGOLAND Malaysia', 9, '09:30', 'Nusajaya, Iskandar Puteri', 'Theme park with rides, water park, and SEA LIFE aquarium.', NULL, NULL),
('ITEM0000549', 'TRIP0000041', 'Day 2', 'Late Lunch / Snack at The Mall, Mid Valley Southkey', 10, '15:30', 'Mid Valley Southkey', 'Modern shopping mall with cafes, restaurants, and stores.', NULL, NULL),
('ITEM0000550', 'TRIP0000041', 'Day 2', 'Dinner at Warung Saga', 11, '18:00', 'Jalan Mahmoodiah', 'Malay-style kampung dishes in a vintage political-themed eatery.', NULL, NULL),
('ITEM0000551', 'TRIP0000041', 'Day 2', 'Toppen Shopping Centre Rooftop (The Topp)', 12, '20:00', 'The Topp', 'Open-air rooftop park, lights, skate park, and family zones.', NULL, NULL),
('ITEM0000552', 'TRIP0000041', 'Day 3', 'Breakfast at Bukit Chagar Hawker Centre', 13, '08:30', 'Bukit Chagar Hawker Centre', 'Roti canai, lontong kering, Johor laksa, and kopi.', NULL, NULL),
('ITEM0000553', 'TRIP0000041', 'Day 3', 'Sultan Abu Bakar State Mosque Visit', 14, '10:00', 'Jalan Gertak Merah', 'Stunning Victorian-Moorish mosque on a hilltop with sea view.', NULL, NULL),
('ITEM0000554', 'TRIP0000041', 'Day 3', 'Visit to Kilang Bateri (Local Creative Hub)', 15, '11:00', 'Jalan Tampoi', 'Artisanal market with local clothing, coffee, snaks, and indie goods...', NULL, NULL),
('ITEM0000555', 'TRIP0000041', 'Day 3', 'Lunch at Banana Leaf Restaurant (Sri Alam / Sri Tebrau)', 16, '13:00', 'Sri Alam / Sri Tebrau', 'Authentic Indian cuisine on banana leaves.', NULL, NULL);
INSERT INTO `itineraryitems` (`itemID`, `tripID`, `dayLabel`, `activityText`, `position`, `time`, `location`, `description`, `latitude`, `longitude`) VALUES
('ITEM0000556', 'TRIP0000041', 'Day 3', 'Last-Minute Shopping at Johor Premium Outlets', 17, '14:30', 'Kulai (30-min drive)', 'Branded goods at factory prices (Coach, Nike, Levi’s, etc.).', NULL, NULL),
('ITEM0000557', 'TRIP0000042', 'Day 1', 'Breakfast at Restoran Selera Rasa Segar', 1, '09:00', 'Jalan Niaga Utama, Kota Tinggi', 'Local nasi lemak, mee rebus, and hot kopi kampung.', NULL, NULL),
('ITEM0000558', 'TRIP0000042', 'Day 1', 'Kota Tinggi Waterfalls', 2, '10:00', 'Jalan Tepi Sungai, Kampung Johor Lama', 'Floating riverside restaurant offering fresh seafood and Malay dishes.', NULL, NULL),
('ITEM0000559', 'TRIP0000042', 'Day 1', 'Visit Kota Tinggi Museum', 3, '14:00', 'Kota Tinggi Town', 'Small but rich museum showcasing Johor Sultanate history and local heritage.', NULL, NULL),
('ITEM0000560', 'TRIP0000042', 'Day 1', 'Check-in + Rest', 4, '15:00', 'Mayres Hotel Kota Tinggi or Kota Rainforest Resort', 'Rest for 2 hours.', NULL, NULL),
('ITEM0000561', 'TRIP0000042', 'Day 1', 'Kota Tinggi Firefly River Cruise', 5, '17:00', 'Kampung Rengit, Kota Tinggi Firefly Park', 'Magical evening boat ride to witness glowing fireflies in mangrove surroundings.', NULL, NULL),
('ITEM0000562', 'TRIP0000042', 'Day 1', 'Dinner at D’Terapung BBQ & Steamboat', 6, '18:00', 'Near Firefly Park', 'Open-air BBQ dinner by the water; seafood, grilled chicken, and more.', NULL, NULL),
('ITEM0000563', 'TRIP0000042', 'Day 2', 'Breakfast at local warung ', 7, '08:00', 'Any warung', 'Enjoy traditional kampung-style breakfast like roti canai, lontong, and teh tarik.', NULL, NULL),
('ITEM0000564', 'TRIP0000042', 'Day 2', 'Tanjung Balau Fishermen Museum', 8, '09:30', '40 mins from Kota Tinggi, toward Desaru', 'Learn about Johor\\\'s fishing culture, boat models, and folklore.', NULL, NULL),
('ITEM0000565', 'TRIP0000042', 'Day 2', 'Short visit to Desaru Beach', 9, '11:00', 'Desaru Beach', 'Relax or walk along the beach; optional ATV or horse rides.', NULL, NULL),
('ITEM0000566', 'TRIP0000042', 'Day 2', 'Lunch at Nelayan Seafood by the Coast', 10, '12:30', 'Nelayan Seafood', 'Fresh seafood with beachside view near Desaru or Sedili.', NULL, NULL),
('ITEM0000567', 'TRIP0000043', 'Day 1', 'Explore the historical ruins of A Famosa.', 1, '09:00', 'A Famosa Fort (Porta de Santiago)', 'Begin your Malacca adventure at A Famosa, a Portuguese fortress. Focus on the Porta de Santiago, the only remaining gate. Allow the children to explore the area while you learn about its history. Take memorable photos.', 2.1923, 102.2496),
('ITEM0000568', 'TRIP0000043', 'Day 1', 'Visit St. Paul\'s Church for historical insights.', 2, '10:00', 'St. Paul\'s Church', 'Walk up the hill to St. Paul\'s Church, offering scenic views and a glimpse into Malacca\'s colonial past.  Be mindful of the steps, especially for the children. Explore the ruins and the surrounding cemetery. ', 2.192, 102.249),
('ITEM0000569', 'TRIP0000043', 'Day 1', 'Visit the Stadthuys, a Dutch colonial building.', 3, '11:00', 'The Stadthuys', 'Explore the Stadthuys, a prominent Dutch building now housing museums. The red building is a signature landmark. Consider visiting the History and Ethnography Museum inside.', 2.1952, 102.2488),
('ITEM0000570', 'TRIP0000043', 'Day 1', 'Wander through Jonker Street\'s shops and cultural attractions.', 4, '12:00', 'Jonker Street (Intersection of Jalan Hang Jebat and Jalan Tun Tan Cheng Lock)', 'Immerse yourselves in the vibrant atmosphere of Jonker Street, known for its antique shops, craft stores, and street food. Encourage the children to try local snacks. Purchase souvenirs for the entire group.', 2.1959, 102.2473),
('ITEM0000571', 'TRIP0000043', 'Day 1', 'Lunch at Jonker 88 for local specialties.', 5, '13:00', 'Jonker 88', 'Enjoy lunch at Jonker 88, famous for its Baba Laksa and Cendol. This place is family-friendly and offers a wide variety of local dishes. Be prepared for queues during peak hours.', 2.1962, 102.2467),
('ITEM0000572', 'TRIP0000043', 'Day 1', 'Take a Malacca River Cruise.', 6, '14:30', 'Malacca River Cruise Jetty (Near Quayside Hotel)', 'Relax and enjoy a scenic Malacca River Cruise, offering unique views of the city\'s historical buildings and bridges. This is a great way to see the city from a different perspective. Children will enjoy the boat ride.', 2.1992, 102.2483),
('ITEM0000573', 'TRIP0000043', 'Day 1', 'Visit Christ Church.', 7, '15:30', 'Christ Church Malacca', 'Observe Christ Church, a historic church of Dutch architecture. Take photos and learn about its significance. It\'s a brief but culturally enriching stop.', 2.1954, 102.2483),
('ITEM0000574', 'TRIP0000043', 'Day 1', 'Experience the Baba & Nyonya Heritage Museum.', 8, '16:30', 'Baba & Nyonya Heritage Museum', 'Gain insights into the unique Baba & Nyonya culture by visiting the Baba & Nyonya Heritage Museum (book in advance). The exhibits offer a look into the lifestyle and traditions of Peranakan families.  Consider a guided tour. (Consider skipping if children are not interested in museums and time is tight.)', 2.1985, 102.2469),
('ITEM0000575', 'TRIP0000043', 'Day 1', 'Admire the Kampung Kling Mosque\'s architecture.', 9, '18:00', 'Kampung Kling Mosque', 'Take a look at Kampung Kling Mosque showcasing the harmonious blending of different cultural influences in Malacca. Appreciate the unique architectural elements. (Note: Dress modestly if planning to enter.)', 2.1973, 102.2457),
('ITEM0000576', 'TRIP0000043', 'Day 1', 'Enjoy a Klebang Original Coconut Shake.', 10, '19:00', 'Klebang Original Coconut Shake', 'Head to Klebang Original Coconut Shake for a refreshing coconut shake before dinner. This is a local favorite. It\'s a good stop for a sweet treat on the way to dinner. It is located a bit outside the city center but it is worth the short drive.', 2.2269, 102.2151),
('ITEM0000577', 'TRIP0000043', 'Day 1', 'Dinner at Restoran Pak Putra Tandoori & Naan.', 11, '20:00', 'Restoran Pak Putra Tandoori & Naan', 'Enjoy dinner at Restoran Pak Putra Tandoori & Naan, a popular spot serving delicious Tandoori and Naan bread. This restaurant offers a variety of options suitable for both adults and children.', 2.1931, 102.2447),
('ITEM0000578', 'TRIP0000043', 'Day 1', 'Explore Jonker Street Night Market (if applicable).', 12, '21:30', 'Jonker Street Night Market (If Friday/Saturday/Sunday only)', 'If your visit falls on a Friday, Saturday, or Sunday, experience the bustling Jonker Street Night Market. Enjoy the vibrant atmosphere, street performances, and a variety of street food. This is a great way to end the day.', 2.1959, 102.2473),
('ITEM0000579', 'TRIP0000044', 'Day 1', 'Visit the iconic Crystal Mosque', 1, '09:00', 'Crystal Mosque (Masjid Kristal)', 'Start your day by marveling at the architectural masterpiece of the Crystal Mosque. Explore its intricate design and serene surroundings. Consider a guided tour to learn about its history and significance. The mosque is located on Wan Man Island.', 5.3287, 103.1339),
('ITEM0000580', 'TRIP0000044', 'Day 1', 'Explore the Islamic Civilisation Park', 2, '10:30', 'Islamic Civilisation Park (Taman Tamadun Islam)', 'Adjacent to the Crystal Mosque, this park features replicas of significant Islamic monuments worldwide. This is a great opportunity for leisurely walking and appreciating global Islamic heritage. Consider using a buggy service if available due to the elderly members in the group.', 5.3271, 103.1372),
('ITEM0000581', 'TRIP0000044', 'Day 1', 'Lunch at a local restaurant serving Terengganu specialties', 3, '12:30', 'Restoran Selera Pantai Timur (Near Batu Burok Beach)', 'Enjoy a delightful lunch at Restoran Selera Pantai Timur, known for its authentic Terengganu cuisine. Try \'Nasi Dagang\', \'Keropok Lekor\', and \'Ikan Celup Tepung\'. There are several restaurants in this general area. Confirm one with ample seating for a group.', 5.3217, 103.1451),
('ITEM0000582', 'TRIP0000044', 'Day 1', 'Relax and enjoy the beach', 4, '14:00', 'Batu Burok Beach', 'Take a leisurely stroll along Batu Burok Beach. Enjoy the sea breeze and the views. Consider renting chairs and umbrellas for the elderly members to relax comfortably. Avoid swimming as the currents can be strong. It\'s a great place to observe local kite flying.', 5.32, 103.1455),
('ITEM0000583', 'TRIP0000044', 'Day 1', 'Visit the Central Market for local products', 5, '15:30', 'Central Market (Pasar Payang)', 'Experience the vibrant atmosphere of Pasar Payang, the central market. Shop for local handicrafts, textiles (Batik), snacks, and souvenirs. Be prepared for crowds and negotiate prices. It\'s a good place to buy Keropok Lekor to bring back home.', 5.3304, 103.14),
('ITEM0000584', 'TRIP0000044', 'Day 1', 'Explore the Terengganu State Museum', 6, '17:00', 'Terengganu State Museum', 'Discover the rich history and culture of Terengganu at the State Museum. It is one of the largest museums in Southeast Asia. The museum provides insights into the state\'s royal history, maritime heritage, and traditional arts. It provides a good overview for visitors. Wheelchair access available in some parts of the museum.', 5.3497, 103.1446),
('ITEM0000585', 'TRIP0000044', 'Day 1', 'Dinner at a restaurant with a view', 7, '19:00', 'Restoran Mak Nah (Near the Waterfront)', 'Enjoy dinner at a restaurant near the waterfront. Restoran Mak Nah is an option and offers a variety of local dishes and seafood. Alternatively, explore other restaurants along the waterfront. The evening breeze and lights add to the ambiance.', 5.3311, 103.1412),
('ITEM0000586', 'TRIP0000045', 'Day 1', 'Take the funicular train and enjoy the panoramic view', 1, '09:00', 'Penang Hill Funicular Station (Lower Station)', 'Start the day with a trip up Penang Hill for a bird’s eye view of George Town. The funicular is the primary way up. Consider pre-booking tickets to avoid long queues, especially with a large group.', 5.4093, 100.2796),
('ITEM0000587', 'TRIP0000045', 'Day 1', 'Explore the nature trails and treetop walk at The Habitat.', 2, '11:00', 'The Habitat Penang Hill', 'A great place to enjoy nature and panoramic views after the funicular ride. It is especially suited for all age groups due to well-maintained paths and less strenuous options.', 5.4127, 100.2737),
('ITEM0000588', 'TRIP0000045', 'Day 1', 'Lunch at a famous hawker centre', 3, '13:00', 'Gurney Drive Hawker Centre', 'Indulge in authentic Penang hawker food like Char Kway Teow, Assam Laksa, and Hokkien Mee. A wide variety of choices to suit everyone\'s taste. Take turns ordering to minimize waiting time.', 5.4385, 100.3094),
('ITEM0000589', 'TRIP0000045', 'Day 1', 'Visit the magnificent Khoo Kongsi clan house.', 4, '15:00', 'Khoo Kongsi', 'Explore the intricate architecture and learn about the history of the Khoo clan. The open courtyard provides space for children to move around.', 5.4175, 100.3354),
('ITEM0000590', 'TRIP0000045', 'Day 1', 'Wander through Armenian Street, famous for its street art.', 5, '17:00', 'Armenian Street (Lebuh Armenian)', 'Take photos with the famous murals and enjoy the vibrant atmosphere. Be aware of traffic and keep the group together.', 5.4179, 100.3381),
('ITEM0000591', 'TRIP0000045', 'Day 1', 'Dinner at Red Garden Food Paradise', 6, '19:00', 'Red Garden Food Paradise', 'Another excellent hawker centre option offering a wide range of food stalls and entertainment. Has ample seating to accommodate a large group.', 5.4187, 100.3323),
('ITEM0000592', 'TRIP0000045', 'Day 2', 'Explore the historical overwater villages', 1, '10:00', 'Chew Jetty (Clan Jetties)', 'Walk along the wooden walkways and observe the unique overwater homes. Chew Jetty is one of the most famous. Be mindful of the elderly and children near the water.', 5.4137, 100.3392),
('ITEM0000593', 'TRIP0000045', 'Day 2', 'Visit Fort Cornwallis', 2, '11:30', 'Fort Cornwallis', 'Explore the historical fort and learn about its significance in Penang\'s history. It\'s mostly open-air, so consider the weather.', 5.4203, 100.3424),
('ITEM0000594', 'TRIP0000045', 'Day 2', 'Lunch near Kapitan Keling Mosque.', 3, '13:00', 'Kapitan Keling Mosque', 'Numerous restaurants nearby offering a variety of cuisines. Ensure halal options are available if needed. Check out \'Hameediyah Restaurant\' (5.4173, 100.3365) for excellent Nasi Kandar.', 5.4182, 100.3368),
('ITEM0000595', 'TRIP0000045', 'Day 2', 'Visit Entopia Butterfly Farm', 4, '15:00', 'Entopia by Penang Butterfly Farm', 'A beautiful indoor butterfly farm and nature park. It\'s an engaging and educational experience for both adults and children. Arrange transportation in advance as it\'s further from George Town.', 5.4567, 100.2236),
('ITEM0000596', 'TRIP0000045', 'Day 2', 'Explore the Batu Ferringhi Night Market', 5, '18:00', 'Batu Ferringhi Night Market', 'Browse the stalls selling souvenirs, clothing, and local crafts. Negotiate prices and enjoy the lively atmosphere. Be mindful of pickpockets and keep valuables secure.', 5.4781, 100.2534),
('ITEM0000597', 'TRIP0000045', 'Day 2', 'Dinner at a seafood restaurant in Batu Ferringhi.', 6, '19:30', 'Golden Thai Seafood Village (Batu Ferringhi)', 'Enjoy fresh seafood with a beautiful ocean view. Several restaurants offer group menus. Make reservations in advance, especially during peak season.', 5.4791, 100.2521),
('ITEM0000598', 'TRIP0000045', 'Day 3', 'Visit Kek Lok Si Temple', 1, '09:00', 'Kek Lok Si Temple', 'Explore the largest Buddhist temple in Malaysia. Admire the intricate architecture and peaceful atmosphere. Be respectful of the religious site and dress modestly.', 5.4, 100.2822),
('ITEM0000599', 'TRIP0000045', 'Day 3', 'Visit Air Itam Dam and surrounding Park.', 2, '11:00', 'Air Itam Dam', 'A tranquil spot to enjoy the scenery after visiting Kek Lok Si Temple. It can be a calming transition to the next activity.', 5.3938, 100.2725),
('ITEM0000600', 'TRIP0000045', 'Day 3', 'Lunch at New Lane Hawker Centre', 3, '13:00', 'New Lane Hawker Centre', 'Another popular hawker centre offering a wide variety of Penang delicacies. A good alternative to Gurney Drive if you\'re already in George Town.', 5.4175, 100.3307),
('ITEM0000601', 'TRIP0000045', 'Day 3', 'Visit Penang State Museum', 4, '15:00', 'Penang State Museum', 'Learn about the history and culture of Penang through exhibits and artifacts. A good option for an indoor activity in case of rain. Might not appeal to all children, plan accordingly.', 5.4175, 100.3308),
('ITEM0000602', 'TRIP0000045', 'Day 3', 'Shop for souvenirs and local products at Chowrasta Market', 5, '17:00', 'Chowrasta Market', 'Browse the stalls selling everything from spices to local snacks. A good place to pick up last-minute souvenirs. It can get crowded, so be mindful of your belongings.', 5.4169, 100.3333),
('ITEM0000603', 'TRIP0000045', 'Day 3', 'Final Dinner in Penang', 6, '19:00', 'Restaurant Deens Maju (Nasi Kandar)', 'Famous Nasi Kandar restaurant. A great way to end the trip by enjoying a very local meal. Might need to queue depending on the time and day.', 5.4181, 100.3362);

--
-- Triggers `itineraryitems`
--
DELIMITER $$
CREATE TRIGGER `before_insert_itineraryitems` BEFORE INSERT ON `itineraryitems` FOR EACH ROW BEGIN
  DECLARE next_id INT;
  SET next_id = 1;

  SELECT IFNULL(MAX(CAST(SUBSTRING(itemID, 5) AS UNSIGNED)), 0) + 1 INTO next_id 
  FROM itineraryitems;

  SET NEW.itemID = CONCAT('ITEM', LPAD(next_id, 7, '0'));
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `itineraryrequests`
--

CREATE TABLE `itineraryrequests` (
  `tripID` varchar(11) NOT NULL,
  `userID` varchar(11) DEFAULT NULL,
  `startDate` date DEFAULT NULL,
  `endDate` date DEFAULT NULL,
  `duration` int(11) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `pax` int(11) DEFAULT NULL,
  `picture` longtext DEFAULT NULL,
  `adultNum` int(11) DEFAULT NULL,
  `elderlyNum` int(11) DEFAULT NULL,
  `childNum` int(11) DEFAULT NULL,
  `requestTime` datetime DEFAULT current_timestamp(),
  `title` varchar(100) DEFAULT NULL,
  `pricePerPax` decimal(10,2) DEFAULT NULL,
  `approvalStatus` enum('Pending','Approved','Denied') NOT NULL DEFAULT 'Pending',
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `itineraryrequests`
--

INSERT INTO `itineraryrequests` (`tripID`, `userID`, `startDate`, `endDate`, `duration`, `city`, `pax`, `picture`, `adultNum`, `elderlyNum`, `childNum`, `requestTime`, `title`, `pricePerPax`, `approvalStatus`, `description`) VALUES
('TRIP0000001', 'U000000003', NULL, NULL, 2, 'Johor', 6, '[\"\\/Capstone\\/uploads\\/trip_images\\/trip_68627ad346918.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_68627ad346e67.jpeg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_68627ad3471cb.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_68627ad34763c.jpg\"]', NULL, NULL, NULL, '2025-06-30 19:53:55', '2 Days 1 Night Muar Getaway – Culture, Food & Riverside Charm', 55.00, 'Approved', 'Step into the charming riverside town of Muar, Johor for a delightful 2D1N escape filled with heritage, culinary gems, and scenic strolls.'),
('TRIP0000002', 'U000000003', NULL, NULL, 3, 'Johor', 6, '[\"\\/Capstone\\/uploads\\/trip_images\\/trip_68627d11d3ddf.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_68627d11d4221.jpeg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_68627d11d464b.jpeg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_68627d11d49fe.jpg\"]', NULL, NULL, NULL, '2025-06-30 20:03:29', '3 Days 2 Nights Johor Bahru – Culture, Food, Theme Parks & Shopping', 100.00, 'Approved', 'A short getaway to Johor Bahru offers a vibrant mix of shopping, local food, cultural landmarks, and theme park fun.'),
('TRIP0000003', 'U000000003', NULL, NULL, 2, 'Johor', 6, '[\"\\/Capstone\\/uploads\\/trip_images\\/trip_68627e6ecb27a.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_68627e6ecb6c8.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_68627e6ecba54.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_68627e6ecbd7b.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_68627e6ecc132.jpg\"]', NULL, NULL, NULL, '2025-06-30 20:09:18', '2D1N Kota Tinggi – Nature, Waterfalls & Kampung Vibes', 50.00, 'Approved', 'A short trip to Kota Tinggi promises refreshing waterfalls, scenic nature parks, and peaceful kampung vibes.'),
('TRIP0000004', 'U000000004', NULL, NULL, 2, 'Perlis', 15, '[\"\\/Capstone\\/uploads\\/trip_images\\/trip_686340656b45c.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_686340656c1ab.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_686340656cde7.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_686340656d7db.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_686340656e375.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_686340656edcc.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_686340656f8b4.jpg\"]', NULL, NULL, NULL, '2025-06-30 20:39:01', 'The \"Northern Serenity\" Perlis Escape: 2 Days 1 Night', 400.00, 'Approved', 'Embark on a refreshing 2-day, 1-night journey to Perlis, Malaysia\'s smallest and most tranquil state. This tour is designed to immerse you in the charming countryside, rich local culture, and unique natural wonders'),
('TRIP0000005', 'U000000004', NULL, NULL, 3, 'Perlis', 15, '[\"\\/Capstone\\/uploads\\/trip_images\\/trip_68634091d414f.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_68634091d49c5.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_68634091d53e6.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_68634091d5d1a.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_68634091d64cc.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_68634091d6c8f.png\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_68634091d74c1.jpeg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_68634091d7c91.png\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_68634091d8448.jpg\"]', NULL, NULL, NULL, '2025-06-30 20:50:18', '\"Perlis Panorama\" Escape: 3 Days 2 Nights', 600.00, 'Approved', 'Immerse yourself in the serene beauty and rich heritage of Perlis with this curated 3-day, 2-night tour. From exploring ancient caves and lush natural parks to discovering royal towns and bustling border markets, this journey promises a unique blend of adventure, cultural immersion, and relaxation.'),
('TRIP0000006', 'U000000004', NULL, NULL, 2, 'Perlis', 10, '[\"\\/Capstone\\/uploads\\/trip_images\\/trip_686340ad9eef9.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_686340ad9f701.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_686340ada002d.jpg\"]', NULL, NULL, NULL, '2025-06-30 21:34:55', 'The \"Hidden Gems & Local Flavors\" Perlis Expedition: 2 Days 1 Night', 380.00, 'Approved', 'Uncover a different side of Perlis with this unique 2-day, 1-night tour, venturing beyond the usual tourist spots. This itinerary focuses on tranquil nature, local agro-tourism, and authentic culinary experiences.'),
('TRIP0000007', 'U000000004', NULL, NULL, 2, 'Penang', 8, '[\"\\/Capstone\\/uploads\\/trip_images\\/trip_686340fba3112.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_686340fba3a7e.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_686340fba44ee.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_686340fba4d27.webp\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_686340fba5556.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_686340fba5da8.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_686340fba660f.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_686340fba6f3b.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_686340fba77a3.jpg\"]', NULL, NULL, NULL, '2025-06-30 21:46:18', 'George Town Heritage & Art Immersion 2 Days 1 Night Escape', 450.00, 'Approved', 'Immerse yourself in the captivating charm of George Town, a UNESCO World Heritage Site. This 2-day, 1-night itinerary is designed to bring you face-to-face with Penang\'s rich history, vibrant street art, and legendary culinary scene. '),
('TRIP0000008', 'U000000004', NULL, NULL, 3, 'Penang', 12, '[\"\\/Capstone\\/uploads\\/trip_images\\/trip_6863412b96144.jpeg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6863412b96aa3.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6863412b97357.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6863412b97e1a.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6863412b988d4.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6863412b991f1.jpeg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6863412b99f0f.jpeg\"]', NULL, NULL, NULL, '2025-06-30 21:58:00', 'Hills, History & Culinary Delights (3 Days 2 Nights)', 700.00, 'Approved', 'This comprehensive 3-day, 2-night itinerary offers a blend of Penang\'s elevated attractions, historical sites, and a deeper dive into its diverse food landscape, including traditional and modern culinary experiences.'),
('TRIP0000009', 'U000000004', NULL, NULL, 2, 'Penang', 10, '[\"\\/Capstone\\/uploads\\/trip_images\\/trip_68634147612cd.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6863414761b81.png\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_686341476245d.jpeg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6863414762f03.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6863414763808.jpg\"]', NULL, NULL, NULL, '2025-06-30 22:05:08', 'The \"Beach Bliss & Nature Escapade\" Penang: 2 Days 1 Night', 500.00, 'Approved', 'Escape the urban bustle and unwind amidst the natural beauty of Penang\'s northern coastline. This refreshed 2-day, 1-night itinerary is crafted for relaxation and connection with nature, featuring serene beaches, fascinating wildlife, and breathtaking natural parks. '),
('TRIP0000010', 'U000000005', NULL, NULL, 2, 'Terengganu', 7, '[\"\\/Capstone\\/uploads\\/trip_images\\/trip_68629c262108a.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_68629c2621cdc.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_68629c2622598.webp\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_68629c2622c8b.jpeg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_68629c26232e8.webp\"]', NULL, NULL, NULL, '2025-06-30 22:16:06', 'Pulau Redang Snorkeling Getaway', 480.00, 'Approved', 'A tropical 2-day island escape to Pulau Redang, featuring crystal-clear waters, white sandy beaches, and unforgettable snorkeling experiences.'),
('TRIP0000011', 'U000000005', NULL, NULL, 1, 'Terengganu', 10, '[\"\\/Capstone\\/uploads\\/trip_images\\/trip_68629dc78f6b4.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_68629dc79024f.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_68629dc790b59.png\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_68629dc7914a7.jpeg\"]', NULL, NULL, NULL, '2025-06-30 22:23:03', 'Chinatown Terengganu Culture Snap Trip', 120.00, 'Approved', 'A short and vibrant heritage tour through Kuala Terengganu’s Chinatown, with colorful umbrella streets, unique tuk-tuk (dukduk) rides, and artistic turtle murals.'),
('TRIP0000012', 'U000000005', NULL, NULL, 1, 'Terengganu', 15, '[\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862a34dd18b4.webp\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862a34dd253b.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862a34dd2cf9.jpg\"]', NULL, NULL, NULL, '2025-06-30 22:46:37', 'Terengganu Iconic Landmarks Day Tour', 70.00, 'Approved', 'Explore Terengganu’s top landmarks from majestic mosques to the futuristic drawbridge, paired with rich culture and river views.'),
('TRIP0000013', 'U000000002', NULL, NULL, 1, 'Sarawak', 8, '[\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862a65bedee5.png\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862a65bee616.webp\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862a65beed41.webp\"]', NULL, NULL, NULL, '2025-06-30 22:59:39', 'Sarawak Wildlife Discovery', 150.00, 'Approved', 'Embark on a jungle adventure to spot Sarawak’s most iconic wildlife in their natural habitats. From gentle orangutans to elusive proboscis monkeys and majestic hornbills, this short day trip offers a deep dive into Borneo\'s thriving rainforest ecosystem – perfect for nature lovers and wildlife photographers.'),
('TRIP0000014', 'U000000002', NULL, NULL, 1, 'Sarawak', 8, '[\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862a721ec6b7.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862a721ece0e.webp\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862a721ed508.png\"]', NULL, NULL, NULL, '2025-06-30 23:02:57', 'Sarawak Heritage & Nature Splash', 180.00, 'Approved', 'Perfect for travelers seeking a balance of culture and nature, this day tour includes an immersive visit to the Sarawak Cultural Village, followed by explorations of mystical caves and a refreshing waterfall. Ideal for curious explorers and photography enthusiasts.'),
('TRIP0000015', 'U000000002', NULL, NULL, 2, 'Sarawak', 6, '[\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862a885ee3a4.webp\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862a885eea97.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862a885ef0fa.jpg\"]', NULL, NULL, NULL, '2025-06-30 23:08:53', 'Into the Wild Borneo: Land & Sea Adventure', 500.00, 'Approved', 'This 2-day immersive eco-adventure blends wildlife safaris, rainforest trekking, and marine exploration. You\'ll encounter endangered Bornean elephants, dive into coral-filled waters, and unwind beneath ancient rainforest canopies. This trip is crafted for adventurous souls who want both land and sea encounters.'),
('TRIP0000016', 'U000000004', NULL, NULL, 2, 'Sabah', 6, '[\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862aba8e844a.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862aba8e8dd8.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862aba8e963c.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862aba8e9f9c.jpeg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862aba8ea719.png\"]', NULL, NULL, NULL, '2025-06-30 23:22:16', 'Spring Garden Retreat', 450.00, 'Approved', 'A relaxing nature retreat surrounded by scenic hills'),
('TRIP0000017', 'U000000004', NULL, NULL, 3, 'Sabah', 8, '[\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862acb5782a9.jpeg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862acb578a9e.jpeg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862acb579147.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862acb579896.webp\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862acb579ef8.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862acb57a4fc.png\"]', NULL, NULL, NULL, '2025-06-30 23:26:45', 'Island Hopping Adventure at Semporna', 1050.00, 'Approved', 'Explore the crystal-clear waters, vibrant coral reefs, and idyllic islands around Semporna over 3 days of adventure and relaxation.'),
('TRIP0000018', 'U000000004', NULL, NULL, 1, 'Sabah', 8, '[\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862adfe77208.png\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862adfe7799f.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862adfe77ffb.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862adfe78620.jpg\"]', NULL, NULL, NULL, '2025-06-30 23:32:14', 'Kinabalu Park Nature Escape', 180.00, 'Approved', 'A refreshing day trip to Malaysia’s first UNESCO World Heritage Site, featuring scenic nature walks, botanical gardens, and majestic views of Mount Kinabalu.'),
('TRIP0000019', 'U000000002', NULL, NULL, 5, 'Kedah', 20, '[\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862b1b39bdbb.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862b1b39c4e4.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862b1b39cb84.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862b1b39d224.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862b1b39d99c.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862b1b39e09d.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862b1b39e773.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862b1b39edfa.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862b1b39f489.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862b1b39fac8.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862b1b3a00c3.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862b1b3a06b7.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862b1b3a0d7b.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862b1b3a13dc.jpg\"]', NULL, NULL, NULL, '2025-06-30 23:48:03', 'Langkawi Island Paradise', 1500.00, 'Approved', 'A comprehensive 5-day escape to Langkawi\'s UNESCO Global Geopark. Enjoy thrilling aerial views, pristine beaches, diverse marine life, lush mangroves, and extensive duty-free shopping.'),
('TRIP0000020', 'U000000002', NULL, NULL, 3, 'Kedah', 18, '[\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862b34b4963b.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862b34b49db3.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862b34b4a41e.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862b34b4aa47.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862b34b4b035.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862b34b4b5fb.jpg\"]', NULL, NULL, NULL, '2025-06-30 23:54:51', 'Kedah Heritage & Rural Charm', 680.00, 'Approved', 'Explore the royal and cultural heritage of Alor Setar, delve into Malaysia\'s rice bowl, and experience the tranquility of rural Kedah.'),
('TRIP0000021', 'U000000002', NULL, NULL, 3, 'Kedah', 15, '[\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862b4c35476f.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862b4c354e82.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862b4c3554ba.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862b4c355ab5.png\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862b4c3560cb.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862b4c35682a.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862b4c356e39.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862b4c357439.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862b4c357aae.jpg\"]', NULL, NULL, NULL, '2025-07-01 00:01:07', 'Ancient Wonders & Highland Retreat', 720.00, 'Approved', 'Explore the archaeological marvels of Southeast Asia\'s oldest civilization in Bujang Valley and ascend to the refreshing heights of Gunung Jerai for nature and views.'),
('TRIP0000022', 'U000000002', NULL, NULL, 2, 'Kelantan', 15, '[\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862b7b11fe21.jpeg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862b7b1204dc.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862b7b120aba.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862b7b1210bb.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862b7b1216c3.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862b7b121d05.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862b7b12250a.jpeg\"]', NULL, NULL, NULL, '2025-07-01 00:13:37', 'Kelantan Cultural Heartbeat', 450.00, 'Approved', 'A deep dive into Kota Bharu\'s rich Malay heritage, traditional crafts, and bustling markets. Experience the warmth of Kelantan\'s culture through its food, art, and people.'),
('TRIP0000023', 'U000000002', NULL, NULL, 3, 'Kelantan', 12, '[\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862b907447e5.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862b90744f88.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862b9074569b.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862b90745dfe.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862b90746502.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862b90746bd3.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862b907472b9.jpg\"]', NULL, NULL, NULL, '2025-07-01 00:19:19', 'East Coast Enchantment', 780.00, 'Approved', 'Discover the scenic beaches, traditional fishing villages, and unique crafts of Kelantan\'s coastal and rural areas, offering a blend of relaxation and cultural insight.'),
('TRIP0000024', 'U000000002', NULL, NULL, 2, 'Kelantan', 10, '[\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862b9ff7b6b2.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862b9ff7bd86.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862b9ff7c387.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862b9ff7c9af.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862b9ff7cf89.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862b9ff7d565.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862b9ff7dc0b.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862b9ff7e24b.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862b9ff7e81a.jpg\"]', NULL, NULL, NULL, '2025-07-01 00:23:27', 'Kelantan Riverine & Rural Charms', 550.00, 'Approved', 'Discover the tranquil side of Kelantan through river cruises, visits to traditional villages, and experiencing authentic local life away from the main tourist hubs.'),
('TRIP0000025', 'U000000004', NULL, NULL, 2, 'Labuan', 15, '[\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862ca3ebef26.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862ca3ebf66f.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862ca3ebfcdd.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862ca3ec02b3.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862ca3ec0867.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862ca3ec0ef6.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862ca3ec1642.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862ca3ec1ca2.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862ca3ec2330.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862ca3ec297e.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862ca3ec2f6f.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862ca3ec3833.jpg\"]', NULL, NULL, NULL, '2025-07-01 01:32:46', 'Labuan Historical & Duty-Free Haven', 480.00, 'Approved', 'A journey through Labuan\'s poignant wartime history and its bustling duty-free shopping scene. Discover memorials, enjoy local cuisine, and find great deals.'),
('TRIP0000026', 'U000000004', NULL, NULL, 3, 'Labuan', 12, '[\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862cbb6ee791.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862cbb6eee7c.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862cbb6ef494.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862cbb6efa3b.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862cbb6f007b.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862cbb6f0653.png\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862cbb6f0c09.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862cbb6f131b.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862cbb6f193a.jpg\"]', NULL, NULL, NULL, '2025-07-01 01:39:02', 'Labuan Island & Marine Park Getaway', 750.00, 'Approved', 'An adventurous escape to Labuan\'s secluded islands and marine park, perfect for snorkeling, swimming, and experiencing tranquil island life.'),
('TRIP0000027', 'U000000004', NULL, NULL, 2, 'Labuan', 10, '[\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862cca49a301.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862cca49a9ff.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862cca49b07d.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862cca49b772.jpeg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862cca49c0c5.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862cca49c99e.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862cca49d13e.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862cca49d9f3.jpg\"]', NULL, NULL, NULL, '2025-07-01 01:43:00', 'Labuan Local Flavours & Leisure', 420.00, 'Approved', 'A relaxed journey focusing on Labuan\'s delightful food, vibrant markets, and tranquil spots, offering an authentic taste of island life.'),
('TRIP0000028', 'U000000005', NULL, NULL, 2, 'Klang Valley', 4, '[\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862ceb3b3346.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862ceb3b3a15.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862ceb3b4006.jpg\"]', NULL, NULL, NULL, '2025-07-01 01:51:47', 'Kuala Lumpur Urban Explorer', 750.00, 'Approved', 'This action-packed 2-day tour takes you through Kuala Lumpur’s most iconic landmarks, from the glittering Petronas Twin Towers to the spiritual Batu Caves. Dive into Malaysia’s multicultural heritage at Central Market, feast on street food at Jalan Alor, and admire breathtaking city views from sky-high observatories. Perfect for first-time visitors and photography enthusiasts!'),
('TRIP0000029', 'U000000005', NULL, NULL, 2, 'Klang Valley', 4, '[\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862cf4f9525c.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862cf4f95e3c.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862cf4f9699a.jpg\"]', NULL, NULL, NULL, '2025-07-01 01:54:23', 'Nature & Wildlife Explorer', 650.00, 'Approved', 'Trade skyscrapers for lush gardens and wildlife adventures! This family-friendly tour includes the KL Bird Park (one of the world’s largest aviaries), Zoo Negara (meet giant pandas!), and hands-on fun at Farm in the City. End your days with delicious meals in trendy Bangsar. Ideal for nature lovers and kids!'),
('TRIP0000030', 'U000000005', NULL, NULL, 3, 'Klang Valley', 4, '[\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862d00d59a06.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862d00d5a0d5.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862d00d5a6c6.jpg\"]', NULL, NULL, NULL, '2025-07-01 01:57:33', 'Putrajaya & Agricultural Discovery', 500.00, 'Approved', 'Explore Malaysia’s futuristic administrative capital, Putrajaya, with its pink-domed mosques and lake cruises, then venture to the Kuala Gandah Elephant Sanctuary to meet rescued gentle giants. A blend of modernity, agriculture, and ethical wildlife tourism!'),
('TRIP0000031', 'U000000003', NULL, NULL, 3, 'Negeri Sembilan', 4, '[\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862d21f08883.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862d21f09008.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862d21f095fd.jpg\"]', NULL, NULL, NULL, '2025-07-01 02:06:23', 'Coastal Relaxation & Nature Escapes', 600.00, 'Approved', 'Escape to Negeri Sembilan’s sun-kissed coastline with this 3-day retreat! Relax on Teluk Kemang Beach, climb the historic Cape Rachado Lighthouse for breathtaking views, and meet ostriches at the PD Ostrich Farm. Delve into Malaysia’s military history and cap off your evenings with fresh seafood by the sea. Perfect for families and beach lovers!'),
('TRIP0000032', 'U000000003', NULL, NULL, 3, 'Negeri Sembilan', 4, '[\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862d30d55e5f.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862d30d5655e.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862d30d56bb9.jpg\"]', NULL, NULL, NULL, '2025-07-01 02:10:21', 'Cultural Heritage & Highland Adventures', 550.00, 'Approved', 'Immerse yourself in Negeri Sembilan’s unique Adat Perpatih culture and lush highlands! Explore the royal Istana Lama, chase waterfalls at Jeram Toi, and learn about matrilineal customs at the Muzium Adat. Farm-fresh fun at Lenggeng Eco Agro Farm adds a hands-on twist. Ideal for culture buffs and nature seekers!'),
('TRIP0000033', 'U000000003', NULL, NULL, 1, 'Negeri Sembilan', 4, '[\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862d36c78239.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862d36c7897b.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862d36c790d7.jpg\"]', NULL, NULL, NULL, '2025-07-01 02:11:56', 'Royal Capital & Nature Retreat', 250.00, 'Approved', 'Short on time? This jam-packed day trip combines Negeri Sembilan’s royal grandeur with nature’s tranquility. Tour the majestic Istana Lama, savor spicy Minang cuisine in Kuala Pilah, and unwind at Ulu Bendul Recreational Park’s emerald pools. A perfect blend of culture and relaxation!'),
('TRIP0000034', 'U000000005', NULL, NULL, 3, 'Pahang', 20, '[\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862d546750a9.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862d546757c1.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862d54675de4.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862d546763b2.jpg\"]', NULL, NULL, NULL, '2025-07-01 02:19:50', 'Nature and Heritage Escape 3D 2N', 850.00, 'Approved', 'A balanced nature adventure and cultural heritage journey through iconic locations including Cherating Beach, Masjid Sultan Ahmad Shah, and Taman Negara'),
('TRIP0000035', 'U000000005', NULL, NULL, 3, 'Pahang', 20, '[\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862d75e59c0e.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862d75e5a32e.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862d75e5a976.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862d75e5af63.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862d75e5b5b5.png\"]', NULL, NULL, NULL, '2025-07-01 02:28:46', 'Highland Escape 3D2N', 780.00, 'Approved', 'An enchanting highland journey from Genting’s entertainment hub to Cameron’s natural beauty, offering cool air, spiritual sites, and tea plantations'),
('TRIP0000036', 'U000000005', NULL, NULL, 4, 'Pahang', 15, '[\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862d8b75d1d8.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862d8b75d990.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862d8b75e45f.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862d8b75ef70.jpg\"]', NULL, NULL, NULL, '2025-07-01 02:34:31', 'Hidden Gems Adventure 4D3N', 990.00, 'Approved', 'An adventurous journey exploring caves, waterfalls, and an island paradise with snorkeling and village tours'),
('TRIP0000037', 'U000000002', NULL, NULL, 2, 'Perak', 25, '[\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862da538c6c8.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862da538cd7f.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862da538d33c.jpeg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862da538d991.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862da538e02c.jpg\"]', NULL, NULL, NULL, '2025-07-01 02:41:23', 'Perak Heritage Trail – Castles, Towers & Culture 2D1N', 450.00, 'Approved', 'A historical and cultural exploration of Perak’s iconic landmarks including Kellie’s Castle, Leaning Tower of Teluk Intan, and Pasir Salak Historical Complex'),
('TRIP0000038', 'U000000002', NULL, NULL, 2, 'Perak', 20, '[\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862db49941b4.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862db4994971.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862db4994f61.jpg\"]', NULL, NULL, NULL, '2025-07-01 02:45:29', 'Nature and Adventure – Caves & Hot Springs 2D1N', 390.00, 'Approved', 'Adventure-packed trip to explore Gua Tempurung and enjoy the attractions and relaxation at Lost World of Tambun'),
('TRIP0000039', 'U000000002', NULL, NULL, 3, 'Perak', 22, '[\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862dc8602764.png\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862dc86030bf.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862dc8603795.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862dc8603f03.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862dc86045dd.jpg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6862dc8604b80.jpg\"]', NULL, NULL, NULL, '2025-07-01 02:50:46', 'Island & Heritage 3D2N', 680.00, 'Approved', 'A relaxing escape to Pangkor Island with a historical walking tour of Taiping’s colonial street and lake gardens'),
('TRIP0000040', 'U000000003', NULL, NULL, 2, 'Malacca', 6, '[\"\\/Capstone\\/uploads\\/trip_images\\/trip_68635747cbacb.jpeg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_68635747cc3dd.jpeg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_68635747cc8fc.jpeg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_68635747cccfb.jpeg\"]', NULL, NULL, NULL, '2025-07-01 11:34:31', '2 Days 1 Night Muar Getaway – Culture, Food & Riverside Charm', 55.00, 'Approved', 'Step into the charming riverside town of Muar, Johor for a delightful 2D1N escape filled with heritage, culinary gems, and scenic strolls.'),
('TRIP0000041', 'U000000003', NULL, NULL, 3, 'Malacca', 6, '[\"\\/Capstone\\/uploads\\/trip_images\\/trip_686358948dea8.jpeg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_686358948e422.jpeg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_686358948e982.jpeg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_686358948edc7.jpeg\"]', NULL, NULL, NULL, '2025-07-01 11:40:04', '3 Days 2 Nights Johor Bahru – Culture, Food, Theme Parks & Shopping', 100.00, 'Approved', 'A short getaway to Johor Bahru offers a vibrant mix of shopping, local food, cultural landmarks, and theme park fun.'),
('TRIP0000042', 'U000000003', NULL, NULL, 2, 'Malacca', 6, '[\"\\/Capstone\\/uploads\\/trip_images\\/trip_68635966176e9.jpeg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6863596617c88.jpeg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6863596618134.jpeg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6863596618608.jpeg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_6863596618a90.jpeg\",\"\\/Capstone\\/uploads\\/trip_images\\/trip_68635966190e2.jpeg\"]', NULL, NULL, NULL, '2025-07-01 11:43:34', '2D1N Kota Tinggi – Nature, Waterfalls & Kampung Vibes', 50.00, 'Approved', 'A short trip to Kota Tinggi promises refreshing waterfalls, scenic nature parks, and peaceful kampung vibes.'),
('TRIP0000043', 'U000000007', '2025-07-18', '2025-07-18', 1, 'Malacca', 8, NULL, 6, 0, 2, '2025-07-01 12:11:46', '1-Day Trip to Malacca', NULL, 'Approved', NULL),
('TRIP0000044', 'U000000009', '2025-07-04', '2025-07-04', 1, 'Terengganu', 6, NULL, 4, 2, 0, '2025-07-01 13:46:02', '1-Day Trip to Terengganu', NULL, 'Approved', NULL),
('TRIP0000045', 'U000000010', '2025-10-09', '2025-10-11', 3, 'Pulau Pinang', 11, NULL, 5, 2, 4, '2025-07-01 13:48:11', '3-Day Trip to Penang', NULL, 'Approved', NULL);

--
-- Triggers `itineraryrequests`
--
DELIMITER $$
CREATE TRIGGER `before_insert_itineraryrequests` BEFORE INSERT ON `itineraryrequests` FOR EACH ROW BEGIN
  DECLARE next_id INT;
  SET next_id = 1;

  SELECT IFNULL(MAX(CAST(SUBSTRING(tripID, 5) AS UNSIGNED)), 0) + 1 INTO next_id 
  FROM itineraryrequests;

  SET NEW.tripID = CONCAT('TRIP', LPAD(next_id, 7, '0'));
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `passwordreset`
--

CREATE TABLE `passwordreset` (
  `resetID` varchar(11) NOT NULL,
  `userID` varchar(11) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `token` varchar(64) DEFAULT NULL,
  `expiresAt` datetime DEFAULT current_timestamp(),
  `createdAt` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Triggers `passwordreset`
--
DELIMITER $$
CREATE TRIGGER `before_insert_passwordreset` BEFORE INSERT ON `passwordreset` FOR EACH ROW BEGIN
  DECLARE next_id INT;
  SET next_id = 1;
  
  SELECT IFNULL(MAX(CAST(SUBSTRING(resetID, 6) AS UNSIGNED)), 0) + 1 INTO next_id 
  FROM passwordreset;
  
  SET NEW.resetID = CONCAT('RESET', LPAD(next_id, 6, '0'));
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `ratingandreview`
--

CREATE TABLE `ratingandreview` (
  `tripRatingID` varchar(11) NOT NULL,
  `bookingID` varchar(11) DEFAULT NULL,
  `tripRating` tinyint(4) DEFAULT NULL,
  `tripReview` text DEFAULT NULL,
  `tourGuideRating` tinyint(4) DEFAULT NULL,
  `tourGuideReview` text DEFAULT NULL,
  `submittedAt` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ratingandreview`
--

INSERT INTO `ratingandreview` (`tripRatingID`, `bookingID`, `tripRating`, `tripReview`, `tourGuideRating`, `tourGuideReview`, `submittedAt`) VALUES
('RR000000001', 'B0000000001', 5, '\"Absolutely unforgettable! This trip gave me the perfect mix of adventure and nature. Watching Bornean elephants in their natural habitat was breathtaking, and snorkeling in the coral reefs was like swimming in an underwater paradise. The eco-lodge stay was peaceful and beautifully nestled in the rainforest. Everything was well-organized, from the jungle treks to the smooth transfer to the coast. A perfect weekend escape for nature lovers!\"', 4, '\"Our guide was knowledgeable and clearly passionate about Borneo’s wildlife and culture. They shared a lot of interesting facts during the jungle trek and made sure everyone was safe and comfortable. I really appreciated their effort to connect with each participant. Just wished they gave a bit more time for questions during the snorkeling session. Otherwise, a great guide who truly enriched the experience!\"', '2025-07-01 15:33:31'),
('RR000000002', 'B0000000009', 4, 'A charming and colorful cultural experience! The umbrella walkway and turtle mural were great for photos, and I loved the nostalgic dukduk ride through the heritage streets. The trip was well-paced and perfect for a relaxing day out. I only wish it included a bit more historical storytelling or interaction with local artisans. Still, a lovely glimpse into Terengganu’s Chinatown.', 4, 'Our guide was friendly and approachable, with good knowledge of the area’s background and highlights. They gave helpful tips for the best photo spots and made sure everyone felt included. It would have been even better if they shared more cultural stories or personal insights about the community. Overall, a pleasant and engaging guide!', '2025-07-01 15:36:19'),
('RR000000003', 'B0000000010', 4, 'Muar truly surprised me with its mix of heritage charm and local flavors! The itinerary had a great balance—local food gems, scenic spots like Tanjung Emas, and fun extras like the river cruise and Jurassic Garden. The boutique hotel stay added a cozy touch. It felt like a well-rounded short escape, though I think the second day could have included an additional cultural activity or hands-on experience. Overall, a lovely and relaxing getaway!', 3, 'The guide was polite and punctual, but the experience felt more like being chaperoned than fully guided. They provided basic information but didn\'t share many stories or in-depth cultural insights, especially during key stops like the mosque or mural streets. With a bit more enthusiasm and interaction, it could’ve made the trip more engaging. Still, they ensured everything ran on time and were helpful when needed.', '2025-07-01 15:37:46'),
('RR000000004', 'B0000000011', 3, 'The trip had great potential, and the locations were stunning—especially the National Park hike and the Butterfly Farm. However, the overall pacing felt too packed, and there wasn’t enough time to truly relax and enjoy each spot. The ESCAPE park was fun, but maybe too physically demanding right after a big lunch. I would’ve preferred more downtime at the beach or a spa option. That said, accommodations were excellent, and the seafood was a highlight!', 5, 'Our guide was absolutely fantastic—energetic, informative, and very attentive to everyone’s needs. They managed the schedule smoothly, shared interesting facts at every location, and handled changes or delays professionally. Their enthusiasm and passion for Penang’s nature and culture really elevated the experience. One of the best guides I’ve had on any trip!', '2025-07-01 15:40:47');

--
-- Triggers `ratingandreview`
--
DELIMITER $$
CREATE TRIGGER `before_insert_ratingandreview` BEFORE INSERT ON `ratingandreview` FOR EACH ROW BEGIN
  DECLARE next_id INT;
  SET next_id = 1;
  
  SELECT IFNULL(MAX(CAST(SUBSTRING(tripRatingID, 3) AS UNSIGNED)), 0) + 1 INTO next_id 
  FROM ratingandreview;
  
  SET NEW.tripRatingID = CONCAT('RR', LPAD(next_id, 9, '0'));
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `userID` varchar(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `passwordHash` varchar(255) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `countryCode` varchar(10) DEFAULT NULL,
  `phoneNum` bigint(20) DEFAULT NULL,
  `createdAt` datetime DEFAULT current_timestamp(),
  `role` enum('Tourist','Tour Guide','Admin') DEFAULT NULL,
  `profilePicture` longtext DEFAULT NULL,
  `approvalStatus` enum('Pending','Approved','Denied','Deleted') DEFAULT 'Pending',
  `languagesSpoken` set('Chinese','English','Malay','Others') DEFAULT NULL,
  `deliverTourAt` set('Johor','Kedah','Kelantan','Klang Valley','Labuan','Malacca','Negeri Sembilan','Penang','Perak','Perlis','Sabah','Sarawak','Pahang','Terengganu') DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `certificate` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`userID`, `username`, `passwordHash`, `email`, `countryCode`, `phoneNum`, `createdAt`, `role`, `profilePicture`, `approvalStatus`, `languagesSpoken`, `deliverTourAt`, `bio`, `certificate`) VALUES
('U000000001', 'Admin', '$2y$10$qGoi.vqhwp1rDjugIRwkIew9bbCDHtluxC03OFxRit7TfrFTBkAoK', 'golahhhhh@gmail.com', NULL, NULL, '2025-06-30 17:10:24', 'Admin', NULL, 'Approved', NULL, NULL, NULL, NULL),
('U000000002', 'Yu Tung', '$2y$10$BUpcfK3nNoYAreotz/ZfcOFfSPiRWSAFomJF/tfO1sNvmD02Tws6G', 'thongyutung@gmail.com', '+60', 1112345678, '2025-06-30 17:31:57', 'Tour Guide', NULL, 'Approved', 'Chinese,English,Malay', 'Kedah,Kelantan,Perak,Sarawak', 'With a passion for sharing Malaysia\'s rich heritage, I\'m Yu Tung! Fluent in English, Malay, and Chinese, I bring the history and culture of Kedah, Kelantan, and Perak to life. From the rice paddies of Kedah to the vibrant markets of Kelantan and the historical tin mining towns of Perak, I offer engaging and informative tours that cater to diverse interests. Let\'s explore the beauty and stories of these fascinating states together!', '/Capstone/uploads/certificates/Yu Tung_license_1751275917.pdf'),
('U000000003', 'Shi Min', '$2y$10$BRvY/vSMBzaeAvNOJya0lOfGBBlxnfKkXN.aYpAuTHjvWL2Xg/AcO', 'shimin0619@gmail.com', '+60', 1212345678, '2025-06-30 17:34:07', 'Tour Guide', NULL, 'Approved', 'Chinese,English,Malay', 'Johor,Malacca,Negeri Sembilan', 'Greetings! I\'m Shi Min, your guide to the captivating southern regions of Malaysia. Speaking English, Malay, and Chinese, I specialize in crafting unforgettable experiences in Johor, Melaka, and Negeri Sembilan. Whether you\'re interested in Melaka\'s UNESCO World Heritage sites, Johor\'s modern attractions, or Negeri Sembilan\'s unique Minangkabau architecture, I\'m here to ensure your journey is both enlightening and enjoyable.', '/Capstone/uploads/certificates/Shi Min_license_1751276047.pdf'),
('U000000004', 'Qian Ru', '$2y$10$mSrK9qNvEtW87OJ0eoF9re0vw7RPUry1lSTD.fr69beF0bo65PVOC', 'behqianru@gmail.com', '+60', 1312345678, '2025-06-30 17:35:33', 'Tour Guide', NULL, 'Approved', 'Chinese,English,Malay', 'Labuan,Penang,Perlis,Sabah', 'Hello there! I\'m Qian Ru, your friendly and knowledgeable guide, ready to unveil the charm of Malaysia\'s northern gems and an island paradise. Proficient in English, Malay, and Chinese, I lead captivating tours through Perlis, Penang, and Labuan. Discover the tranquil beauty of Perlis, the vibrant street art and food scene of Penang, or the duty-free allure of Labuan with me. Get ready for an adventure filled with local insights and memorable moments!', '/Capstone/uploads/certificates/Qian Ru_license_1751276133.pdf'),
('U000000005', 'Ming Hom', '$2y$10$vY0r4nkhOSK9ez0cbr5Ff.FD9uHbhgAEbtuY3Cg5DyRULLYDR5zfG', 'minghom3@gmail.com', '+60', 1412345678, '2025-06-30 17:36:16', 'Tour Guide', NULL, 'Approved', 'Chinese,English,Malay', 'Klang Valley,Pahang,Terengganu', 'Welcome to Malaysia! I\'m Ming Hom, a dedicated tour guide committed to showcasing the dynamic heart and natural wonders of this beautiful country. I\'m fluent in English, Malay, and Chinese, and my expertise covers the bustling Klang Valley, the serene highlands of Pahang, and the stunning East Coast of Terengganu. From the iconic Petronas Twin Towers to the ancient rainforests and pristine beaches, I\'ll provide an enriching and authentic experience tailored to your preferences.', '/Capstone/uploads/certificates/Ming Hom_license_1751276176.pdf'),
('U000000006', 'Janice', '$2y$10$09xlGlbvpUS1aFWxGFAx4.ft5Z8rqwrqudFDWs/83PWb.273OV5R2', 'janiceongyixuan@gmail.com', '+60', 1512345678, '2025-06-30 17:36:58', 'Tourist', NULL, 'Approved', NULL, NULL, NULL, NULL),
('U000000007', 'Hong Rui', '$2y$10$6kf9wLWcHjYacPs12SMHC.cpygeJV5iunJsr7UBl.POglKDFkG5iG', 'wulapig@gmail.com', '+60', 1612345678, '2025-06-30 17:37:32', 'Tourist', NULL, 'Approved', NULL, NULL, NULL, NULL),
('U000000008', 'Yu Hang', '$2y$10$l3KV6tTxJ.8AWUVNgxfvxOwVX/pF3L0bz2NxRJOYK7CoLqd9Ou37G', 'yuhangthong@gmail.com', '+60', 1712345678, '2025-06-30 17:38:01', 'Tourist', NULL, 'Approved', NULL, NULL, NULL, NULL),
('U000000009', 'Swee Ching', '$2y$10$ZDruWTHBBhSSAln3e1od..WR8LAkSfwIXatAWRsUk70MmZyWYWUwK', 'tehsweeching@gmail.com', '+60', 1812345678, '2025-06-30 17:38:32', 'Tourist', NULL, 'Approved', NULL, NULL, NULL, NULL),
('U000000010', 'Wai Hoong', '$2y$10$e9JnpxN6wq4HVvwchG5LGegHQV.P9owcxCfGdBKdnp9CUxMU9MRwa', 'thongwaihoong@gmail.com', '+60', 1912345678, '2025-06-30 17:39:03', 'Tourist', NULL, 'Approved', NULL, NULL, NULL, NULL),
('U000000011', 'Jorden Tan', '$2y$10$Je.oj/JCk16Le3yi0/OMdumIP0LwhLhKnnwofa9ZRMj6gjqs/NyiO', 'jordentan17@gmail.com', '+60', 1223456789, '2025-06-30 17:39:36', 'Tourist', NULL, 'Approved', NULL, NULL, NULL, NULL);

--
-- Triggers `users`
--
DELIMITER $$
CREATE TRIGGER `before_insert_Users` BEFORE INSERT ON `users` FOR EACH ROW BEGIN
  DECLARE next_id INT;
  SET next_id = 1;
  
  SELECT IFNULL(MAX(CAST(SUBSTRING(userID, 2) AS UNSIGNED)), 0) + 1 INTO next_id 
  FROM Users;
  
  SET NEW.userID = CONCAT('U', LPAD(next_id, 9, '0'));
END
$$
DELIMITER ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attractionspot`
--
ALTER TABLE `attractionspot`
  ADD PRIMARY KEY (`spotID`),
  ADD KEY `userIDadmin` (`userIDadmin`);

--
-- Indexes for table `booking`
--
ALTER TABLE `booking`
  ADD PRIMARY KEY (`bookingID`),
  ADD KEY `userIDtourist` (`userIDtourist`),
  ADD KEY `tripID` (`tripID`);

--
-- Indexes for table `itineraryitems`
--
ALTER TABLE `itineraryitems`
  ADD PRIMARY KEY (`itemID`),
  ADD KEY `tripID` (`tripID`);

--
-- Indexes for table `itineraryrequests`
--
ALTER TABLE `itineraryrequests`
  ADD PRIMARY KEY (`tripID`),
  ADD KEY `userID` (`userID`);

--
-- Indexes for table `passwordreset`
--
ALTER TABLE `passwordreset`
  ADD PRIMARY KEY (`resetID`),
  ADD KEY `userID` (`userID`);

--
-- Indexes for table `ratingandreview`
--
ALTER TABLE `ratingandreview`
  ADD PRIMARY KEY (`tripRatingID`),
  ADD KEY `bookingID` (`bookingID`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`userID`);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `booking`
--
ALTER TABLE `booking`
  ADD CONSTRAINT `booking_ibfk_1` FOREIGN KEY (`userIDtourist`) REFERENCES `users` (`userID`),
  ADD CONSTRAINT `booking_ibfk_2` FOREIGN KEY (`tripID`) REFERENCES `itineraryrequests` (`tripID`);

--
-- Constraints for table `itineraryitems`
--
ALTER TABLE `itineraryitems`
  ADD CONSTRAINT `itineraryitems_ibfk_1` FOREIGN KEY (`tripID`) REFERENCES `itineraryrequests` (`tripID`);

--
-- Constraints for table `itineraryrequests`
--
ALTER TABLE `itineraryrequests`
  ADD CONSTRAINT `itineraryrequests_ibfk_1` FOREIGN KEY (`userID`) REFERENCES `users` (`userID`);

--
-- Constraints for table `passwordreset`
--
ALTER TABLE `passwordreset`
  ADD CONSTRAINT `passwordreset_ibfk_1` FOREIGN KEY (`userID`) REFERENCES `users` (`userID`);

--
-- Constraints for table `ratingandreview`
--
ALTER TABLE `ratingandreview`
  ADD CONSTRAINT `ratingandreview_ibfk_1` FOREIGN KEY (`bookingID`) REFERENCES `booking` (`bookingID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
