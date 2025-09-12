-- phpMyAdmin SQL Dump
-- version 4.8.5
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 22, 2025 at 12:20 PM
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
-- Database: `blood_donation3`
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
(3, 4, 1, 0),
(4, 5, 1, 1),
(5, 5, 1, 1),
(9, 5, 2, 1),
(10, 6, 2, 1);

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
-- Table structure for table `donation`
--

CREATE TABLE `donation` (
  `donation_id` int(11) NOT NULL,
  `donor_id` int(11) NOT NULL,
  `quantity` decimal(10,0) NOT NULL,
  `status` int(11) NOT NULL,
  `blood_type` varchar(10) NOT NULL,
  `location` varchar(100) NOT NULL,
  `donation_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `request_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `donation`
--

INSERT INTO `donation` (`donation_id`, `donor_id`, `quantity`, `status`, `blood_type`, `location`, `donation_date`, `request_id`) VALUES
(2, 1, '350', 1, 'O+', 'Kano Central', '2025-01-30 11:27:33', 2),
(3, 1, '350', 1, 'A+', 'Kano Central', '2025-02-21 20:39:13', 5),
(4, 1, '350', 1, 'A+', 'Kano Central', '2025-03-21 15:31:17', 5),
(6, 2, '250', 1, 'A+', 'Kano Central', '2025-03-21 16:31:23', 5),
(7, 2, '350', 1, 'A+', '', '2025-03-22 11:06:58', 6);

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
(2, 'Muhammad', 'Yusuf', 'myusuf@gmail.com', 'Male', 'A+', '09087654322', 1, 'myusuf', 'Kano Central', '2003-07-30', '1234');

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
(15, 'O+', 850, '2025-01-29 23:00:32'),
(16, 'O-', 0, '2025-01-29 23:00:43'),
(17, 'A+', 2050, '2025-01-29 23:08:43'),
(18, 'A-', 100, '2025-01-29 23:08:46'),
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
(3, 'Bala Tanko', '09076876549', 'A-', 350, '', '2025-01-30 00:31:39'),
(7, 'Bala Idris', '09098765434', 'B+', 350, 'Aminu Yau', '2025-03-21 22:32:34');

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
(6, 3, 'A+', '');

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
  MODIFY `accepted_request_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `donation`
--
ALTER TABLE `donation`
  MODIFY `donation_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `donor`
--
ALTER TABLE `donor`
  MODIFY `donor_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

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
  MODIFY `donation_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `recipient`
--
ALTER TABLE `recipient`
  MODIFY `recipient_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `request`
--
ALTER TABLE `request`
  MODIFY `request_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
