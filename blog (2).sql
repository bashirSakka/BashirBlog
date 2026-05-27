-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 19, 2026 at 01:33 PM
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
-- Database: `blog`
--

-- --------------------------------------------------------

--
-- Table structure for table `accounts`
--

CREATE TABLE `accounts` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `pass` varchar(50) NOT NULL,
  `gender` varchar(10) NOT NULL,
  `dob` timestamp NOT NULL DEFAULT current_timestamp(),
  `bio` varchar(225) NOT NULL,
  `skills` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `accounts`
--

INSERT INTO `accounts` (`id`, `name`, `email`, `pass`, `gender`, `dob`, `bio`, `skills`) VALUES
(1, 'bashir', 'b@gmail.com', 'bbb', 'Male', '2005-09-20 07:00:00', 'dwd', 'js,java'),
(4, 'nor', 'n@gmail.com', 'n123', 'Male', '2006-01-28 08:00:00', 'iam veery proud of my self', 'html,css'),
(5, 'soha', 'S@gmail.com', 's123', 'Female', '2007-01-06 08:00:00', 'i love myself', 'css,js,php'),
(6, 'nour', 'nour@gmail.com', 'nour123', 'Female', '2004-06-15 07:00:00', 'Passionate about design and frontend development', 'html,css,js'),
(7, 'ali', 'ali@gmail.com', 'ali456', 'Male', '2003-11-02 07:00:00', 'Backend developer and problem solver', 'php,mysql,laravel'),
(8, 'sara', 'sara@gmail.com', 'sara789', 'Female', '2005-01-28 08:00:00', 'Student learning full-stack development', 'js,react,node'),
(9, 'omar', 'omar@gmail.com', 'omar321', 'Male', '2002-08-10 07:00:00', 'Interested in mobile app development', 'java,android,kotlin'),
(10, 'lina', 'lina@gmail.com', 'lina654', 'Female', '2004-12-05 08:00:00', 'Tech blogger and content writer', 'writing,seo,wordpress'),
(11, 'John Miller', 'john.miller@gmail.com', '123', 'Male', '1999-04-12 07:00:00', 'Web developer and blogger', 'html,css,js'),
(12, 'Emily Carter', 'emily.carter@gmail.com', '123', 'Female', '2000-08-21 07:00:00', 'Frontend enthusiast', 'react,css'),
(13, 'Michael Brown', 'michael.brown@gmail.com', '123', 'Male', '1998-11-05 08:00:00', 'Backend developer', 'php,mysql'),
(14, 'Sarah Wilson', 'sarah.wilson@gmail.com', '123', 'Female', '2001-02-17 08:00:00', 'CS student', 'java,oop'),
(15, 'David Anderson', 'david.anderson@gmail.com', '123', 'Male', '1997-06-30 07:00:00', 'Tech blogger', 'writing,seo'),
(16, 'Jessica Taylor', 'jessica.taylor@gmail.com', '123', 'Female', '2002-09-14 07:00:00', 'UI/UX designer', 'figma,ux'),
(17, 'Daniel Thomas', 'daniel.thomas@gmail.com', '123', 'Male', '1996-01-09 08:00:00', 'Full-stack developer', 'js,node'),
(18, 'Laura Martinez', 'laura.martinez@gmail.com', '123', 'Female', '1999-12-03 08:00:00', 'React learner', 'react,js'),
(19, 'Chris Johnson', 'chris.johnson@gmail.com', '123', 'Male', '1995-07-27 07:00:00', 'System analyst', 'uml,sql'),
(20, 'Anna White', 'anna.white@gmail.com', '123', 'Female', '2001-05-18 07:00:00', 'Junior developer', 'python,flask'),
(21, 'ya', 'yy@gmail.com', 'yy123', 'Female', '2004-09-27 07:00:00', '', 'js'),
(22, 'Yasmin', 'yy@gmail.com', 'y1234', 'Female', '2004-09-27 07:00:00', 'I love nour akkad', 'js'),
(23, 'HYM', 'y@gmail.com', 'y1234', 'Female', '0000-00-00 00:00:00', 'We love dr nour', 'js');

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `id` int(11) NOT NULL,
  `post_id` int(11) NOT NULL,
  `author` varchar(100) DEFAULT NULL,
  `body` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`id`, `post_id`, `author`, `body`, `created_at`, `user_id`) VALUES
(34, 3, 'soha', 'hey there', '2026-01-06 15:42:56', 5),
(35, 7, 'soha', 'garbage', '2026-01-06 17:02:31', 5),
(49, 3, 'bashir', 'Thanks for sharing this.', '2026-01-06 18:11:30', 1),
(61, 2, 'John Miller', 'Nice follow-up thought.', '2026-01-08 06:23:59', 1),
(62, 3, 'Sarah Wilson', 'I see your point here.', '2026-01-08 06:23:59', 4),
(65, 7, 'Daniel Thomas', 'This sparked a debate for me.', '2026-01-08 06:23:59', 7),
(66, 7, 'Laura Martinez', 'Thanks for explaining.', '2026-01-08 06:23:59', 8),
(70, 2, 'HYM', 'fgfgf', '2026-01-08 08:02:19', 23);

-- --------------------------------------------------------

--
-- Table structure for table `likes`
--

CREATE TABLE `likes` (
  `id` int(11) NOT NULL,
  `post_id` int(11) NOT NULL,
  `user_id` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `likes`
--

INSERT INTO `likes` (`id`, `post_id`, `user_id`, `created_at`) VALUES
(36, 2, '5', '2026-01-06 16:56:34'),
(39, 3, '5', '2026-01-06 17:12:50'),
(40, 7, '5', '2026-01-06 17:12:55'),
(41, 2, '3', '2026-01-06 17:30:10'),
(42, 2, '4', '2026-01-06 17:31:45'),
(43, 3, '2', '2026-01-06 17:32:20'),
(44, 3, '6', '2026-01-06 17:33:05'),
(45, 7, '1', '2026-01-06 17:34:40'),
(46, 7, '4', '2026-01-06 17:35:15'),
(47, 7, '6', '2026-01-06 17:36:00'),
(78, 2, '1', '2026-01-08 06:23:18'),
(79, 2, '2', '2026-01-08 06:23:18'),
(80, 3, '4', '2026-01-08 06:23:18'),
(84, 7, '10', '2026-01-08 06:23:18'),
(88, 2, '23', '2026-01-08 08:02:11');

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `image_name` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`id`, `title`, `content`, `image_name`, `created_at`) VALUES
(2, 'say', 'bla bla bla', 'blog.jpg', '2025-12-27 11:30:00'),
(3, 'where', 'fjsdflsajdflkj', 'pge_icon.webp', '2025-12-27 11:30:12'),
(7, 'garbage', 'we love them', 'delete-316.png', '2026-01-06 14:05:48');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `accounts`
--
ALTER TABLE `accounts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_name` (`name`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `post_id` (`post_id`),
  ADD KEY `fk_id_user` (`user_id`);

--
-- Indexes for table `likes`
--
ALTER TABLE `likes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `post_id` (`post_id`,`user_id`);

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `accounts`
--
ALTER TABLE `accounts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=71;

--
-- AUTO_INCREMENT for table `likes`
--
ALTER TABLE `likes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=89;

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_ibfk_1` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_id_user` FOREIGN KEY (`user_id`) REFERENCES `accounts` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `likes`
--
ALTER TABLE `likes`
  ADD CONSTRAINT `likes_ibfk_1` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
