-- phpMyAdmin SQL Dump
-- version 4.8.5
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 26, 2025 at 08:11 PM
-- Server version: 10.1.38-MariaDB
-- PHP Version: 7.3.2

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `blood_donation5`
--

-- --------------------------------------------------------

--
-- Table structure for table `accepted_request`
--

CREATE TABLE `accepted_request` (
  `accepted_request_id` int(11) NOT NULL,
  `request_id` int(11) NOT NULL,
  `donor_id` int(11) NOT NULL,
  `status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `accepted_request`
--

INSERT INTO `accepted_request` (`accepted_request_id`, `request_id`, `donor_id`, `status`) VALUES
(2, 2, 1, 1),
(3, 4, 1, 1),
(4, 5, 1, 1),
(5, 5, 1, 1),
(9, 5, 2, 1),
(10, 6, 2, 1),
(11, 7, 3, 1),
(12, 2, 4, 1);

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `admin_id` int(11) NOT NULL,
  `admin_fname` varchar(100) NOT NULL,
  `admin_lname` varchar(100) NOT NULL,
  `admin_email` varchar(100) NOT NULL,
  `admin_password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`admin_id`, `admin_fname`, `admin_lname`, `admin_email`, `admin_password`) VALUES
(1, 'Bala', 'Tanko', 'bala@gmail.com', '12345'),
(2, 'Bala', 'Tanko', 'bala@gmail.com', '12345');

-- --------------------------------------------------------

--
-- Table structure for table `blood_bag`
--

