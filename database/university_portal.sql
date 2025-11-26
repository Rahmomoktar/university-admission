-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 13, 2025 at 01:37 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `university_portal`
--

-- --------------------------------------------------------

--
-- Table structure for table `applications`
--

CREATE TABLE `applications` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `university_id` int(11) NOT NULL,
  `program_id` int(11) NOT NULL,
  `status` enum('Pending','Accepted','Rejected') DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `document` varchar(255) DEFAULT NULL,
  `transcript` varchar(255) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `full_name` varchar(150) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `gender` enum('Male','Female','Other') DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `previous_institution` varchar(200) DEFAULT NULL,
  `year_of_completion` year(4) DEFAULT NULL,
  `qualification` varchar(100) DEFAULT NULL,
  `gpa` varchar(20) DEFAULT NULL,
  `intake` varchar(100) DEFAULT NULL,
  `study_mode` enum('Full-time','Part-time','Distance') DEFAULT NULL,
  `personal_statement` text DEFAULT NULL,
  `scholarship_request` enum('Yes','No') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `applications`
--

INSERT INTO `applications` (`id`, `student_id`, `university_id`, `program_id`, `status`, `created_at`, `document`, `transcript`, `photo`, `full_name`, `dob`, `gender`, `phone`, `previous_institution`, `year_of_completion`, `qualification`, `gpa`, `intake`, `study_mode`, `personal_statement`, `scholarship_request`) VALUES
(3, 15, 14, 3, 'Rejected', '2025-10-04 20:09:34', '1759608574_42b9710cdbe6.pdf', '1759608574_42b9710cdbe6.pdf', '1759608574_0e51e343a643.jpg', 'muna moktar', '2002-06-04', 'Female', '3668598', '0', '2022', 'secondary level', 'B+', 'sep', '', '', 'No'),
(4, 17, 14, 5, 'Accepted', '2025-10-05 10:30:24', '1759660224_dfbfce37a03e.pdf', '1759660224_dfbfce37a03e.pdf', '1759660224_0ba7aaa2ff58.jpg', 'hibo', '2025-10-16', 'Female', '444444', '0', '2023', 'secondary certificate', 'B', 'oct', '', 'asjjsdjsadkskas', 'Yes'),
(5, 19, 18, 8, 'Accepted', '2025-10-06 06:55:09', '1759733709_9594933191bd.pdf', '1759733709_9594933191bd.pdf', '1759733709_27d501cb7393.jpeg', 'ugbaad mukh', '0000-00-00', '', '4291151', '0', '2023', 'secondary certificate', 'B', 'oct', '', '', 'Yes'),
(6, 20, 18, 9, 'Accepted', '2025-10-06 07:52:20', '1759737140_342b34e412a4.pdf', '1759737140_342b34e412a4.pdf', '1759737140_372a029e0a16.jpeg', 'nimco moh', '2025-10-24', 'Female', '4291151', '0', '2023', 'secondary certificate', 'A', 'oct', '', '', 'No'),
(10, 22, 14, 4, 'Accepted', '2025-10-12 07:30:02', '1760254202_1ee32b103624.pdf', '1760254202_1ee32b103624.pdf', '1760254202_d15da02dca6c.jpeg', 'ahmed abdi', '2002-02-02', '', '3668599', '0', '2024', 'secondary certificate', 'A+', 'oct 2025', '', '', 'Yes'),
(11, 25, 13, 2, 'Pending', '2025-10-13 11:09:29', '1760353769_ec649df1acca.pdf', '1760353769_ec649df1acca.pdf', '1760353769_ec5d150998cb.jpeg', 'maarik', '2004-01-03', 'Male', '4291151', '0', '2023', 'secondary certificate', 'A+', 'oct 2025', '', '', 'Yes'),
(12, 25, 18, 9, 'Accepted', '2025-10-13 11:12:12', '1760353932_b11282c7b905.pdf', '1760353932_b11282c7b905.pdf', '1760353932_a78875222671.jpeg', 'maarik', '1882-11-15', 'Male', '444444', '0', '2024', 'secondary certificate', 'A+', 'oct 2025', '', '', 'No');

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `subject` varchar(150) NOT NULL,
  `message` text NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `name`, `email`, `subject`, `message`, `created_at`) VALUES
(4, 'ahma', 'cleint1@gmail.com', 'Failed to retrieve tables', 'asdfghjkl', '2025-10-13 09:54:52'),
(5, 'nacima', 'cleint11@gmail.com', 'Failed to retrieve tables', 'sdfjhmnmbvcxz', '2025-10-13 11:02:37');

-- --------------------------------------------------------

--
-- Table structure for table `feedbacks`
--

