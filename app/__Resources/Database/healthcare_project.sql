-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 02, 2024 at 07:20 AM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `healthcare_project`
--

-- --------------------------------------------------------

--
-- Table structure for table `cities`
--

CREATE TABLE `cities` (
  `city_id` int(11) NOT NULL,
  `state_id` int(11) NOT NULL,
  `city_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cities`
--

INSERT INTO `cities` (`city_id`, `state_id`, `city_name`) VALUES
(1, 14, 'Mumbai'),
(2, 14, 'Pune'),
(3, 14, 'Nagpur'),
(4, 14, 'Nashik'),
(5, 14, 'Thane'),
(6, 11, 'Bangalore'),
(7, 11, 'Mysore'),
(8, 11, 'Hubli'),
(9, 11, 'Mangalore'),
(10, 11, 'Belgaum'),
(11, 24, 'Chennai'),
(12, 24, 'Coimbatore'),
(13, 24, 'Madurai'),
(14, 24, 'Trichy'),
(15, 24, 'Salem'),
(16, 21, 'Jaipur'),
(17, 21, 'Udaipur'),
(18, 21, 'Jodhpur'),
(19, 21, 'Kota'),
(20, 21, 'Ajmer'),
(21, 14, 'Aurangabad'),
(22, 14, 'Solapur'),
(23, 14, 'Amravati'),
(24, 14, 'Kolhapur'),
(25, 14, 'Nanded'),
(26, 14, 'Sangli'),
(27, 14, 'Jalgaon'),
(28, 14, 'Akola'),
(29, 14, 'Latur'),
(30, 14, 'Dhule'),
(31, 14, 'Ahmednagar'),
(32, 14, 'Chandrapur'),
(33, 14, 'Parbhani'),
(34, 14, 'Ichalkaranji'),
(35, 14, 'Jalna');

-- --------------------------------------------------------

--
-- Table structure for table `countries`
--

CREATE TABLE `countries` (
  `country_id` int(11) NOT NULL,
  `country_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `countries`
--

INSERT INTO `countries` (`country_id`, `country_name`) VALUES
(1, 'India');

-- --------------------------------------------------------

--
-- Table structure for table `doctors`
--

CREATE TABLE `doctors` (
  `doctor_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `mobile_number` varchar(15) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `plan_id` int(11) DEFAULT NULL,
  `qualification` varchar(255) DEFAULT NULL,
  `referred_by` varchar(255) DEFAULT NULL,
  `bank_name` varchar(255) DEFAULT NULL,
  `account_no` varchar(20) DEFAULT NULL,
  `ifsc_code` varchar(20) DEFAULT NULL,
  `aadhar_no` varchar(20) DEFAULT NULL,
  `aadhar_photo` varchar(255) DEFAULT NULL,
  `pan_photo` varchar(255) DEFAULT NULL,
  `doctor_photo` varchar(255) DEFAULT NULL,
  `registration_certificate` varchar(255) DEFAULT NULL,
  `degree_cphoto` varchar(255) DEFAULT NULL,
  `qualification_certificate` varchar(255) DEFAULT NULL,
  `cancelled_cheque` varchar(255) DEFAULT NULL,
  `city_id` int(11) DEFAULT NULL,
  `state_id` int(11) DEFAULT NULL,
  `country_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `family_members`
--

CREATE TABLE `family_members` (
  `family_member_id` int(11) NOT NULL,
  `member_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `relation` varchar(255) NOT NULL,
  `aadhar_no` varchar(20) NOT NULL,
  `aadhar_photo` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `family_members`
--

INSERT INTO `family_members` (`family_member_id`, `member_id`, `name`, `relation`, `aadhar_no`, `aadhar_photo`, `created_at`, `updated_at`) VALUES
(37, 107, 'Suhas Pawar', 'Brother', '123456789012', '1704106283_bg_login.jpg', '2024-01-01 10:51:23', '2024-01-01 10:51:23'),
(38, 107, 'Suhas Pawar', 'Member Relation ', '123456789012', '1704106295_bg_login.jpg', '2024-01-01 10:51:35', '2024-01-01 10:51:35'),
(39, 107, 'Suhas Pawar', 'Member Relation ', '123456789012', '1704176174_bg_login.jpg', '2024-01-02 06:16:14', '2024-01-02 06:16:14');

-- --------------------------------------------------------

--
-- Table structure for table `health_managers`
--

CREATE TABLE `health_managers` (
  `manager_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `mobile_number` varchar(15) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `plan_id` int(11) DEFAULT NULL,
  `qualification` varchar(255) DEFAULT NULL,
  `referred_by` varchar(255) DEFAULT NULL,
  `bank_name` varchar(255) DEFAULT NULL,
  `account_no` varchar(20) DEFAULT NULL,
  `ifsc_code` varchar(20) DEFAULT NULL,
  `aadhar_no` varchar(20) DEFAULT NULL,
  `pan_no` varchar(20) DEFAULT NULL,
  `aadhar_photo` varchar(255) DEFAULT NULL,
  `pan_photo` varchar(255) DEFAULT NULL,
  `manager_photo` varchar(255) DEFAULT NULL,
  `qualification_certificate` varchar(255) DEFAULT NULL,
  `cancelled_cheque` varchar(255) DEFAULT NULL,
  `city_id` int(11) DEFAULT NULL,
  `state_id` int(11) DEFAULT NULL,
  `country_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `health_managers`
--

INSERT INTO `health_managers` (`manager_id`, `user_id`, `name`, `mobile_number`, `address`, `plan_id`, `qualification`, `referred_by`, `bank_name`, `account_no`, `ifsc_code`, `aadhar_no`, `pan_no`, `aadhar_photo`, `pan_photo`, `manager_photo`, `qualification_certificate`, `cancelled_cheque`, `city_id`, `state_id`, `country_id`) VALUES
(14, 108, 'Fayaz khan ', '8237175508', '', NULL, 'BCS computer science ', 'pratik deshmukh ', 'UNION BANK OF INDIA', '50008894981891', 'UNB056', '651651651561', 'CULPK6870D', '1695381542_aadhar.png', '1695381542_Suraj pan.jpg', '1695381542_1C8A0236.png', '1695381542_Nextverse - Logo (1).png', '1695381542_maxresdefault.jpg', 21, 14, 1),
(15, 110, 'rk khan', '8237175508', 'kranti chowk aurangabad\\r\\nNear samta nagar police station', NULL, 'BA', 'Fayaz khan', 'HDFC Bank', '123456789000', 'AXIS056', '651651651561', 'CULPK6870D', '1695474705_aadhar.png', '1695474705_Suraj pan.jpg', '1695474705_web pic - 1.png', '1695474705_2022-12-28.jpg', '1695474705_maxresdefault.jpg', 21, 14, 1);

-- --------------------------------------------------------

--
-- Table structure for table `hospitals`
--

CREATE TABLE `hospitals` (
  `hospital_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `primary_contact_no` varchar(15) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `brief_about_hospital` text DEFAULT NULL,
  `speciality` varchar(255) DEFAULT NULL,
  `special_achievement` text DEFAULT NULL,
  `bank_name` varchar(255) DEFAULT NULL,
  `account_no` varchar(20) DEFAULT NULL,
  `ifsc_code` varchar(20) DEFAULT NULL,
  `aadhar_no` varchar(20) DEFAULT NULL,
  `pan_no` varchar(20) DEFAULT NULL,
  `registration_certificate_no` varchar(255) DEFAULT NULL,
  `gst_no` varchar(20) DEFAULT NULL,
  `aadhar_photo` varchar(255) DEFAULT NULL,
  `pan_photo` varchar(255) DEFAULT NULL,
  `hospital_profile_photo` varchar(255) DEFAULT NULL,
  `registration_certificate` varchar(255) DEFAULT NULL,
  `gst_certificate` varchar(255) DEFAULT NULL,
  `cancelled_cheque` varchar(255) DEFAULT NULL,
  `city_id` int(11) DEFAULT NULL,
  `state_id` int(11) DEFAULT NULL,
  `country_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `hospital_contacts`
--

CREATE TABLE `hospital_contacts` (
  `contact_id` int(11) NOT NULL,
  `hospital_id` int(11) DEFAULT NULL,
  `level` enum('Primary','Secondary','Tertiary') DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `designation` varchar(255) DEFAULT NULL,
  `contact_no` varchar(15) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `hospital_doctors`
--

CREATE TABLE `hospital_doctors` (
  `doctor_id` int(11) NOT NULL,
  `hospital_id` int(11) DEFAULT NULL,
  `doctor_name` varchar(255) DEFAULT NULL,
  `doctor_specialty` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `members`
--

CREATE TABLE `members` (
  `member_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `manager_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `mobile_number` varchar(15) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `pincode` varchar(255) DEFAULT NULL,
  `area` varchar(255) DEFAULT NULL,
  `plan_id` int(11) DEFAULT NULL,
  `medical_history` text DEFAULT NULL,
  `hospital_name` varchar(255) DEFAULT NULL,
  `hospital_contact` varchar(15) DEFAULT NULL,
  `physician_name` varchar(255) DEFAULT NULL,
  `physician_contact` varchar(15) DEFAULT NULL,
  `aadhar_no` varchar(20) DEFAULT NULL,
  `pan_no` varchar(20) DEFAULT NULL,
  `aadhar_photo` varchar(255) DEFAULT NULL,
  `pan_photo` varchar(255) DEFAULT NULL,
  `member_photo` varchar(255) DEFAULT NULL,
  `city_id` int(11) DEFAULT NULL,
  `state_id` int(11) DEFAULT NULL,
  `country_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `members`
--

INSERT INTO `members` (`member_id`, `user_id`, `manager_id`, `name`, `mobile_number`, `address`, `pincode`, `area`, `plan_id`, `medical_history`, `hospital_name`, `hospital_contact`, `physician_name`, `physician_contact`, `aadhar_no`, `pan_no`, `aadhar_photo`, `pan_photo`, `member_photo`, `city_id`, `state_id`, `country_id`) VALUES
(107, 129, 15, '8237175508', '8237175508', '', '431001', 'Rahim nagar line no 7 near Darbar hotl Azad chowk aurangabad', 1, 'Don\\\'t Know', 'Shaikh Muzzamil', '8237175508', 'Shaikh Muzzamil', '9403030164', '651651651561', 'CULPK6870D', '1700819929_fab-art-2.jpg', '1700819929_fab-art-2.jpg', '1700819929_fab-art-2.jpg', 21, 14, 1);

-- --------------------------------------------------------

--
-- Table structure for table `partners`
--

CREATE TABLE `partners` (
  `partner_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `associate_partner` varchar(255) DEFAULT NULL,
  `organization_name` varchar(255) DEFAULT NULL,
  `mobile_number` varchar(15) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `speciality` varchar(255) DEFAULT NULL,
  `special_achievement` text DEFAULT NULL,
  `brief_about_organization` text DEFAULT NULL,
  `bank_name` varchar(255) DEFAULT NULL,
  `account_no` varchar(20) DEFAULT NULL,
  `ifsc_code` varchar(20) DEFAULT NULL,
  `aadhar_no` varchar(20) DEFAULT NULL,
  `pan_no` varchar(20) DEFAULT NULL,
  `registration_certificate_no` varchar(255) DEFAULT NULL,
  `gst_no` varchar(20) DEFAULT NULL,
  `aadhar_photo` varchar(255) DEFAULT NULL,
  `pan_photo` varchar(255) DEFAULT NULL,
  `partner_profile_photo` varchar(255) DEFAULT NULL,
  `registration_certificate` varchar(255) DEFAULT NULL,
  `gst_certificate` varchar(255) DEFAULT NULL,
  `special_achievements` text DEFAULT NULL,
  `cancelled_cheque` varchar(255) DEFAULT NULL,
  `city_id` int(11) DEFAULT NULL,
  `state_id` int(11) DEFAULT NULL,
  `country_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `plans`
--

CREATE TABLE `plans` (
  `plan_id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `validity_in_days` int(11) DEFAULT NULL,
  `services` text DEFAULT NULL,
  `members_limit` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `plans`
--

INSERT INTO `plans` (`plan_id`, `name`, `description`, `price`, `validity_in_days`, `services`, `members_limit`) VALUES
(1, 'Plan 1', 'Description for Plan 1', '19.99', 30, 'Service 1, Service 2', 5),
(2, 'Plan 2', 'Description for Plan 2', '29.99', 60, 'Service 1, Service 3', 10),
(3, 'Plan 3', 'Description for Plan 3', '39.99', 90, 'Service 2, Service 3', 2);

-- --------------------------------------------------------

--
-- Table structure for table `service_requests`
--

CREATE TABLE `service_requests` (
  `request_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `request_type` enum('Self','Doctor','Hospital','Partner') DEFAULT NULL,
  `attachment` varchar(255) DEFAULT NULL,
  `status` enum('Pending','In Progress','Completed') DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `states`
--

CREATE TABLE `states` (
  `state_id` int(11) NOT NULL,
  `country_id` int(11) NOT NULL,
  `state_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `states`
--

INSERT INTO `states` (`state_id`, `country_id`, `state_name`) VALUES
(1, 1, 'Andhra Pradesh'),
(2, 1, 'Arunachal Pradesh'),
(3, 1, 'Assam'),
(4, 1, 'Bihar'),
(5, 1, 'Chhattisgarh'),
(6, 1, 'Goa'),
(7, 1, 'Gujarat'),
(8, 1, 'Haryana'),
(9, 1, 'Himachal Pradesh'),
(10, 1, 'Jharkhand'),
(11, 1, 'Karnataka'),
(12, 1, 'Kerala'),
(13, 1, 'Madhya Pradesh'),
(14, 1, 'Maharashtra'),
(15, 1, 'Manipur'),
(16, 1, 'Meghalaya'),
(17, 1, 'Mizoram'),
(18, 1, 'Nagaland'),
(19, 1, 'Odisha'),
(20, 1, 'Punjab'),
(21, 1, 'Rajasthan'),
(22, 1, 'Sikkim'),
(23, 1, 'Tamil Nadu'),
(24, 1, 'Telangana'),
(25, 1, 'Tripura'),
(26, 1, 'Uttar Pradesh'),
(27, 1, 'Uttarakhand'),
(28, 1, 'West Bengal');

-- --------------------------------------------------------

--
-- Table structure for table `subscriptions`
--

CREATE TABLE `subscriptions` (
  `subscription_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `plan_id` int(11) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `expiry_date` date DEFAULT NULL,
  `status` enum('Active','Inactive') DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `user_type` enum('Member','HealthManager','Doctor','Hospital','Partner','Admin') DEFAULT NULL,
  `status` enum('Active','Inactive','Pending') DEFAULT 'Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `reset_token` varchar(255) DEFAULT NULL,
  `auth_token` varchar(255) DEFAULT NULL,
  `reset_token_expiration` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `email`, `password`, `user_type`, `status`, `created_at`, `updated_at`, `reset_token`, `auth_token`, `reset_token_expiration`) VALUES
(55, 'fayazkhan8237@gmail.com', '$2y$10$iEeAUfmiwEb59.PwrgGjyOSELoZdKK3TD8.3py/VQR5Bg/hFmbYRa', 'Admin', 'Active', '2023-09-09 12:46:46', '2024-01-01 12:45:07', NULL, '0e42bf8b1f205b562f225db51700d40829f2cf4adf1a9d15371563e0758f540c', NULL),
(82, 'fayazkhan022@gmail.com', '$2y$10$t82waPCqPX1ZVkBVihK3i.Mpfgz8ZXYlP1lMCbgP0vRFVyRTxnHQG', 'HealthManager', 'Active', '2023-09-20 13:29:00', '2023-09-20 13:29:00', NULL, NULL, NULL),
(83, 'fayazkan5022@gmail.com', '$2y$10$1qanUHiL7gUUd5WNzmyPtOwsNi0WtyIJp5s/bdQGWQTvEYir0Gw7C', 'HealthManager', 'Active', '2023-09-20 13:30:17', '2023-09-20 13:30:17', NULL, NULL, NULL),
(84, 'muzzamil@gmail.com', '$2y$10$6Z6ljKnW68Z/PWfO49G0POz2dXj3iVEsa6IM1DjVNmobbrswbkB6O', 'HealthManager', 'Active', '2023-09-20 13:33:41', '2023-09-20 13:33:41', NULL, NULL, NULL),
(108, 'fayazkhan7620@gmail.com', '$2y$10$Rjj0IH6.CW2Z5NTkWr.oYui.dTVXnN1V1VzmXJXEB2klYh7v/fjU2', 'HealthManager', 'Active', '2023-09-22 11:19:02', '2023-09-22 11:19:02', NULL, NULL, NULL),
(110, 'rk123@gmail.com', '$2y$10$QNcQzzSzyTm0ab4pypm3oO0EhDKXMQIX20xNf9vobUTmv3bzaebPG', 'HealthManager', 'Active', '2023-09-23 13:11:45', '2024-01-01 12:15:14', NULL, NULL, NULL),
(129, 'fayazkhan5022@gmail.com', '$2y$10$NYSQImJECKV8jscdr8tjkeoAwf02Xvn9df02gHWHTAUZgr08Z4ge.', 'Member', 'Active', '2023-11-24 09:58:49', '2024-01-02 06:13:14', NULL, NULL, NULL),
(130, 'doctor@example.com', '$2y$10$iEeAUfmiwEb59.PwrgGjyOSELoZdKK3TD8.3py/VQR5Bg/hFmbYRa', 'Doctor', 'Active', '2023-12-04 07:39:10', '2023-12-23 12:15:44', NULL, NULL, NULL),
(131, 'hospital@example.com', '$2y$10$iEeAUfmiwEb59.PwrgGjyOSELoZdKK3TD8.3py/VQR5Bg/hFmbYRa', 'Hospital', 'Active', '2023-12-04 07:39:10', '2024-01-01 12:37:28', NULL, NULL, NULL),
(132, 'partner@example.com', '$2y$10$iEeAUfmiwEb59.PwrgGjyOSELoZdKK3TD8.3py/VQR5Bg/hFmbYRa', 'Partner', 'Active', '2023-12-04 07:39:10', '2024-01-01 12:44:58', NULL, NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cities`
--
ALTER TABLE `cities`
  ADD PRIMARY KEY (`city_id`),
  ADD KEY `state_id` (`state_id`);

--
-- Indexes for table `countries`
--
ALTER TABLE `countries`
  ADD PRIMARY KEY (`country_id`);

--
-- Indexes for table `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`doctor_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `plan_id` (`plan_id`),
  ADD KEY `fk_doctors_city` (`city_id`),
  ADD KEY `fk_doctors_state` (`state_id`),
  ADD KEY `fk_doctors_country` (`country_id`);

--
-- Indexes for table `family_members`
--
ALTER TABLE `family_members`
  ADD PRIMARY KEY (`family_member_id`),
  ADD KEY `member_id` (`member_id`);

--
-- Indexes for table `health_managers`
--
ALTER TABLE `health_managers`
  ADD PRIMARY KEY (`manager_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `plan_id` (`plan_id`),
  ADD KEY `fk_health_managers_city` (`city_id`),
  ADD KEY `fk_health_managers_state` (`state_id`),
  ADD KEY `fk_health_managers_country` (`country_id`);

--
-- Indexes for table `hospitals`
--
ALTER TABLE `hospitals`
  ADD PRIMARY KEY (`hospital_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `fk_hospitals_city` (`city_id`),
  ADD KEY `fk_hospitals_state` (`state_id`),
  ADD KEY `fk_hospitals_country` (`country_id`);

--
-- Indexes for table `hospital_contacts`
--
ALTER TABLE `hospital_contacts`
  ADD PRIMARY KEY (`contact_id`),
  ADD KEY `hospital_id` (`hospital_id`);

--
-- Indexes for table `hospital_doctors`
--
ALTER TABLE `hospital_doctors`
  ADD PRIMARY KEY (`doctor_id`),
  ADD KEY `hospital_id` (`hospital_id`);

--
-- Indexes for table `members`
--
ALTER TABLE `members`
  ADD PRIMARY KEY (`member_id`),
  ADD KEY `plan_id` (`plan_id`),
  ADD KEY `fk_members_city` (`city_id`),
  ADD KEY `fk_members_state` (`state_id`),
  ADD KEY `fk_members_country` (`country_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `partners`
--
ALTER TABLE `partners`
  ADD PRIMARY KEY (`partner_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `fk_partners_city` (`city_id`),
  ADD KEY `fk_partners_state` (`state_id`),
  ADD KEY `fk_partners_country` (`country_id`);

--
-- Indexes for table `plans`
--
ALTER TABLE `plans`
  ADD PRIMARY KEY (`plan_id`);

--
-- Indexes for table `service_requests`
--
ALTER TABLE `service_requests`
  ADD PRIMARY KEY (`request_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `states`
--
ALTER TABLE `states`
  ADD PRIMARY KEY (`state_id`),
  ADD KEY `country_id` (`country_id`);

--
-- Indexes for table `subscriptions`
--
ALTER TABLE `subscriptions`
  ADD PRIMARY KEY (`subscription_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `plan_id` (`plan_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cities`
--
ALTER TABLE `cities`
  MODIFY `city_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `countries`
--
ALTER TABLE `countries`
  MODIFY `country_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `doctors`
--
ALTER TABLE `doctors`
  MODIFY `doctor_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `family_members`
--
ALTER TABLE `family_members`
  MODIFY `family_member_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `health_managers`
--
ALTER TABLE `health_managers`
  MODIFY `manager_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `hospitals`
--
ALTER TABLE `hospitals`
  MODIFY `hospital_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `hospital_contacts`
--
ALTER TABLE `hospital_contacts`
  MODIFY `contact_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `hospital_doctors`
--
ALTER TABLE `hospital_doctors`
  MODIFY `doctor_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `members`
--
ALTER TABLE `members`
  MODIFY `member_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=108;

--
-- AUTO_INCREMENT for table `partners`
--
ALTER TABLE `partners`
  MODIFY `partner_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `plans`
--
ALTER TABLE `plans`
  MODIFY `plan_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `service_requests`
--
ALTER TABLE `service_requests`
  MODIFY `request_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `states`
--
ALTER TABLE `states`
  MODIFY `state_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `subscriptions`
--
ALTER TABLE `subscriptions`
  MODIFY `subscription_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=133;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cities`
--
ALTER TABLE `cities`
  ADD CONSTRAINT `cities_ibfk_1` FOREIGN KEY (`state_id`) REFERENCES `states` (`state_id`);

--
-- Constraints for table `doctors`
--
ALTER TABLE `doctors`
  ADD CONSTRAINT `doctors_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `doctors_ibfk_2` FOREIGN KEY (`plan_id`) REFERENCES `plans` (`plan_id`),
  ADD CONSTRAINT `fk_doctors_city` FOREIGN KEY (`city_id`) REFERENCES `cities` (`city_id`),
  ADD CONSTRAINT `fk_doctors_country` FOREIGN KEY (`country_id`) REFERENCES `countries` (`country_id`),
  ADD CONSTRAINT `fk_doctors_state` FOREIGN KEY (`state_id`) REFERENCES `states` (`state_id`);

--
-- Constraints for table `family_members`
--
ALTER TABLE `family_members`
  ADD CONSTRAINT `family_members_ibfk_1` FOREIGN KEY (`member_id`) REFERENCES `members` (`member_id`) ON DELETE CASCADE;

--
-- Constraints for table `health_managers`
--
ALTER TABLE `health_managers`
  ADD CONSTRAINT `fk_health_managers_city` FOREIGN KEY (`city_id`) REFERENCES `cities` (`city_id`),
  ADD CONSTRAINT `fk_health_managers_country` FOREIGN KEY (`country_id`) REFERENCES `countries` (`country_id`),
  ADD CONSTRAINT `fk_health_managers_state` FOREIGN KEY (`state_id`) REFERENCES `states` (`state_id`),
  ADD CONSTRAINT `health_managers_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `health_managers_ibfk_2` FOREIGN KEY (`plan_id`) REFERENCES `plans` (`plan_id`);

--
-- Constraints for table `hospitals`
--
ALTER TABLE `hospitals`
  ADD CONSTRAINT `fk_hospitals_city` FOREIGN KEY (`city_id`) REFERENCES `cities` (`city_id`),
  ADD CONSTRAINT `fk_hospitals_country` FOREIGN KEY (`country_id`) REFERENCES `countries` (`country_id`),
  ADD CONSTRAINT `fk_hospitals_state` FOREIGN KEY (`state_id`) REFERENCES `states` (`state_id`),
  ADD CONSTRAINT `hospitals_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `hospital_contacts`
--
ALTER TABLE `hospital_contacts`
  ADD CONSTRAINT `hospital_contacts_ibfk_1` FOREIGN KEY (`hospital_id`) REFERENCES `hospitals` (`hospital_id`);

--
-- Constraints for table `hospital_doctors`
--
ALTER TABLE `hospital_doctors`
  ADD CONSTRAINT `hospital_doctors_ibfk_1` FOREIGN KEY (`hospital_id`) REFERENCES `hospitals` (`hospital_id`);

--
-- Constraints for table `members`
--
ALTER TABLE `members`
  ADD CONSTRAINT `fk_members_city` FOREIGN KEY (`city_id`) REFERENCES `cities` (`city_id`),
  ADD CONSTRAINT `fk_members_country` FOREIGN KEY (`country_id`) REFERENCES `countries` (`country_id`),
  ADD CONSTRAINT `fk_members_state` FOREIGN KEY (`state_id`) REFERENCES `states` (`state_id`),
  ADD CONSTRAINT `members_ibfk_2` FOREIGN KEY (`plan_id`) REFERENCES `plans` (`plan_id`),
  ADD CONSTRAINT `members_ibfk_3` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `partners`
--
ALTER TABLE `partners`
  ADD CONSTRAINT `fk_partners_city` FOREIGN KEY (`city_id`) REFERENCES `cities` (`city_id`),
  ADD CONSTRAINT `fk_partners_country` FOREIGN KEY (`country_id`) REFERENCES `countries` (`country_id`),
  ADD CONSTRAINT `fk_partners_state` FOREIGN KEY (`state_id`) REFERENCES `states` (`state_id`),
  ADD CONSTRAINT `partners_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `service_requests`
--
ALTER TABLE `service_requests`
  ADD CONSTRAINT `service_requests_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `states`
--
ALTER TABLE `states`
  ADD CONSTRAINT `states_ibfk_1` FOREIGN KEY (`country_id`) REFERENCES `countries` (`country_id`);

--
-- Constraints for table `subscriptions`
--
ALTER TABLE `subscriptions`
  ADD CONSTRAINT `subscriptions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `subscriptions_ibfk_2` FOREIGN KEY (`plan_id`) REFERENCES `plans` (`plan_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
