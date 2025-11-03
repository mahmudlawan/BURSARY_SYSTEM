-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 25, 2025 at 07:06 AM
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
-- Database: `schema`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`) VALUES
(1, 'admin', '$2y$10$Rr7.zdfWj8dAF3k0f2uBjuIYt8Gm1U7XAjlH7KO7m8vLchX7E6X3a'),
(2, 'Mahmud', '$2y$10$vCvm2fFIu4/RS0L6Ppi/KefeF9dGl301/fhivFy2ou.A/DZWPpX8.'),
(3, 'lawan', '$2y$10$k07RMJ3t01YOHTBKpitTWeHsB8/GOeuDAvkpaWLQ10ksSzLq0MutC'),
(6, 'Mahmud1', '$2y$10$z/hpEq.K1.VnT8jJkAaKieisqTizr7XKIPTQwT3J551b0y5t.jq6K'),
(7, 'Usman', '$2y$10$Lh1nF.Ns4TQ07wfKLHGhZOwHwoMfqPwUBK311lRbzUMP252bZ6WF.'),
(8, 'Hamza', '$2y$10$xQ6NxF/gwtgFgdQzEIFf3eJVrhcSCDAzSFnF4GK/Rz8VMlaBS3LDy'),
(9, 'Halima', '$2y$10$S.zzn3nMentVqkuJuw///uSPkn8aSsxIHTFMIpHMp49Tlm1D2DsLy'),
(10, 'Mahmud12', '$2y$10$5evIZWuYAd2q8aD4VbY1oO7LmDOt0ILI7CJ3VMRp5aB9EK74OkAnS');

-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `date_posted` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `bursary_applications`
--

CREATE TABLE `bursary_applications` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `reason` text DEFAULT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bursary_applications`
--

INSERT INTO `bursary_applications` (`id`, `student_id`, `reason`, `status`, `created_at`) VALUES
(1, 9, 'i want pay my school fees', 'pending', '2025-08-30 05:33:16'),
(2, 2, 'i want pay my acceptance fees', 'pending', '2025-08-30 10:07:12');

-- --------------------------------------------------------

--
-- Table structure for table `fees`
--

CREATE TABLE `fees` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `status` enum('unpaid','paid') DEFAULT 'unpaid',
  `due_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `fees`
--

INSERT INTO `fees` (`id`, `student_id`, `amount`, `status`, `due_date`) VALUES
(6, 8, 344443.00, 'unpaid', '2025-09-18'),
(7, 10, 4444444.00, 'paid', '2025-09-10'),
(8, 12, 12304.00, 'paid', '2026-06-02'),
(9, 13, 5550086.00, 'paid', '2025-09-24'),
(10, 15, 2345000.00, 'unpaid', '2025-09-20'),
(11, 14, 485757.00, 'paid', '2019-06-13');

-- --------------------------------------------------------

--
-- Table structure for table `financial_aid`
--

CREATE TABLE `financial_aid` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `aid_type` enum('loan','grant','scholarship') NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `date_requested` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `financial_aid`
--

INSERT INTO `financial_aid` (`id`, `student_id`, `aid_type`, `amount`, `status`, `date_requested`) VALUES
(1, 13, 'scholarship', 34566.00, 'pending', '2025-09-02 06:47:26'),
(2, 13, 'scholarship', 34566.00, 'approved', '2025-09-02 06:55:21'),
(3, 13, 'loan', 666554.00, 'approved', '2025-09-06 10:06:16'),
(4, 15, 'grant', 2345678.00, 'approved', '2025-09-08 22:43:26'),
(5, 14, 'scholarship', 5656565.00, 'pending', '2025-09-14 06:53:31');

-- --------------------------------------------------------

--
-- Table structure for table `grants`
--

CREATE TABLE `grants` (
  `id` int(11) NOT NULL,
  `grant_name` varchar(200) NOT NULL,
  `researcher_name` varchar(150) NOT NULL,
  `department` varchar(100) NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `status` enum('Approved','Pending','Rejected') DEFAULT 'Pending',
  `awarded_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `grants`
--