CREATE TABLE `feedbacks` (
  `id` int(11) NOT NULL,
  `student_name` varchar(100) NOT NULL,
  `university_name` varchar(100) NOT NULL,
  `feedback` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedbacks`
--

INSERT INTO `feedbacks` (`id`, `student_name`, `university_name`, `feedback`, `created_at`) VALUES
(1, 'hibo', 'Abaarsotech univeristy', 'fjfjfj', '2025-10-12 11:34:02'),
(2, 'hibo', 'Abaarsotech univeristy', 'dhdhd', '2025-10-12 11:34:09'),
(3, 'hibo', 'Abaarsotech univeristy', 'dhdhd', '2025-10-12 11:36:14'),
(4, 'hibo', 'Abaarsotech univeristy', 'dhdhd', '2025-10-12 11:38:06'),
(5, 'hibo', 'Abaarsotech univeristy', 'dhdhd', '2025-10-12 11:40:05'),
(6, 'hibo', 'Abaarsotech univeristy', 'waa adeeg fican', '2025-10-12 11:41:24'),
(7, 'hibo', 'Abaarsotech univeristy', 'snsnsn', '2025-10-12 11:45:28'),
(8, 'ahmed abdi', 'Abaarsotech univeristy', 'masha allh way idnka helay', '2025-10-13 08:17:50');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `message` varchar(255) NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `message`, `is_read`, `created_at`) VALUES
(3, 15, 'Your application has been Rejected.', 0, '2025-10-04 20:11:08'),
(4, 19, 'Your application has been Accepted.', 0, '2025-10-06 07:12:18'),
(5, 20, 'Your application has been Accepted.', 0, '2025-10-06 08:10:24'),
(6, 21, 'Your application has been Accepted.', 0, '2025-10-12 06:27:15'),
(7, 17, 'Your application has been Accepted.', 0, '2025-10-12 06:27:20'),
(9, 22, 'Your application has been Accepted.', 0, '2025-10-12 07:30:20'),
(10, 25, 'Your application has been Accepted.', 0, '2025-10-13 11:15:46');

-- --------------------------------------------------------

--
-- Table structure for table `programs`
--

CREATE TABLE `programs` (
  `id` int(11) NOT NULL,
  `university_id` int(11) NOT NULL,
  `program_name` varchar(100) NOT NULL,
  `requirements` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `programs`
--

INSERT INTO `programs` (`id`, `university_id`, `program_name`, `requirements`, `created_at`) VALUES
(2, 13, 'Facult of Health science', NULL, '2025-10-04 11:05:24'),
(3, 14, 'Facult of Health science', NULL, '2025-10-04 19:32:33'),
(4, 14, 'Informatics', NULL, '2025-10-04 19:32:41'),
(5, 14, 'BBA', NULL, '2025-10-04 19:32:46'),
(6, 18, 'BBA', NULL, '2025-10-06 06:15:24'),
(7, 18, 'Facult of Health science', NULL, '2025-10-06 06:15:27'),
(8, 18, 'Software eng', NULL, '2025-10-06 06:15:41'),
(9, 18, 'islamic', NULL, '2025-10-06 06:15:49');

-- --------------------------------------------------------

--
-- Table structure for table `universities`
--

CREATE TABLE `universities` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `location` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `image` varchar(255) DEFAULT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `universities`
--

INSERT INTO `universities` (`id`, `name`, `description`, `location`, `created_at`, `image`, `status`) VALUES
(13, 'Admas university', 'Admas University Hargeisa, established in 2006, is Somaliland’s first private university, offering undergraduate, postgraduate, and distance learning programs across various fields, and has graduated over 7,000 students contributing to the region’s development.', 'Hadraawi campus, Main campus', '2025-10-04 11:01:25', NULL, 'rejected'),
(14, 'Abaarsotech univeristy', 'jfjfjfjfjff', 'shacbka', '2025-10-04 19:31:51', NULL, 'approved'),
(18, 'golis university', 'Gollis University (GU) is a private community-owned university founded in 2004 in Hargeisa, Somaliland. It has since expanded with campuses in Burao, Berbera, Erigavo, Las Anod, and Bosaso', 'campuses in Burao, Berbera, Erigavo, Las Anod, and Bosaso', '2025-10-06 06:13:29', '18_1759731304.jpg', 'pending'),
(24, 'new generation uni', 'New Generation University College (NGUC) is a private higher education institution located in Hargeisa, Somaliland. Established in 2010,', 'Hargeisa, Gabilay', '2025-10-13 08:27:33', '24_1760344125.jpg', 'approved');

-- --------------------------------------------------------

--
-- Table structure for table `university_notifications`
--

CREATE TABLE `university_notifications` (
  `id` int(11) NOT NULL,
  `university_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `type` enum('application','message','system') DEFAULT 'application',
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `university_notifications`
--

INSERT INTO `university_notifications` (`id`, `university_id`, `message`, `type`, `is_read`, `created_at`) VALUES
(1, 14, 'New student has applied to your program.', 'application', 1, '2025-10-04 19:33:29'),
(2, 14, 'New application received from muna moktar', 'application', 1, '2025-10-04 20:09:34'),
(3, 14, 'New application received from hibo', 'application', 1, '2025-10-05 10:30:24'),
(4, 18, 'New application received from ugbaad mukh', 'application', 1, '2025-10-06 06:55:09'),
(5, 18, 'New application received from nimco moh', 'application', 0, '2025-10-06 07:52:20'),
(6, 18, 'New application received from ahmed abdi', 'application', 0, '2025-10-12 06:01:00'),
(7, 14, 'New application received from fahima abdi', 'application', 1, '2025-10-12 06:25:26'),
(8, 14, 'New application received from ahmed abdi', 'application', 1, '2025-10-12 07:05:36'),
(9, 14, 'New application received from ahmed abdi', 'application', 1, '2025-10-12 07:30:02'),
(10, 14, 'Your university has been approved by the admin.', 'application', 1, '2025-10-13 08:42:08'),
(11, 24, 'Your university has been rejected by the admin.', 'application', 0, '2025-10-13 08:52:18'),
(12, 24, 'Your university has been approved by the admin.', 'application', 0, '2025-10-13 08:54:05'),
(13, 24, 'Your university has been approved by the admin.', 'application', 0, '2025-10-13 08:54:10'),
(14, 24, 'Your university has been approved by the admin.', 'application', 0, '2025-10-13 08:54:14'),
(15, 24, 'Your university has been approved by the admin.', 'application', 0, '2025-10-13 08:54:20'),
(16, 13, 'Your university has been approved by the admin.', 'application', 0, '2025-10-13 08:55:15'),
(17, 13, 'Your university has been rejected by the admin.', 'application', 0, '2025-10-13 08:56:12'),
(18, 13, 'Your university has been approved by the admin.', 'application', 0, '2025-10-13 08:56:15'),
(19, 13, 'Your university has been rejected by the admin.', 'application', 0, '2025-10-13 08:56:19'),
(20, 13, 'New application received from maarik', 'application', 0, '2025-10-13 11:09:29'),
(21, 18, 'New application received from maarik', 'application', 0, '2025-10-13 11:12:12'),
(22, 24, 'Your university has been rejected by the admin.', 'application', 0, '2025-10-13 11:20:41'),
(23, 24, 'Your university has been approved by the admin.', 'application', 0, '2025-10-13 11:20:45'),
(24, 24, 'Your university has been rejected by the admin.', 'application', 0, '2025-10-13 11:20:46'),
(25, 24, 'Your university has been approved by the admin.', 'application', 0, '2025-10-13 11:20:47'),
(26, 24, 'Your university has been rejected by the admin.', 'application', 0, '2025-10-13 11:20:48'),
(27, 24, 'Your university has been approved by the admin.', 'application', 0, '2025-10-13 11:20:49'),
(28, 24, 'Your university has been rejected by the admin.', 'application', 0, '2025-10-13 11:20:51'),
(29, 24, 'Your university has been approved by the admin.', 'application', 0, '2025-10-13 11:20:51');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('student','university','admin') NOT NULL DEFAULT 'student',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `phone` varchar(20) DEFAULT NULL,
  `address` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `password`, `role`, `created_at`, `phone`, `address`) VALUES
