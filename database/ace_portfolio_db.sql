-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 06, 2026 at 12:45 PM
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
-- Database: `ace_portfolio_db`
  USE `ace_portfolio_db`;

-- --------------------------------------------------------

--
-- Table structure for table `certificates`
--

CREATE TABLE `certificates` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(180) NOT NULL,
  `issuer` varchar(180) NOT NULL DEFAULT '',
  `certificate_file` varchar(255) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `certificates`
--

INSERT INTO `certificates` (`id`, `title`, `issuer`, `certificate_file`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'Junior Philippine Computer Society Membership', 'JPCS - CSPC Chapter', 'assets/certificates/JPCS_Certificate-523a1522.pdf', 1, '2026-12-06 07:58:46', '2026-12-06 08:07:16'),
(3, 'Cybersecurity Fundamentals', 'Certificate', 'assets/certificates/Midterm_LT1_Beralde_Ace-c6de7b2f.pdf', 2, '2026-12-06 07:58:46', '2026-12-06 08:07:45'),
(4, 'Certificate 1', 'ACE F. Beralde', 'assets/certificates/ACE F. BERALDE.pdf', 3, '2026-12-06 07:58:46', '2026-12-06 07:58:46'),
(5, 'Certificate 2', 'ACE F. Beralde', 'assets/certificates/ACE F. BERALDE (1).pdf', 4, '2026-12-06 07:58:46', '2026-12-06 07:58:46');

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `message` text NOT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_approved` tinyint(3) UNSIGNED NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`id`, `name`, `message`, `avatar`, `created_at`, `is_approved`) VALUES
(1, 'Ace Pogi', 'wala lang haha', NULL, '2026-12-05 16:19:10', 1),
(2, 'Pogi haha', 'yow what\'s up', 'assets/uploads/avatars/cc7dc58f6125b58efb99c969fdafd170.jpg', '2026-12-06 08:45:53', 1),
(3, 'Anthonette', 'grabe galing hahaha', 'assets/uploads/avatars/e9b235c4ad8f9d38cafd2d1e056d4cc3.jpg', '2026-12-06 11:42:48', 1);

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_read` tinyint(3) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `message`, `created_at`, `is_read`) VALUES
(2, 'Ace Beralde', 'aceberalde133@gmail.com', 'hahahahahahahaha', '2026-12-06 08:50:57', 0),
(3, 'Ace Beralde', 'aceberalde133@gmail.com', 'hehehehehehehe', '2026-12-06 09:35:04', 0),
(4, 'Ace Beralde', 'aceberalde133@gmail.com', 'hehehehehehehehehehe', '2026-12-06 09:39:03', 0);

-- --------------------------------------------------------

--
-- Table structure for table `experience`
--

CREATE TABLE `experience` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(180) NOT NULL,
  `organization` varchar(180) NOT NULL DEFAULT '',
  `description` text NOT NULL,
  `period` varchar(80) NOT NULL,
  `entry_type` enum('experience','education','milestone') NOT NULL DEFAULT 'milestone',
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `experience`
--

INSERT INTO `experience` (`id`, `title`, `organization`, `description`, `period`, `entry_type`, `sort_order`, `created_at`) VALUES
(1, 'Started BSIT at CSPC', 'Camarines Sur Polytechnic Colleges', 'Began Information Technology journey at Camarines Sur Polytechnic Colleges.', '2024', 'education', 1, '2026-12-04 07:14:55'),
(2, 'Frontend Development', '', 'Mastered React, Tailwind CSS, and modern UI/UX principles.', '2025', 'milestone', 2, '2026-12-04 07:14:55'),
(3, 'Backend & Databases', '', 'Learned Node.js, Express, MySQL, PostgreSQL, and Supabase.', '2026', 'milestone', 3, '2026-12-04 07:14:55'),
(4, 'UI/UX & Full-Stack Projects', '', 'Built complete applications and explored design systems with Figma.', '2026', 'milestone', 4, '2026-12-04 07:14:55');

-- --------------------------------------------------------

--
-- Table structure for table `personal_info`
--