INSERT INTO `grants` (`id`, `grant_name`, `researcher_name`, `department`, `amount`, `status`, `awarded_date`) VALUES
(1, 'DNA Grant', 'Mahmud Lawan', '', 2344.00, 'Approved', '2025-09-04'),
(2, 'class rooms block', 'Aliyu muhammad', 'civil engineering', 10000.00, 'Approved', '2025-09-04'),
(3, 'Clinic Sanitation', 'Haruna musa', 'biology', 34000.00, 'Rejected', '2025-09-11'),
(4, 'Aiyu samin', 'chemistry lab', 'Agric', 3445.00, 'Pending', '2025-09-27');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `fee_id` int(11) NOT NULL,
  `amount_paid` decimal(10,2) NOT NULL,
  `payment_date` date NOT NULL,
  `status` enum('Pending','Completed') DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payroll`
--

CREATE TABLE `payroll` (
  `id` int(11) NOT NULL,
  `staff_name` varchar(100) NOT NULL,
  `position` varchar(100) DEFAULT NULL,
  `salary` decimal(10,2) NOT NULL,
  `month` varchar(20) NOT NULL,
  `status` enum('Paid','Unpaid') DEFAULT 'Unpaid',
  `payment_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payroll`
--

INSERT INTO `payroll` (`id`, `staff_name`, `position`, `salary`, `month`, `status`, `payment_date`) VALUES
(1, 'Mahmud', 'Library staff', 234566.00, 'september', 'Unpaid', '2025-09-01'),
(2, 'Lawan Alkasim', 'Laboratury Staff', 70000.00, 'june', 'Paid', '2025-09-02');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `reg_no` varchar(50) NOT NULL,
  `level` varchar(20) NOT NULL,
  `department` varchar(100) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `reg_no`, `level`, `department`, `username`, `password`) VALUES
(2, '', '', '', 'Mahmud', '$2y$10$eeNIWxwSIgAw7CEdMxG9XuFHG0.BuLuH2VrLkL96KpsCIsdP37FD2'),
(8, 'SIT/CSC/23/0034', '300', 'computer science', 'Hamiza', '$2y$10$G5dmmxZPxUdUjF.ri9bRV.r3Bx63OO.t4XwtCM1lxedlNeYo3MW9u'),
(9, 'SIT/CSC/23/0034', '100', 'computer science', 'Hamza', '$2y$10$fmyoeAbikiqFS7y1sn1oHulnMMw0HWEkKOBPU9I/n.HiWF1O4YOtS'),
(10, 'SIT/CSC/23/0034', '100', 'computer science', 'Usman', '$2y$10$.MOkbc4icySoLVy9fDL0iOecKFkbDpe9VBIpp15FxFmaX1PIp8wNa'),
(12, 'SIT/CSC/23/0035', '300', 'cyber security', 'musa', '$2y$10$EM8cqi5znS0XIUUmHgo3Ee2f.YUf5J486GqPPWmNeAE9/MsrTZe9q'),
(13, 'SAT/BIO/23/0034', '300', 'biology', 'Halima', '$2y$10$X5PCzfsVFENpvFdQ88V6jugd1.nw1yVMT3m7ywWUZCrOHenQWtN5a'),
(14, 'SiT/CYB/23/0055', '300', 'cyber security', 'Mahmud1', '$2y$10$Ix9n0Fn2y4kbSzGmDgoCCeoV6CRRS3pigGA6mHeF2bAcpwcchNs4G'),
(15, 'SiT/CYB/23/0055', '300', 'cyber security', 'Mahmud12', '$2y$10$Esq/GJb0SSUWrsDCXL9gRue/KstEV5hsn93T4RsYU/JKc7S5xgUdC');

-- --------------------------------------------------------

--
-- Table structure for table `tax_records`
--

CREATE TABLE `tax_records` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `tax_type` varchar(100) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `status` enum('unpaid','paid') DEFAULT 'unpaid',
  `due_date` date NOT NULL,
  `date_paid` date DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `treasury`
--

CREATE TABLE `treasury` (
  `id` int(11) NOT NULL,
  `transaction_type` enum('income','expense') NOT NULL,
  `description` varchar(255) NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `transaction_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `treasury`
--

INSERT INTO `treasury` (`id`, `transaction_type`, `description`, `amount`, `transaction_date`) VALUES
(1, 'expense', 'salary', 554427.00, '2025-09-15'),
(2, 'income', 'revenue stream', 23344.00, '2025-09-03');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bursary_applications`
--
ALTER TABLE `bursary_applications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `fees`
--
ALTER TABLE `fees`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `financial_aid`
--
ALTER TABLE `financial_aid`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `grants`
--
ALTER TABLE `grants`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `fee_id` (`fee_id`);

--
-- Indexes for table `payroll`
--
ALTER TABLE `payroll`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `tax_records`
--
ALTER TABLE `tax_records`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `treasury`
--
ALTER TABLE `treasury`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `announcements`
--
ALTER TABLE `announcements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `bursary_applications`
--
ALTER TABLE `bursary_applications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `fees`
--
ALTER TABLE `fees`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `financial_aid`
--
ALTER TABLE `financial_aid`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `grants`
--
ALTER TABLE `grants`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payroll`
--
ALTER TABLE `payroll`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `tax_records`
--
ALTER TABLE `tax_records`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `treasury`
--
ALTER TABLE `treasury`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bursary_applications`
--
ALTER TABLE `bursary_applications`
  ADD CONSTRAINT `bursary_applications_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`);

--
-- Constraints for table `fees`
--
ALTER TABLE `fees`
  ADD CONSTRAINT `fees_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `financial_aid`
--
ALTER TABLE `financial_aid`
  ADD CONSTRAINT `financial_aid_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`),
  ADD CONSTRAINT `payments_ibfk_2` FOREIGN KEY (`fee_id`) REFERENCES `fees` (`id`);

--
-- Constraints for table `tax_records`
--
ALTER TABLE `tax_records`
  ADD CONSTRAINT `tax_records_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