(3, 'abdi', 'abdi@gmail.com', '$2y$10$QQbkNpRzkwt3pqBxYQB5Vemt4YWMmlA0dQbPbO/auDvuUNpDRh422', 'student', '2025-10-04 07:23:07', NULL, NULL),
(5, 'hibo', 'hibo@gmail.com', '$2y$10$BWW8wXd3br.2.PVuKiCLEuvYiAAYrm7OLjfQnn1Li/XPFHWE9STcq', 'university', '2025-10-04 07:56:59', NULL, NULL),
(6, 'golis university', 'golis@gmail.com', '$2y$10$JBcj2sSXvMqu1RUqs2uC5O.JOZNaVAndwDmOAf/hPg883rvLFk1sq', 'university', '2025-10-04 08:19:16', NULL, NULL),
(7, 'admin', 'admin@gmail.com', '$2y$10$59BOtGYMJ6gsomo3P18ih.cBtTC0z4yJPTQZl5jDvLME6kp2xuWqe', 'admin', '2025-10-04 08:33:08', NULL, NULL),
(8, 'Admas university', 'Admas@gmail.com', '$2y$10$YAgjAy2zfKG07q9W8gNmD.iBHFEfp7OH1FuOE9QDDbWbLqF5DW9gq', 'university', '2025-10-04 10:55:49', NULL, NULL),
(13, 'Admas university', 'Admas1@gmail.com', '$2y$10$7XzdM5XyDQ/fnJu7XrFHQeg/iKi/ep50f.eUeyRWJlztGwB5dHrN2', 'university', '2025-10-04 11:01:25', NULL, NULL),
(14, 'Abaarsotech univeristy', 'abarso@gmail.com', '$2y$10$0oVJ/M8KmbC/mFPjH0XV1uICC.mofIeFY6fiz9v.3AIGo6/xXSkFq', 'university', '2025-10-04 19:31:51', NULL, NULL),
(15, 'muna moktar', 'muna@gmail.com', '$2y$10$gQaHm4lCjCs0USI5Ub2BnuAoI4.QiDouxvoAAOIOWvd21VCbJ7DwO', 'student', '2025-10-04 20:05:07', '638157456', '26junee'),
(17, 'hibo', 'hibo1@gmail.com', '$2y$10$TJhXt.KxpSEiJNmYFUNQEeBZbETQyX9fsMzTr.Ukj8wo1zh4mcpOS', 'student', '2025-10-05 10:28:14', NULL, NULL),
(18, 'golis university', 'golis1@gmail.com', '$2y$10$FqIXGSWow0zXrn37Wm1FyeUwuoivC3vy3KIWPkTjMpEvReR7BVXFW', 'university', '2025-10-06 06:13:29', NULL, NULL),
(19, 'ugbaad mukh', 'ugbaad@gmail.com', '$2y$10$Y1Ahqw24Oibjq5ub89.PH.dKQmDhUMUGSpnYZXG3K7ywt/yuH3aiC', 'student', '2025-10-06 06:38:10', '4291151', '26junee'),
(20, 'nimco moh', 'nimco@gmail.com', '$2y$10$L0oRazhQjZ/jNLC9.0GDqeouFJiQkZE9fLStCW6tzgp.H.Oq9VYM2', 'student', '2025-10-06 07:50:22', '4291151', '26junee'),
(21, 'fahima abdi', 'fahima@gmail.com', '$2y$10$JxQ6OKM1neOlkv31FCXC8uThD6KXiRWNVbIL1Fw9gwmBon8ouAhpK', 'student', '2025-10-12 06:21:51', '4739414', 'dalodho'),
(22, 'ahmed abdi', 'ahmed1@gmail.com', '$2y$10$Sjarc8lDaJNC9dIT/R57p.WCvPtg7DNrNBQwwbjvZLV1GVW8Syb06', 'student', '2025-10-12 07:28:00', '3668599', 'idacada'),
(23, 'najma', 'najma@gmail.com', '$2y$10$1bd5gaoSRZTl.k0eZIQ1QuOuFezIuWg5Hu3BLZR86uO3FV.3EN7hC', 'student', '2025-10-13 08:04:28', NULL, NULL),
(24, 'new generation uni', 'new@gmail.com', '$2y$10$sSMY5QRlAjl86eZVYtJ/HOEE/sR08o5wx8etkyLev4VBHVVW5wfQW', 'university', '2025-10-13 08:27:33', NULL, NULL),
(25, 'maarik', 'maarik@gmail.com', '$2y$10$dlL5iHS.J7IIHa6J89J/UeIZXWjxTqa8xOcKGrsErBBO2JL5VZxMW', 'student', '2025-10-13 11:06:13', NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `applications`
--
ALTER TABLE `applications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `university_id` (`university_id`),
  ADD KEY `program_id` (`program_id`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `feedbacks`
--
ALTER TABLE `feedbacks`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `programs`
--
ALTER TABLE `programs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `university_id` (`university_id`);

--
-- Indexes for table `universities`
--
ALTER TABLE `universities`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `university_notifications`
--
ALTER TABLE `university_notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `university_id` (`university_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `applications`
--
ALTER TABLE `applications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `feedbacks`
--
ALTER TABLE `feedbacks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `programs`
--
ALTER TABLE `programs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `universities`
--
ALTER TABLE `universities`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `university_notifications`
--
ALTER TABLE `university_notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `applications`
--
ALTER TABLE `applications`
  ADD CONSTRAINT `applications_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `applications_ibfk_2` FOREIGN KEY (`university_id`) REFERENCES `universities` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `applications_ibfk_3` FOREIGN KEY (`program_id`) REFERENCES `programs` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `programs`
--
ALTER TABLE `programs`
  ADD CONSTRAINT `programs_ibfk_1` FOREIGN KEY (`university_id`) REFERENCES `universities` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `university_notifications`
--
ALTER TABLE `university_notifications`
  ADD CONSTRAINT `university_notifications_ibfk_1` FOREIGN KEY (`university_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
