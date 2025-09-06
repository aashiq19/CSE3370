-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 06, 2025 at 06:33 PM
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
-- Database: `mpw`
--

-- --------------------------------------------------------

--
-- Table structure for table `club`
--

CREATE TABLE `club` (
  `clubId` int(11) NOT NULL,
  `cName` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `clubRoom` varchar(255) DEFAULT NULL,
  `totalMember` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `club`
--

INSERT INTO `club` (`clubId`, `cName`, `description`, `clubRoom`, `totalMember`) VALUES
(1, 'Business Club', 'Focuses on entrepreneurship and leadership.', 'Room 201', 50),
(2, 'Tech Society', 'Explores coding, AI, and robotics.', 'Room 305', 70),
(3, 'Debate Club', 'Promotes debate and public speaking.', 'Room 112', 40);

-- --------------------------------------------------------

--
-- Table structure for table `clubcomment`
--

CREATE TABLE `clubcomment` (
  `cComentId` int(11) NOT NULL,
  `userId` int(11) DEFAULT NULL,
  `clubId` int(11) DEFAULT NULL,
  `comment` text NOT NULL,
  `date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `clubcomment`
--

INSERT INTO `clubcomment` (`cComentId`, `userId`, `clubId`, `comment`, `date`) VALUES
(1, 1, 1, 'Excited for the next business workshop!', '2023-04-10'),
(2, 3, 3, 'Debate topics are really fun this semester.', '2023-05-01'),
(3, 2, 2, 'Tech fair is coming soon!', '2023-06-15');

-- --------------------------------------------------------

--
-- Table structure for table `course`
--

CREATE TABLE `course` (
  `courseId` int(11) NOT NULL,
  `courseCode` varchar(20) NOT NULL,
  `courseName` varchar(255) NOT NULL,
  `credit` int(11) NOT NULL,
  `description` text DEFAULT NULL,
  `department` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `course`
--

INSERT INTO `course` (`courseId`, `courseCode`, `courseName`, `credit`, `description`, `department`) VALUES
(1, 'BUS101', 'Introduction to Business', 3, 'Basic concepts of business and management.', 'Business Administration'),
(2, 'CSE110', 'Programming Fundamentals', 3, 'Introduction to programming with C/Java.', 'Computer Science'),
(3, 'ENG201', 'Public Speaking', 2, 'Improve speaking, presentation, and debate skills.', 'English & Communication');

-- --------------------------------------------------------

--
-- Table structure for table `coursereview`
--

CREATE TABLE `coursereview` (
  `courseReviewId` int(11) NOT NULL,
  `userId` int(11) DEFAULT NULL,
  `courseId` int(11) DEFAULT NULL,
  `text` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `coursereview`
--

INSERT INTO `coursereview` (`courseReviewId`, `userId`, `courseId`, `text`) VALUES
(1, 1, 1, 'Great introduction to business.'),
(2, 3, 2, 'Programming course was challenging but helpful.'),
(3, 1, 3, 'Improved my speaking confidence a lot.');

-- --------------------------------------------------------

--
-- Table structure for table `membership`
--

CREATE TABLE `membership` (
  `userId` int(11) NOT NULL,
  `clubId` int(11) NOT NULL,
  `joinDate` date NOT NULL,
  `endDate` date DEFAULT NULL,
  `position` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `membership`
--

INSERT INTO `membership` (`userId`, `clubId`, `joinDate`, `endDate`, `position`) VALUES
(1, 1, '2023-01-15', NULL, 'Member'),
(1, 2, '2023-02-20', NULL, 'Member'),
(2, 1, '2022-09-10', NULL, 'Advisor'),
(3, 3, '2023-03-05', NULL, 'Vice President');

-- --------------------------------------------------------

--
-- Table structure for table `mph`
--

CREATE TABLE `mph` (
  `userId` int(11) NOT NULL,
  `clubId` int(11) NOT NULL,
  `startTime` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mph`
--

INSERT INTO `mph` (`userId`, `clubId`, `startTime`) VALUES
(1, 1, '15:00:00'),
(2, 1, '14:00:00'),
(3, 3, '16:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `mphbookings`
--

CREATE TABLE `mphbookings` (
  `bookingID` int(11) NOT NULL,
  `clubId` int(11) DEFAULT NULL,
  `bookdate` date DEFAULT NULL,
  `slot` enum('10','11','12','1','2','3','4','5') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mphbookings`
--

INSERT INTO `mphbookings` (`bookingID`, `clubId`, `bookdate`, `slot`) VALUES
(1, 1, '2023-09-10', '3'),
(2, 2, '2023-09-11', '4'),
(3, 3, '2023-09-12', '2');

-- --------------------------------------------------------

--
-- Table structure for table `resources`
--

CREATE TABLE `resources` (
  `resourceId` int(11) NOT NULL,
  `userId` int(11) DEFAULT NULL,
  `courseId` int(11) DEFAULT NULL,
  `text` text DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `link` varchar(500) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `academic_material` text DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `topic` varchar(100) DEFAULT NULL,
  `created_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `file_name` varchar(255) DEFAULT NULL,
  `file_path` varchar(500) DEFAULT NULL,
  `file_type` varchar(50) DEFAULT NULL,
  `file_size` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `resources`
--

INSERT INTO `resources` (`resourceId`, `userId`, `courseId`, `text`, `title`, `link`, `notes`, `academic_material`, `category`, `topic`, `created_date`, `updated_date`, `file_name`, `file_path`, `file_type`, `file_size`) VALUES
(1, 1, 1, 'Notes on business basics', 'Business Notes Week 1', NULL, NULL, NULL, 'Notes', 'Introduction', '2025-09-06 16:20:03', '2025-09-06 16:20:03', 'bus_notes.pdf', '/uploads/bus_notes.pdf', 'PDF', 512),
(2, 2, 2, 'Sample programming problems', 'CSE Lab Exercises', 'https://example.com/labs', NULL, NULL, 'Exercises', 'Loops & Arrays', '2025-09-06 16:20:03', '2025-09-06 16:20:03', NULL, NULL, NULL, NULL),
(3, 3, 3, 'Speech outlines and tips', 'Debate Guide', NULL, NULL, NULL, 'Guide', 'Public Speaking', '2025-09-06 16:20:03', '2025-09-06 16:20:03', 'debate_tips.docx', '/uploads/debate_tips.docx', 'DOCX', 256);

-- --------------------------------------------------------

--
-- Table structure for table `userprofile`
--

CREATE TABLE `userprofile` (
  `userId` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('Student','Faculty','Staff') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `userprofile`
--

INSERT INTO `userprofile` (`userId`, `name`, `email`, `password`, `role`) VALUES
(1, 'Alice Rahman', 'alice@example.com', 'pass123', 'Student'),
(2, 'Bashir Hossain', 'bashir@example.com', 'pass456', 'Faculty'),
(3, 'Clara Sultana', 'clara@example.com', 'pass789', 'Student'),
(4, 'David Karim', 'david@example.com', 'pass321', 'Staff');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `club`
--
ALTER TABLE `club`
  ADD PRIMARY KEY (`clubId`);

--
-- Indexes for table `clubcomment`
--
ALTER TABLE `clubcomment`
  ADD PRIMARY KEY (`cComentId`),
  ADD KEY `userId` (`userId`),
  ADD KEY `clubId` (`clubId`);

--
-- Indexes for table `course`
--
ALTER TABLE `course`
  ADD PRIMARY KEY (`courseId`);

--
-- Indexes for table `coursereview`
--
ALTER TABLE `coursereview`
  ADD PRIMARY KEY (`courseReviewId`),
  ADD KEY `userId` (`userId`),
  ADD KEY `courseId` (`courseId`);

--
-- Indexes for table `membership`
--
ALTER TABLE `membership`
  ADD PRIMARY KEY (`userId`,`clubId`),
  ADD KEY `clubId` (`clubId`);

--
-- Indexes for table `mph`
--
ALTER TABLE `mph`
  ADD PRIMARY KEY (`userId`,`clubId`),
  ADD KEY `clubId` (`clubId`);

--
-- Indexes for table `mphbookings`
--
ALTER TABLE `mphbookings`
  ADD PRIMARY KEY (`bookingID`),
  ADD UNIQUE KEY `bookdate` (`bookdate`,`slot`),
  ADD KEY `clubId` (`clubId`);

--
-- Indexes for table `resources`
--
ALTER TABLE `resources`
  ADD PRIMARY KEY (`resourceId`),
  ADD KEY `userId` (`userId`),
  ADD KEY `courseId` (`courseId`);

--
-- Indexes for table `userprofile`
--
ALTER TABLE `userprofile`
  ADD PRIMARY KEY (`userId`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `club`
--
ALTER TABLE `club`
  MODIFY `clubId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `clubcomment`
--
ALTER TABLE `clubcomment`
  MODIFY `cComentId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `course`
--
ALTER TABLE `course`
  MODIFY `courseId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `coursereview`
--
ALTER TABLE `coursereview`
  MODIFY `courseReviewId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `mphbookings`
--
ALTER TABLE `mphbookings`
  MODIFY `bookingID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `resources`
--
ALTER TABLE `resources`
  MODIFY `resourceId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `userprofile`
--
ALTER TABLE `userprofile`
  MODIFY `userId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `clubcomment`
--
ALTER TABLE `clubcomment`
  ADD CONSTRAINT `clubcomment_ibfk_1` FOREIGN KEY (`userId`) REFERENCES `userprofile` (`userId`),
  ADD CONSTRAINT `clubcomment_ibfk_2` FOREIGN KEY (`clubId`) REFERENCES `club` (`clubId`);

--
-- Constraints for table `coursereview`
--
ALTER TABLE `coursereview`
  ADD CONSTRAINT `coursereview_ibfk_1` FOREIGN KEY (`userId`) REFERENCES `userprofile` (`userId`),
  ADD CONSTRAINT `coursereview_ibfk_2` FOREIGN KEY (`courseId`) REFERENCES `course` (`courseId`);

--
-- Constraints for table `membership`
--
ALTER TABLE `membership`
  ADD CONSTRAINT `membership_ibfk_1` FOREIGN KEY (`userId`) REFERENCES `userprofile` (`userId`),
  ADD CONSTRAINT `membership_ibfk_2` FOREIGN KEY (`clubId`) REFERENCES `club` (`clubId`);

--
-- Constraints for table `mph`
--
ALTER TABLE `mph`
  ADD CONSTRAINT `mph_ibfk_1` FOREIGN KEY (`userId`) REFERENCES `userprofile` (`userId`),
  ADD CONSTRAINT `mph_ibfk_2` FOREIGN KEY (`clubId`) REFERENCES `club` (`clubId`);

--
-- Constraints for table `mphbookings`
--
ALTER TABLE `mphbookings`
  ADD CONSTRAINT `mphbookings_ibfk_1` FOREIGN KEY (`clubId`) REFERENCES `club` (`clubId`);

--
-- Constraints for table `resources`
--
ALTER TABLE `resources`
  ADD CONSTRAINT `resources_ibfk_1` FOREIGN KEY (`userId`) REFERENCES `userprofile` (`userId`),
  ADD CONSTRAINT `resources_ibfk_2` FOREIGN KEY (`courseId`) REFERENCES `course` (`courseId`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