CREATE TABLE `personal_info` (
  `id` tinyint(3) UNSIGNED NOT NULL,
  `full_name` varchar(150) NOT NULL,
  `short_name` varchar(80) NOT NULL DEFAULT '',
  `professional_title` varchar(150) NOT NULL DEFAULT '',
  `tagline` varchar(500) NOT NULL DEFAULT '',
  `about_me` text NOT NULL,
  `about_journey` text NOT NULL,
  `about_goal` text NOT NULL,
  `email` varchar(150) NOT NULL DEFAULT '',
  `phone` varchar(50) NOT NULL DEFAULT '',
  `address` varchar(255) NOT NULL DEFAULT '',
  `profile_image` varchar(255) NOT NULL DEFAULT '',
  `about_image` varchar(255) NOT NULL DEFAULT '',
  `photo_label` varchar(80) NOT NULL DEFAULT '',
  `course` varchar(150) NOT NULL DEFAULT '',
  `resume_path` varchar(255) NOT NULL DEFAULT '',
  `social_facebook` varchar(255) NOT NULL DEFAULT '',
  `social_github` varchar(255) NOT NULL DEFAULT '',
  `social_linkedin` varchar(255) NOT NULL DEFAULT '',
  `social_instagram` varchar(255) NOT NULL DEFAULT '',
  `stat_years` varchar(30) NOT NULL DEFAULT '',
  `stat_projects` varchar(30) NOT NULL DEFAULT '',
  `stat_technologies` varchar(30) NOT NULL DEFAULT '',
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `personal_info`
--

INSERT INTO `personal_info` (`id`, `full_name`, `short_name`, `professional_title`, `tagline`, `about_me`, `about_journey`, `about_goal`, `email`, `phone`, `address`, `profile_image`, `about_image`, `photo_label`, `course`, `resume_path`, `social_facebook`, `social_github`, `social_linkedin`, `social_instagram`, `stat_years`, `stat_projects`, `stat_technologies`, `updated_at`) VALUES
(1, 'Ace Beralde', 'Ace', 'Camarines Sur Polytechnic Colleges', 'A passionate developer creating modern, interactive, and immersive digital experiences.', 'I\'m a BSIT student at Camarines Sur Polytechnic Colleges with a deep passion for software development. I love turning complex problems into elegant, user-friendly digital experiences.', 'My journey started with curiosity about how websites work. Now I build full-stack applications, explore UI/UX design, and push the boundaries of what\'s possible on the web.', 'My goal is to become a world-class Software Engineer who builds products that make a real impact.', 'acberalde@my.cspc.edu.ph', '+63 9933296670', 'Nabua, Cam Sur, Bicol Region, Philippines', 'assets/images/ace-haha.jpg', 'assets/images/ace-profile.jpg', 'POGI', 'Bachelor of Science in Information Technology', 'assets/images/resume.docx', 'https://www.facebook.com/share/18mYKiJCFD/', 'https://github.com/akiru28', 'https://www.linkedin.com/in/ace-beralde-6aa825454', 'https://www.instagram.com/_aerace.dft?lqvp=MWN1NTViM2I3M3p3Mg==', '3', '12+', '20+', '2026-12-06 10:06:28');

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

CREATE TABLE `projects` (
  `id` int(10) UNSIGNED NOT NULL,
  `project_title` varchar(180) NOT NULL,
  `project_description` text NOT NULL,
  `project_category` varchar(150) NOT NULL DEFAULT '',
  `technologies` varchar(500) NOT NULL DEFAULT '',
  `project_image` varchar(255) NOT NULL DEFAULT '',
  `github_url` varchar(255) NOT NULL DEFAULT '',
  `demo_url` varchar(255) NOT NULL DEFAULT '',
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `projects`
--

INSERT INTO `projects` (`id`, `project_title`, `project_description`, `project_category`, `technologies`, `project_image`, `github_url`, `demo_url`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'MTZ - Rental Management System', 'Full-stack rental platform with booking, payments, and admin dashboard.', 'Web Application', 'React, Node.js, MySQL', 'assets/images/project-f692f4f094f894c3.png', '', '', 1, '2026-12-04 07:14:55', '2026-12-06 08:22:32'),
(2, 'Delta X - Learning Module Web', '2nd Year Project. A learning module website in cybersecurity subject.', 'Desktop Website', 'HTML, CSS, JavaScript', 'assets/images/delta.png', '', '', 2, '2026-12-04 07:14:55', '2026-12-06 08:30:25'),
(3, 'Ace Fitness - GYM Equipments Online Shop', '1st Year Project. A Gym Equipments Online Shop Web App.', 'Web Application', 'React, Tailwind', 'assets/images/project-1.png', '', '', 3, '2026-12-04 07:14:55', '2026-12-06 08:33:16'),
(4, 'Portfolio Website', 'Portfolio ko lang', 'Web Application', 'React, Three.js, GSAP', 'assets/images/project-dfd655fde3b9b11e.png', 'https://github.com/aceberalde/portfolio', 'https://aceberalde.github.io/portfolio/', 4, '2026-12-04 07:14:55', '2026-12-06 08:35:10'),
(9, 'RoomSync - Room & Laboratory Reservation', '3rd Year Project. A room and laboratory reservation and management system in cspc.', 'Web Application', 'React, Node.js, MySQL', 'assets/images/project-674324ba0b747e86.png', '', '', 5, '2026-12-06 08:38:26', '2026-12-06 08:38:26'),
(10, 'ScentCrown', 'A perfume and caps online shop system', 'Web Application', 'React, Three.js, GSAP', 'assets/images/project-7b0be351108bb507.png', '', '', 6, '2026-12-06 08:40:32', '2026-12-06 08:40:32');

-- --------------------------------------------------------

--
-- Table structure for table `skills`
--

CREATE TABLE `skills` (
  `id` int(10) UNSIGNED NOT NULL,
  `skill_name` varchar(150) NOT NULL,
  `category` varchar(150) NOT NULL,
  `proficiency` tinyint(3) UNSIGNED DEFAULT NULL,
  `description` text DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ;

--
-- Dumping data for table `skills`
--

INSERT INTO `skills` (`id`, `skill_name`, `category`, `proficiency`, `description`, `sort_order`, `created_at`) VALUES
(1, 'React', 'Frontend', NULL, NULL, 1, '2026-12-04 07:14:55'),
(2, 'HTML', 'Frontend', NULL, NULL, 2, '2026-12-04 07:14:55'),
(3, 'CSS', 'Frontend', NULL, NULL, 3, '2026-12-04 07:14:55'),
(4, 'JavaScript', 'Frontend', NULL, NULL, 4, '2026-12-04 07:14:55'),
(5, 'Tailwind CSS', 'Frontend', NULL, NULL, 5, '2026-12-04 07:14:55'),
(6, 'Node.js', 'Backend', NULL, NULL, 1, '2026-12-04 07:14:55'),
(7, 'Express.js', 'Backend', NULL, NULL, 2, '2026-12-04 07:14:55'),
(8, 'PHP', 'Backend', NULL, NULL, 3, '2026-12-04 07:14:55'),
(9, 'MySQL', 'Database', NULL, NULL, 1, '2026-12-04 07:14:55'),
(10, 'PostgreSQL', 'Database', NULL, NULL, 2, '2026-12-04 07:14:55'),
(11, 'Supabase', 'Database', NULL, NULL, 3, '2026-12-04 07:14:55'),
(12, 'Git', 'Tools', NULL, NULL, 1, '2026-12-04 07:14:55'),
(13, 'VS Code', 'Tools', NULL, NULL, 2, '2026-12-04 07:14:55'),
(14, 'Figma', 'Tools', NULL, NULL, 3, '2026-12-04 07:14:55');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `created_at`) VALUES
(2, 'Ace_Pogi', '$2y$10$PaYVKmulmA4IMYfiY7hPieV4S/BphyzmUJ4bb8BHbn4bOI7yfxtKW', '2026-12-04 07:50:57');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `certificates`
--
ALTER TABLE `certificates`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_certificates_file` (`certificate_file`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_comments_created` (`created_at`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_contact_messages_created` (`created_at`);

--
-- Indexes for table `experience`
--
ALTER TABLE `experience`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_experience_title_period` (`title`,`period`);

--
-- Indexes for table `personal_info`
--
ALTER TABLE `personal_info`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_projects_title` (`project_title`);

--
-- Indexes for table `skills`
--
ALTER TABLE `skills`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_skills_name_category` (`skill_name`,`category`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_users_username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `certificates`
--
ALTER TABLE `certificates`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `experience`
--
ALTER TABLE `experience`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `projects`
--
ALTER TABLE `projects`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `skills`
--
ALTER TABLE `skills`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