CREATE TABLE `blood_bag` (
  `bag_id` int(11) NOT NULL,
  `blood_type` varchar(10) NOT NULL,
  `donor_fullname` varchar(100) NOT NULL,
  `volume` int(11) NOT NULL,
  `collection_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `blood_bag`
--

INSERT INTO `blood_bag` (`bag_id`, `blood_type`, `donor_fullname`, `volume`, `collection_date`) VALUES
(5, 'A+', 'Bala Tanko', 200, '2025-03-22 23:35:45'),
(6, 'A+', 'Bala Tanko', 200, '2025-03-22 23:35:45'),
(7, 'A+', 'Bala Tanko', 200, '2025-03-22 23:35:45'),
(8, 'A+', 'Bala Tanko', 150, '2025-03-22 23:38:53'),
(9, 'A+', 'Bala Tanko', 150, '2025-03-22 23:38:53'),
(10, 'A+', 'Bala Tanko', 250, '2025-03-23 00:16:40'),
(17, 'O-', 'Ali Boko', 150, '2025-03-23 13:16:30'),
(19, 'A-', 'Tunji Bala', 150, '2025-03-23 13:17:39'),
(20, 'A-', 'Tunji Bala', 150, '2025-03-23 13:17:39'),
(21, 'A-', 'Tunji Bala', 150, '2025-03-23 13:17:39'),
(26, 'O+', 'Abbas Hassan', 150, '2025-03-25 14:32:45'),
(27, 'O+', 'Abbas Hassan', 150, '2025-03-25 14:32:45');

-- --------------------------------------------------------

--
-- Table structure for table `donation`
--

CREATE TABLE `donation` (
  `donation_id` int(11) NOT NULL,
  `donor_id` int(11) NOT NULL,
  `quantity` decimal(10,0) NOT NULL,
  `status` int(11) NOT NULL,
  `blood_type` varchar(10) NOT NULL,
  `location` varchar(100) NOT NULL,
  `lab_assistant` varchar(255) NOT NULL,
  `donation_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `request_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `donation`
--

INSERT INTO `donation` (`donation_id`, `donor_id`, `quantity`, `status`, `blood_type`, `location`, `lab_assistant`, `donation_date`, `request_id`) VALUES
(2, 1, '350', 1, 'O+', 'Kano Central', '', '2025-01-30 11:27:33', 2),
(3, 1, '350', 1, 'A+', 'Kano Central', '', '2025-02-21 20:39:13', 5),
(4, 1, '350', 1, 'A+', 'Kano Central', '', '2025-03-21 15:31:17', 5),
(7, 2, '350', 1, 'A+', '', '', '2025-03-22 11:06:58', 6),
(11, 1, '500', 1, 'A+', '', 'Aminu Yau', '2025-03-23 00:16:40', 4),
(12, 3, '400', 1, 'O+', '', 'Tukur Aliyu', '2025-03-23 13:37:00', 7),
(13, 4, '300', 1, 'O+', '', 'Aisha Mainoma', '2025-03-25 14:32:45', 2);

-- --------------------------------------------------------

--
-- Table structure for table `donor`
--

CREATE TABLE `donor` (
  `donor_id` int(11) NOT NULL,
  `firstname` varchar(100) NOT NULL,
  `lastname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `gender` varchar(10) NOT NULL,
  `blood_type` varchar(100) NOT NULL,
  `phone_number` varchar(20) NOT NULL,
  `available` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `location` varchar(255) NOT NULL,
  `dob` date NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `donor`
--

INSERT INTO `donor` (`donor_id`, `firstname`, `lastname`, `email`, `gender`, `blood_type`, `phone_number`, `available`, `username`, `location`, `dob`, `password`) VALUES
(1, 'Bala', 'Tanko', 'bala@gmail.com', 'Male', 'A+', '090876543234', 1, 'balatanko', 'Kano Central', '2006-07-20', '1234'),
(2, 'Muhammad', 'Yusuf', 'myusuf@gmail.com', 'Male', 'A+', '09087654322', 1, 'myusuf', 'Kano Central', '2003-07-30', '1234'),
(3, 'Rabiu', 'Walid', 'rabwalid@gmail.com', 'Male', 'O+', '080876534567', 1, 'rabwalid', '', '2006-03-02', '1234'),
(4, 'Abbas', 'Hassan', 'hassan@gmail.com', 'Male', 'O+', '09098765432345', 1, 'abbhassan', '', '2006-03-09', '1234');

-- --------------------------------------------------------

--
-- Table structure for table `inventory`
--

CREATE TABLE `inventory` (
  `inventory_id` int(11) NOT NULL,
  `blood_type` varchar(10) NOT NULL,
  `available_quantity` int(11) NOT NULL,
  `date_updated` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `inventory`
--

INSERT INTO `inventory` (`inventory_id`, `blood_type`, `available_quantity`, `date_updated`) VALUES
(15, 'O+', 300, '2025-01-29 23:00:32'),
(16, 'O-', 150, '2025-01-29 23:00:43'),
(17, 'A+', 2050, '2025-01-29 23:08:43'),
(18, 'A-', 550, '2025-01-29 23:08:46'),
(19, 'B+', 350, '2025-01-29 23:09:48'),
(20, 'B-', 0, '2025-01-29 23:09:48'),
(23, 'AB+', 0, '2025-01-29 23:10:56'),
(24, 'AB-', 0, '2025-01-29 23:11:04');

-- --------------------------------------------------------

--
-- Table structure for table `lab_assistant`
--

CREATE TABLE `lab_assistant` (
  `assistant_id` int(11) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `lab_assistant`
--

INSERT INTO `lab_assistant` (`assistant_id`, `fullname`, `email`) VALUES
(5, 'Jibril Yusuf', 'jyusuf@gmail.com'),
(6, 'Tukur Aliyu', 'tukurali@gmail.com'),
(7, 'Aisha Mainoma', 'aishamainoma@gmail.com'),
(8, 'Aminu Yau', 'aminuyau@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `offline_donation`
--

CREATE TABLE `offline_donation` (
  `donation_id` int(11) NOT NULL,
  `donor_fullname` varchar(255) NOT NULL,
  `phone_number` varchar(20) NOT NULL,
  `blood_type` varchar(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `lab_assistant` varchar(255) NOT NULL,
  `donation_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `offline_donation`
--

INSERT INTO `offline_donation` (`donation_id`, `donor_fullname`, `phone_number`, `blood_type`, `quantity`, `lab_assistant`, `donation_date`) VALUES
(7, 'Bala Idris', '09098765434', 'B+', 350, 'Aminu Yau', '2025-03-21 22:32:34'),
(8, 'Bala Tanko', '09076876549', 'O+', 500, 'Tukur Aliyu', '2025-03-22 15:32:43'),
(12, 'Ali Boko', '09076876549', 'O-', 300, 'Tukur Aliyu', '2025-03-23 13:16:30'),
(13, 'Tunji Bala', '080876534567', 'A-', 450, 'Aisha Mainoma', '2025-03-23 13:17:39'),
(14, 'Saratu Yusuf', '09076876549', 'O+', 300, 'Tukur Aliyu', '2025-03-24 13:51:30');

-- --------------------------------------------------------

--
-- Table structure for table `rcpblood_request`
--

CREATE TABLE `rcpblood_request` (
  `rblood_request_id` int(11) NOT NULL,
  `recip_id` int(11) NOT NULL,
  `blood_type` varchar(10) NOT NULL,
  `actual_name` varchar(100) NOT NULL,
  `gender` varchar(10) NOT NULL,
  `hospital_name` varchar(100) NOT NULL,
  `quantity` int(11) NOT NULL,
  `urgency_level` varchar(20) NOT NULL,
  `contact_number` varchar(20) NOT NULL,
  `status` varchar(20) NOT NULL,
  `blood_release_state` varchar(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `rcpblood_request`
--

INSERT INTO `rcpblood_request` (`rblood_request_id`, `recip_id`, `blood_type`, `actual_name`, `gender`, `hospital_name`, `quantity`, `urgency_level`, `contact_number`, `status`, `blood_release_state`, `created_at`) VALUES
(2, 3, 'O+', 'Bala Tanko', '', 'AKTH', 200, 'High', '0909876543765', 'Accepted', 'Released', '2025-03-26 10:43:58'),
(3, 3, 'A+', 'Tukur Buratai', '', 'AKTH', 300, 'Medium', '0909876543765', 'Pending', 'Released', '2025-03-26 13:34:43'),
(4, 4, 'O+', 'Tukur Buratai', '', 'AKTH', 250, 'High', '0909876543765', 'Accepted', 'Released', '2025-03-26 18:26:11');

-- --------------------------------------------------------

--
-- Table structure for table `recip`
--

CREATE TABLE `recip` (
  `recip_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone_number` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `recip`
--

INSERT INTO `recip` (`recip_id`, `name`, `phone_number`, `email`, `password`) VALUES
(3, 'Aminu Kano Teaching Hospital', '080876534567', 'akth@gmail.com', '1234'),
(4, 'Idris Garba', '09076876549', 'idris@gmail.com', '1234');

-- --------------------------------------------------------

--
-- Table structure for table `recipient`
--

CREATE TABLE `recipient` (
  `recipient_id` int(11) NOT NULL,
  `firstname` varchar(100) NOT NULL,
  `lastname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `recipient`
--

INSERT INTO `recipient` (`recipient_id`, `firstname`, `lastname`, `email`, `password`) VALUES
(3, 'Bala', 'Tanko', 'bala@gmail.com', '1234');

-- --------------------------------------------------------

--
-- Table structure for table `request`
--

CREATE TABLE `request` (
  `request_id` int(11) NOT NULL,
  `recipient_id` int(11) NOT NULL,
  `blood_type` varchar(10) NOT NULL,
  `pref_location` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `request`
--

INSERT INTO `request` (`request_id`, `recipient_id`, `blood_type`, `pref_location`) VALUES
(2, 2, 'O+', 'Kano Central'),
(3, 3, 'A-', 'Munjibir'),
(4, 3, 'A+', 'Kumbotso'),
(5, 3, 'A+', 'Kano Central'),
(6, 3, 'A+', ''),
(7, 3, 'O+', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `accepted_request`
--
ALTER TABLE `accepted_request`
  ADD PRIMARY KEY (`accepted_request_id`);

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `blood_bag`
--
ALTER TABLE `blood_bag`
  ADD PRIMARY KEY (`bag_id`);

--
-- Indexes for table `donation`
--
ALTER TABLE `donation`
  ADD PRIMARY KEY (`donation_id`);

--
-- Indexes for table `donor`
--
ALTER TABLE `donor`
  ADD PRIMARY KEY (`donor_id`);

--
-- Indexes for table `inventory`
--
ALTER TABLE `inventory`
  ADD PRIMARY KEY (`inventory_id`);

--
-- Indexes for table `lab_assistant`
--
ALTER TABLE `lab_assistant`
  ADD PRIMARY KEY (`assistant_id`);

--
-- Indexes for table `offline_donation`
--
ALTER TABLE `offline_donation`
  ADD PRIMARY KEY (`donation_id`);

--
-- Indexes for table `rcpblood_request`
--
ALTER TABLE `rcpblood_request`
  ADD PRIMARY KEY (`rblood_request_id`);

--
-- Indexes for table `recip`
--
ALTER TABLE `recip`
  ADD PRIMARY KEY (`recip_id`);

--
-- Indexes for table `recipient`
--
ALTER TABLE `recipient`
  ADD PRIMARY KEY (`recipient_id`);

--
-- Indexes for table `request`
--
ALTER TABLE `request`
  ADD PRIMARY KEY (`request_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `accepted_request`
--
ALTER TABLE `accepted_request`
  MODIFY `accepted_request_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `blood_bag`
--
ALTER TABLE `blood_bag`
  MODIFY `bag_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `donation`
--
ALTER TABLE `donation`
  MODIFY `donation_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `donor`
--
ALTER TABLE `donor`
  MODIFY `donor_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `inventory`
--
ALTER TABLE `inventory`
  MODIFY `inventory_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `lab_assistant`
--
ALTER TABLE `lab_assistant`
  MODIFY `assistant_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `offline_donation`
--
ALTER TABLE `offline_donation`
  MODIFY `donation_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `rcpblood_request`
--
ALTER TABLE `rcpblood_request`
  MODIFY `rblood_request_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `recip`
--
ALTER TABLE `recip`
  MODIFY `recip_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `recipient`
--
ALTER TABLE `recipient`
  MODIFY `recipient_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `request`
--
ALTER TABLE `request`
  MODIFY `request_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
