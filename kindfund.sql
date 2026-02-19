-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 07, 2025 at 12:07 PM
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
-- Database: `kindfund`
--

-- --------------------------------------------------------

--
-- Table structure for table `campaigns`
--

CREATE TABLE `campaigns` (
  `campaign_id` int(11) NOT NULL,
  `charity_id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `goal_amount` decimal(12,2) NOT NULL,
  `current_amount` decimal(12,2) DEFAULT 0.00,
  `start_date` datetime NOT NULL,
  `end_date` datetime NOT NULL,
  `campaign_image` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `creation_date` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `campaigns`
--

INSERT INTO `campaigns` (`campaign_id`, `charity_id`, `title`, `description`, `goal_amount`, `current_amount`, `start_date`, `end_date`, `campaign_image`, `is_active`, `creation_date`) VALUES
(6, 1, 'Winter Shelter Program', 'Building temporary shelters for the homeless in winter.', 50000.00, 2000.00, '2025-04-04 00:00:00', '2025-05-31 00:00:00', '1743789359_shelter.png', 1, '2025-04-04 23:40:59'),
(7, 4, 'Plant a Million Trees', 'A campaign to plant a million trees worldwide.', 200000.00, 1000.00, '2025-04-18 00:00:00', '2025-08-18 00:00:00', '1743791616_tree_11zon.jpg', 1, '2025-04-05 00:18:36'),
(8, 4, 'Save the Amazon', 'Raising funds to protect the Amazon rainforest.', 100000.00, 3000.00, '2025-04-23 00:00:00', '2025-07-24 00:00:00', '1743792333_amazon.jpg', 1, '2025-04-05 00:30:33'),
(9, 6, 'Scholarships for Underprivileged Kids', 'Providing scholarships to children in need.', 200000.00, 500.00, '2025-04-30 00:00:00', '2025-07-30 00:00:00', '1743792442_scholar.jpg', 1, '2025-04-05 00:32:22'),
(10, 6, 'School Supplies for Rural Areas', 'Distributing school supplies to rural schools.', 50000.00, 1000.00, '2025-04-10 00:00:00', '2025-05-10 00:00:00', '1743792497_supplies.jpg', 1, '2025-04-05 00:33:17'),
(11, 5, 'Rescue Stray Dogs', 'Rescuing and rehabilitating stray dogs.', 200000.00, 2000.00, '2025-04-09 00:00:00', '2025-08-21 00:00:00', '1743792547_dogs.jpg', 1, '2025-04-05 00:34:07'),
(12, 5, 'Build Animal Shelters', 'Creating safe shelters for stray animals.', 100000.00, 2000.00, '2025-04-19 00:00:00', '2025-07-31 00:00:00', '1743792598_shelt.jpg', 1, '2025-04-05 00:34:58'),
(13, 1, 'Medical Aid for Homeless', 'Providing medical care to homeless individuals.', 200000.00, 0.00, '2025-05-13 00:00:00', '2025-07-17 00:00:00', '1743792647_medical.jpg', 1, '2025-04-05 00:35:47'),
(14, 4, 'Ocean Cleanup Initiative', 'Removing plastic waste from oceans worldwide.', 120000.00, 1000.00, '2025-04-24 00:00:00', '2025-06-27 00:00:00', '1743792690_ocean.jpg', 1, '2025-04-05 00:36:30'),
(15, 1, 'earthquake rescue', 'for myanmar earthquake', 300000.00, 500.00, '2025-04-06 00:00:00', '2025-04-30 00:00:00', '1743792875_pexels-mohammed-soufy-2287285-15558948_11zon.jpg', 1, '2025-04-05 00:39:35'),
(16, 10, 'Empower Women for a Brighter Future', 'Help us uplift women from marginalized communities through skills training, entrepreneurship programs, and mentorship. Your support will equip women with financial independence and leadership confidence, creating lasting impact in their communities.', 50000.00, 0.00, '2025-05-01 00:00:00', '2025-07-02 00:00:00', '1745899979_women-working.jpg', 1, '2025-04-29 09:57:59'),
(17, 11, 'Supporting Single Mothers and Caregivers', 'Join us in providing childcare assistance, housing support, and community-building programs for single mothers and women caregivers. Together, we can strengthen families and empower mothers to raise happy, healthy children.', 400000.00, 0.00, '2025-05-10 00:00:00', '2025-07-03 00:00:00', '1745900085_single mother.jpg', 1, '2025-04-29 09:59:45'),
(18, 8, 'Rebuilding Lives After Incarceration', 'Support our mission to help formerly incarcerated individuals reintegrate into society through job training, counseling, and housing assistance. Your contribution will reduce recidivism and offer dignity and purpose to those seeking a fresh start.', 100000.00, 0.00, '2025-06-01 00:00:00', '2025-10-11 00:00:00', '1745900186_jobtraining.jpg', 1, '2025-04-29 10:01:26'),
(19, 9, 'Refuge and Support for Survivors', 'Help us provide emergency housing, legal support, and empowerment programs for survivors of domestic violence. Your donation will enable women to reclaim their lives and move forward in safety and confidence.', 100000.00, 500.00, '2025-06-01 00:00:00', '2025-11-28 00:00:00', '1745900313_safe haven.jpg', 1, '2025-04-29 10:03:33'),
(20, 7, 'Brighter Futures for Vulnerable Youth', 'Support our mentorship, education, and community engagement programs for vulnerable youth. Together, we can offer safe spaces, emotional support, and skill-building workshops to help young people take their first step toward a brighter future.', 75000.00, 1000.00, '2025-05-13 00:00:00', '2025-08-13 00:00:00', '1745900404_youth.jpg', 1, '2025-04-29 10:05:04');

-- --------------------------------------------------------

--
-- Table structure for table `campaign_categories`
--

CREATE TABLE `campaign_categories` (
  `campaign_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `campaign_categories`
--

INSERT INTO `campaign_categories` (`campaign_id`, `category_id`) VALUES
(6, 8),
(7, 3),
(8, 3),
(9, 1),
(10, 1),
(11, 6),
(12, 6),
(13, 2),
(14, 3),
(15, 4),
(16, 8),
(17, 5),
(18, 8),
(19, 8),
(20, 1);

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(50) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`category_id`, `category_name`, `description`) VALUES
(1, 'Education', 'Educational initiatives and academic support'),
(2, 'Healthcare', 'Medical services and health awareness programs'),
(3, 'Environment', 'Conservation and sustainability projects'),
(4, 'Disaster Relief', 'Emergency aid and recovery assistance'),
(5, 'Poverty Alleviation', 'Programs to combat poverty and economic hardship'),
(6, 'Animal Welfare', 'Protection and care for animals'),
(7, 'Arts & Culture', 'Promotion of arts, heritage, and cultural programs'),
(8, 'Human Rights', 'Advocacy for social justice and equality');

-- --------------------------------------------------------

--
-- Table structure for table `charities`
--

CREATE TABLE `charities` (
  `charity_id` int(11) NOT NULL,
  `charity_name` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `registration_number` varchar(50) DEFAULT NULL,
  `admin_id` int(11) DEFAULT NULL,
  `creation_date` datetime DEFAULT current_timestamp(),
  `is_verified` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `charities`
--

INSERT INTO `charities` (`charity_id`, `charity_name`, `description`, `logo`, `website`, `email`, `phone`, `address`, `registration_number`, `admin_id`, `creation_date`, `is_verified`) VALUES
(1, 'Helping Hands', 'Providing food & shelter to the needy.', 'logo1.png', 'www.helpinghands.org', 'contact@helpinghands.org', '123-456-7890', '123 Hope St, NY, USA', 'HH123456', 1, '2025-04-04 14:37:14', 1),
(4, 'Green Earth', 'Focused on reforestation &amp; sustainability', NULL, 'http://www.greenearth.net/', 'info@greenearth.net', '234-567-8901', 'satrasaya tanahun', '0', 1, '2025-04-04 21:06:54', 1),
(5, 'Animal Angels', 'Rescue &amp; rehabilitation of stray animals', NULL, 'http://www.animalangels.org/', 'help@animalangels.org', '456-789-0123', 'pokhara', '0', 1, '2025-04-04 21:09:09', 1),
(6, 'Bright Futures', 'Education &amp; scholarships for children', NULL, 'http://www.brightfutures.edu/', 'support@brightfutures.edu', '345-678-9012', '789 Learning Ln, TX, USA', '0', 1, '2025-04-04 21:15:16', 1),
(7, 'one step', 'One Step is a nonprofit organization dedicated to supporting vulnerable youth through mentorship, education, and community engagement programs. Our mission is to help young people take the first step toward a brighter future by offering safe spaces, emotional support, and skill-building workshops. We partner with schools and local organizations to create long-lasting, positive change in the lives of children and teenagers.', NULL, 'https://www.onestep.org', 'contact@onestep.org', '9816124054', '101 Hope Street, London, UK', '123456789', 1, '2025-04-29 09:44:01', 1),
(8, 'Second Chance Society', 'Second Chance Society helps formerly incarcerated individuals reintegrate into society by providing job training, counseling, and housing assistance. We aim to reduce recidivism and create opportunities for people to rebuild their lives with dignity and purpose.', NULL, 'https://www.secondchance.org', 'contact@secondchance.org', '9852478963', 'pokhara', '789456123', 1, '2025-04-29 09:46:53', 1),
(9, 'Safe Haven for Women', 'Safe Haven for Women is a refuge and support network for survivors of domestic violence. We offer emergency housing, legal support, and empowerment programs to help women reclaim their lives and move forward in safety and confidence.', NULL, 'https://www.safehavenwomen.org', 'hello@safehavenwomen.org', '9856487596', 'butuwal', '321654987', 1, '2025-04-29 09:47:55', 1),
(10, 'Rise &amp; Bloom', 'Rise &amp; Bloom is a nonprofit dedicated to uplifting women from marginalized communities through skills training, entrepreneurship programs, and mentorship. Our goal is to equip women with the tools they need to gain financial independence, leadership confidence, and lasting impact in their communities.', NULL, 'https://www.riseandbloom.org', 'hello@riseandbloom.org', '9852364789', '25 Empowerment Street, London, UK', '654321987', 1, '2025-04-29 09:49:14', 1),
(11, 'Mothers United', 'Mothers United supports single mothers and women caregivers by offering childcare assistance, housing support, and community-building programs. We believe in the strength of mothers and work to provide the foundation they need to raise happy, healthy families.', NULL, 'https://www.mothersunited.org', 'info@mothersunited.org', '+44 141 663 4777', 'pokhara', '147852369', 1, '2025-04-29 09:50:17', 1),
(13, 'pusa', 'puspa', NULL, 'https://www.Puspa.org', 'itsreality00@gmail.com', '9816124055', 'satrasaya', '123456889', 14, '2025-05-07 15:47:44', 0);

-- --------------------------------------------------------

--
-- Table structure for table `donations`
--

CREATE TABLE `donations` (
  `donation_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `campaign_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `donation_date` datetime DEFAULT current_timestamp(),
  `payment_method` varchar(50) NOT NULL,
  `transaction_id` varchar(100) DEFAULT NULL,
  `receipt_number` varchar(255) DEFAULT NULL,
  `is_anonymous` tinyint(1) DEFAULT 0,
  `message` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `donations`
--

INSERT INTO `donations` (`donation_id`, `user_id`, `campaign_id`, `amount`, `donation_date`, `payment_method`, `transaction_id`, `receipt_number`, `is_anonymous`, `message`) VALUES
(10, 5, 11, 2000.00, '2025-04-05 00:41:00', 'khalti', 'cdXgizieqh2W4RLm4fscfi', NULL, 0, 'i love dogs'),
(11, 9, 14, 1000.00, '2025-04-05 00:45:00', 'khalti', 'xy2dNzXNceCmrpYbC3eBuR', 'RCP-2025-000011', 0, 'i love ocean'),
(12, 5, 12, 2000.00, '2025-04-05 11:40:57', 'khalti', 'UhswGGXfTsDH6FSqn5SNVh', 'RCP-2025-000012', 0, 'helped'),
(13, 10, 6, 2000.00, '2025-04-05 11:43:21', 'khalti', 'YMVYpRhfgFvytwrvJ45eLM', NULL, 0, 'helped'),
(14, 11, 8, 3000.00, '2025-04-05 12:10:16', 'khalti', 'iLFLH3v6kkuy6buvVzf7uY', 'RCP-2025-000014', 0, 'i love earth'),
(15, 12, 10, 1000.00, '2025-04-08 18:56:07', 'khalti', 'cUNMAUPwJD8vuqEA2C5tu6', NULL, 0, 'Helped'),
(16, 12, 9, 500.00, '2025-04-08 19:38:31', 'khalti', 'Z6VZ5SnZuTJnBA6sS57g22', 'RCP-2025-000016', 0, 'helped'),
(17, 12, 15, 500.00, '2025-04-10 13:56:23', 'khalti', 'WKGJaitrrwEGyLtzLWNjca', 'RCP-2025-000017', 0, 'paid'),
(18, 12, 7, 1000.00, '2025-04-20 13:02:29', 'khalti', 'yTysVLaX3QfqAUoV7NTU5a', 'RCP-2025-000018', 0, 'helped'),
(19, 10, 19, 500.00, '2025-04-29 10:09:00', 'khalti', 'g36hztvo6orYZEQZBJKADR', 'RCP-2025-000019', 1, 'helped'),
(20, 12, 20, 1000.00, '2025-05-05 14:41:05', 'khalti', 'y4CXUo3KaVf2yiCuQWayfJ', NULL, 0, 'helped');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `registration_date` datetime DEFAULT current_timestamp(),
  `user_type` enum('donor','charity_admin','admin') NOT NULL DEFAULT 'donor',
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `email`, `password`, `first_name`, `last_name`, `profile_image`, `registration_date`, `user_type`, `is_active`) VALUES
(1, 'sujal', 'puspagrg2004@gmail.com', '$2y$10$McFLJheRT9mxHq2KOqnmMe0ywXc0RaIt27uwfQOCkyZEBFOqqD5z.', 'sky', 'Blue', NULL, '2025-03-28 20:21:01', 'admin', 1),
(2, 'puspa', 'itsreality000@gmail.com', '$2y$10$wqs7wlbBuDYBscHwJfvkr.jWngU7mn90D/7n8K39BSuS1YXTrZ8Tm', 'Puspanjali', 'Gurung', NULL, '2025-03-27 23:51:26', 'donor', 1),
(5, 'evaa', 'satrasaya2061@gmail.com', '$2y$10$tqKGTGwawhm/K8h0OMkE4OFRqX5N91.kimPwFLWYEm6lX7pVfWK7q', 'Aamal', 'Gurung', NULL, '2025-03-28 12:55:42', 'donor', 1),
(6, 'admin', 'admin@kindfund.com', '$2y$10$hKl7.RrK0bqhiQQBzrVZ1uXu69Z7GH0alnOE40bNGN9AjAr2jQ7K.', 'Admin', 'User', NULL, '2025-03-28 13:20:38', 'admin', 1),
(8, 'evan', 'me.xabin@gmail.com', '$2y$10$EJdaPnkWyN3aVpz80T.8xO8LAMZbP/Bs3EYABFGs9L3ib7vHP98Ji', 'pusa', 'Grg', NULL, '2025-03-28 17:24:22', 'donor', 1),
(9, 'hari', 'admin@example.com', '$2y$10$kxARHoM.FwahpmwtQ/4B4egtlbCQBfGzwwN1/0e6UNuL4VBhvvkrG', 'santoshi', 'Gurung', NULL, '2025-04-04 11:36:03', 'donor', 0),
(10, 'chintu', 'satrasaya2004@gmail.com', '$2y$10$4Fs8sYD2hQ5bxoLMA/SUY.KdWGPzNUfAWKKl8QWw.KrF/gt5J19.W', 'saphalta', 'Neupue', NULL, '2025-04-05 08:53:45', 'donor', 1),
(11, 'binii', 'khatribinish12@gmail.com', '$2y$10$HzYEJ4LzwAqX1US3iNCSgO8FdOsm1QvyvWeqv9I3n168Qh2U2BqVO', 'Binisha', 'Khatri', NULL, '2025-04-05 11:46:33', 'donor', 1),
(12, 'Elina', 'grgelina2024@gmail.com', '$2y$10$CqTHsCBSKbn.9jRItE2iP.LF8LjnXKoXiyP/aR8sawgytUdrmPsP.', 'Elina', 'Gurung', NULL, '2025-04-08 18:43:53', 'donor', 1),
(14, 'pusa', 'itsreality00@gmail.com', '$2y$10$EbYLLOKWJvu.Jn8tQsPR4eKIzrQeMX7JYWOBMdmqA.IJo2LWdLk2C', 'pusa', '', NULL, '2025-05-07 15:47:44', 'charity_admin', 1);

-- --------------------------------------------------------

--
-- Table structure for table `volunteer_applications`
--

CREATE TABLE `volunteer_applications` (
  `application_id` int(11) NOT NULL,
  `opportunity_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `application_date` datetime DEFAULT current_timestamp(),
  `status` enum('pending','approved','rejected','completed') DEFAULT 'pending',
  `message` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `volunteer_events`
--

CREATE TABLE `volunteer_events` (
  `event_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `location` varchar(255) NOT NULL,
  `event_date` datetime NOT NULL,
  `required_volunteers` int(11) NOT NULL DEFAULT 0,
  `skills_needed` text DEFAULT NULL,
  `contact_email` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL,
  `last_updated` datetime NOT NULL,
  `event_image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `volunteer_events`
--

INSERT INTO `volunteer_events` (`event_id`, `title`, `description`, `location`, `event_date`, `required_volunteers`, `skills_needed`, `contact_email`, `is_active`, `created_at`, `last_updated`, `event_image`) VALUES
(3, 'Stray Dog Rescue', 'Rescuing stray Dogs', 'samakhusi', '2025-05-04 14:12:00', 9, '', '', 0, '2025-04-04 14:13:10', '2025-04-08 19:05:26', ''),
(4, 'Blanket Distribution', 'Distributing Blankets to the people slipping at the street at Bhaktapur', 'Bhaktapur', '2025-04-10 10:09:00', 5, 'good deeds', 'KindFund@gmail.com', 0, '2025-04-08 19:12:14', '2025-04-29 10:05:58', ''),
(6, 'Urban Garden Revival Project', 'Volunteers will gather to revitalize a neglected urban space, turning it into a thriving community garden. The event includes planting fruits, vegetables, and flowers, as well as building raised garden beds and adding benches for the local residents to enjoy.', 'kathmandu nepal', '2025-04-15 10:18:00', 10, 'Gardening, teamwork, DIY, creativity', 'KindFund@gmail.com', 0, '2025-04-08 19:20:48', '2025-04-29 10:06:10', ''),
(7, 'Book Drive for Underprivileged Children', 'Volunteers are invited to collect, sort, and distribute books to children in underprivileged communities. This event promotes literacy and education by giving children access to new reading materials.', 'samakhusi', '2025-05-01 10:30:00', 10, 'Organization, sorting, communication, event planning.', 'KindFund@gmail.com', 1, '2025-04-08 19:25:46', '2025-04-08 19:25:46', '1744119646_books.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `volunteer_opportunities`
--

CREATE TABLE `volunteer_opportunities` (
  `opportunity_id` int(11) NOT NULL,
  `charity_id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `start_date` datetime NOT NULL,
  `end_date` datetime DEFAULT NULL,
  `location` text DEFAULT NULL,
  `skills_required` text DEFAULT NULL,
  `max_volunteers` int(11) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `creation_date` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `volunteer_registrations`
--

CREATE TABLE `volunteer_registrations` (
  `registration_id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `registration_date` datetime NOT NULL,
  `status` enum('pending','approved','rejected','attended','no_show') NOT NULL DEFAULT 'pending',
  `motivation` text DEFAULT NULL,
  `experience` text DEFAULT NULL,
  `special_skills` text DEFAULT NULL,
  `certificate_code` varchar(50) DEFAULT NULL,
  `certificate_date` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `volunteer_registrations`
--

INSERT INTO `volunteer_registrations` (`registration_id`, `event_id`, `user_id`, `registration_date`, `status`, `motivation`, `experience`, `special_skills`, `certificate_code`, `certificate_date`) VALUES
(3, 3, 9, '2025-04-04 14:13:50', 'attended', 'i want to help dogs', 'NO', NULL, 'CERT-C099DED85C', '2025-04-05 12:08:26'),
(4, 4, 12, '2025-04-08 19:26:38', 'attended', 'i want to do do something good for the society', 'no', NULL, 'CERT-AFD67AD924', '2025-04-20 13:04:04'),
(5, 7, 12, '2025-04-20 13:05:09', 'pending', 'i love helping', 'yes', NULL, NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `campaigns`
--
ALTER TABLE `campaigns`
  ADD PRIMARY KEY (`campaign_id`),
  ADD KEY `charity_id` (`charity_id`);

--
-- Indexes for table `campaign_categories`
--
ALTER TABLE `campaign_categories`
  ADD PRIMARY KEY (`campaign_id`,`category_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `charities`
--
ALTER TABLE `charities`
  ADD PRIMARY KEY (`charity_id`),
  ADD KEY `admin_id` (`admin_id`);

--
-- Indexes for table `donations`
--
ALTER TABLE `donations`
  ADD PRIMARY KEY (`donation_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `campaign_id` (`campaign_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `volunteer_applications`
--
ALTER TABLE `volunteer_applications`
  ADD PRIMARY KEY (`application_id`),
  ADD KEY `opportunity_id` (`opportunity_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `volunteer_events`
--
ALTER TABLE `volunteer_events`
  ADD PRIMARY KEY (`event_id`);

--
-- Indexes for table `volunteer_opportunities`
--
ALTER TABLE `volunteer_opportunities`
  ADD PRIMARY KEY (`opportunity_id`),
  ADD KEY `charity_id` (`charity_id`);

--
-- Indexes for table `volunteer_registrations`
--
ALTER TABLE `volunteer_registrations`
  ADD PRIMARY KEY (`registration_id`),
  ADD KEY `event_id` (`event_id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `campaigns`
--
ALTER TABLE `campaigns`
  MODIFY `campaign_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `charities`
--
ALTER TABLE `charities`
  MODIFY `charity_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `donations`
--
ALTER TABLE `donations`
  MODIFY `donation_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `volunteer_applications`
--
ALTER TABLE `volunteer_applications`
  MODIFY `application_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `volunteer_events`
--
ALTER TABLE `volunteer_events`
  MODIFY `event_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `volunteer_opportunities`
--
ALTER TABLE `volunteer_opportunities`
  MODIFY `opportunity_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `volunteer_registrations`
--
ALTER TABLE `volunteer_registrations`
  MODIFY `registration_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `campaigns`
--
ALTER TABLE `campaigns`
  ADD CONSTRAINT `campaigns_ibfk_1` FOREIGN KEY (`charity_id`) REFERENCES `charities` (`charity_id`) ON DELETE CASCADE;

--
-- Constraints for table `campaign_categories`
--
ALTER TABLE `campaign_categories`
  ADD CONSTRAINT `campaign_categories_ibfk_1` FOREIGN KEY (`campaign_id`) REFERENCES `campaigns` (`campaign_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `campaign_categories_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`) ON DELETE CASCADE;

--
-- Constraints for table `charities`
--
ALTER TABLE `charities`
  ADD CONSTRAINT `charities_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL;

--
-- Constraints for table `donations`
--
ALTER TABLE `donations`
  ADD CONSTRAINT `donations_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `donations_ibfk_2` FOREIGN KEY (`campaign_id`) REFERENCES `campaigns` (`campaign_id`) ON DELETE CASCADE;

--
-- Constraints for table `volunteer_applications`
--
ALTER TABLE `volunteer_applications`
  ADD CONSTRAINT `volunteer_applications_ibfk_1` FOREIGN KEY (`opportunity_id`) REFERENCES `volunteer_opportunities` (`opportunity_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `volunteer_applications_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `volunteer_opportunities`
--
ALTER TABLE `volunteer_opportunities`
  ADD CONSTRAINT `volunteer_opportunities_ibfk_1` FOREIGN KEY (`charity_id`) REFERENCES `charities` (`charity_id`) ON DELETE CASCADE;

--
-- Constraints for table `volunteer_registrations`
--
ALTER TABLE `volunteer_registrations`
  ADD CONSTRAINT `volunteer_registrations_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `volunteer_events` (`event_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `volunteer_registrations_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
