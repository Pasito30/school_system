-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 29, 2026 at 09:44 AM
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
-- Database: `school_management`
--

-- --------------------------------------------------------

--
-- Table structure for table `academic_terms`
--

CREATE TABLE `academic_terms` (
  `id` int(11) NOT NULL,
  `term_name` varchar(50) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `academic_terms`
--

INSERT INTO `academic_terms` (`id`, `term_name`, `start_date`, `end_date`, `is_active`, `created_at`) VALUES
(1, 'Term 1', '2025-12-30', '2025-12-30', 0, '2025-12-30 09:33:11'),
(2, 'Term 2', '2025-12-30', NULL, 1, '2025-12-30 09:45:38');

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(255) DEFAULT NULL,
  `ip_address` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `ip_address`, `created_at`) VALUES
(1, 24, 'Promoted students from Lower Class to Middle Class', '::1', '2025-12-24 06:56:02'),
(2, 24, 'Promoted students from Middle Class to Top Class', '::1', '2025-12-24 06:56:13'),
(3, 24, 'Promoted students from Lower Class to Middle Class', '::1', '2026-01-02 20:59:09'),
(4, 24, 'Promoted students from Middle Class to Top Class', '::1', '2026-01-02 20:59:25');

-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `classes`
--

CREATE TABLE `classes` (
  `id` int(11) NOT NULL,
  `class_name` enum('Lower Class','Middle Class','Top Class') NOT NULL,
  `level` int(11) NOT NULL,
  `rank` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `classes`
--

INSERT INTO `classes` (`id`, `class_name`, `level`, `rank`) VALUES
(1, 'Lower Class', 0, 1),
(2, 'Middle Class', 0, 2),
(3, 'Top Class', 0, 3);

-- --------------------------------------------------------

--
-- Table structure for table `fees`
--

CREATE TABLE `fees` (
  `id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `amount` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `finance`
--

CREATE TABLE `finance` (
  `id` int(11) NOT NULL,
  `receipt_no` varchar(30) DEFAULT NULL,
  `student_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `description` varchar(100) DEFAULT NULL,
  `payment_date` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `finances`
--

CREATE TABLE `finances` (
  `id` int(11) NOT NULL,
  `receipt_no` varchar(50) NOT NULL,
  `student_id` int(11) NOT NULL,
  `finance_type` enum('school_fees','uniform','games') NOT NULL,
  `term` enum('Term 1','Term 2','Term 3') DEFAULT NULL,
  `payment_for` varchar(100) NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `payment_date` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `finance_payments`
--

CREATE TABLE `finance_payments` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `amount_paid` int(11) NOT NULL,
  `payment_for` varchar(100) DEFAULT NULL,
  `payment_date` date DEFAULT NULL,
  `recorded_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `finance_payments`
--

INSERT INTO `finance_payments` (`id`, `student_id`, `amount_paid`, `payment_for`, `payment_date`, `recorded_by`) VALUES
(1, 1, 30000, 'School Fees', '2025-09-11', 6),
(2, 1, 30000, 'School Fees', '2025-09-11', 6);

-- --------------------------------------------------------

--
-- Table structure for table `finance_students`
--

CREATE TABLE `finance_students` (
  `id` int(11) NOT NULL,
  `receipt_no` varchar(50) DEFAULT NULL,
  `student_id` int(11) NOT NULL,
  `payment_for` varchar(50) DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `payment_date` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `finance_students`
--

INSERT INTO `finance_students` (`id`, `receipt_no`, `student_id`, `payment_for`, `amount`, `payment_date`, `created_at`) VALUES
(1, 'RCPT-2025-000001', 1, 'School Fees', 25000.00, '2025-12-12', '2025-12-16 06:02:58'),
(2, 'RCPT-2025-000002', 4, 'School Fees', 30000.00, '2025-12-26', '2025-12-24 11:15:08'),
(3, 'RCPT-2025-000003', 1, 'Uniform', 12000.00, '2025-03-20', '2025-12-24 11:17:08'),
(4, 'RCPT-2025-000004', 2, 'School Fees', 70000.00, '2025-02-12', '2025-12-24 11:17:41'),
(5, 'RCPT-2025-000005', 9, 'School Fees', 20000.00, '2025-12-31', '2025-12-24 11:18:13'),
(6, 'RCPT-2025-000006', 4, 'School Fees', 5000.00, '2026-01-03', '2025-12-29 08:27:42'),
(7, 'RCPT-2025-000007', 3, 'Uniform', 10000.00, '2025-12-31', '2025-12-29 08:32:07'),
(8, 'RCPT-2025-000008', 9, 'Uniform', 10000.00, '2024-12-12', '2025-12-29 16:38:15'),
(9, 'RCPT-2025-000009', 4, 'Uniform', 10000.00, '2024-12-12', '2025-12-29 16:38:58'),
(10, 'RCPT-2025-000010', 4, 'Games', 10000.00, '2025-12-12', '2025-12-29 16:52:55'),
(11, 'RCPT-2025-000011', 6, 'Games', 12000.00, '2025-12-12', '2025-12-29 16:53:28'),
(12, 'RCPT-2026-000012', 4, 'School Fees', 30000.00, '2025-12-12', '2026-01-04 07:13:06');

-- --------------------------------------------------------

--
-- Table structure for table `graduates`
--

CREATE TABLE `graduates` (
  `id` int(11) NOT NULL,
  `student_id` int(11) DEFAULT NULL,
  `full_name` varchar(255) DEFAULT NULL,
  `gender` varchar(20) DEFAULT NULL,
  `graduated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `graduates`
--

INSERT INTO `graduates` (`id`, `student_id`, `full_name`, `gender`, `graduated_at`) VALUES
(1, 1, 'pj pasito', 'Male', '2025-12-24 07:04:37'),
(2, 1, 'pj pasito', 'Male', '2025-12-24 07:05:58'),
(3, 1, 'pj pasito', 'Male', '2025-12-24 07:06:32'),
(4, 1, 'pj pasito', 'Male', '2025-12-30 18:06:19'),
(5, 2, 'WANJA BEATRICE', 'Female', '2025-12-30 18:06:19'),
(6, 3, 'FRANSIS MBATIA', 'Male', '2025-12-30 18:06:19'),
(7, 4, 'ADRIAN INGUTIA', 'Male', '2025-12-30 18:06:19'),
(8, 5, 'MILCENT MORAAH', 'Female', '2025-12-30 18:06:19'),
(9, 6, 'Avery Johnson', 'Female', '2025-12-30 18:06:19'),
(10, 7, 'Liam Smith', 'Male', '2025-12-30 18:06:19'),
(11, 8, 'Sophia Garcia', 'Female', '2025-12-30 18:06:19'),
(12, 9, 'Isabella Miller', 'Female', '2025-12-30 18:06:19'),
(13, 10, 'Evelyn Harris', 'Female', '2025-12-30 18:06:19'),
(14, 11, 'Luna Thompson', 'Male', '2025-12-30 18:06:19'),
(15, 12, 'Daniel Lewis', 'Female', '2025-12-30 18:06:19'),
(16, 13, 'OLIVIA NEKESA', 'Female', '2025-12-30 18:06:19');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `sender_id` int(11) DEFAULT NULL,
  `receiver_id` int(11) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `fee_id` int(11) NOT NULL,
  `amount_paid` int(11) NOT NULL,
  `payment_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reports`
--

CREATE TABLE `reports` (
  `id` int(11) NOT NULL,
  `report_type` varchar(50) DEFAULT NULL,
  `generated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `school_fees`
--

CREATE TABLE `school_fees` (
  `id` int(11) NOT NULL,
  `fixed_fee` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `school_fees`
--

INSERT INTO `school_fees` (`id`, `fixed_fee`) VALUES
(1, 105000);

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `dob` date NOT NULL,
  `parent_phone` varchar(20) NOT NULL,
  `class_id` int(11) NOT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `gender` varchar(10) DEFAULT NULL,
  `parent_name` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `full_name`, `dob`, `parent_phone`, `class_id`, `photo`, `created_at`, `gender`, `parent_name`) VALUES
(1, 'pj pasito', '2023-12-01', '0712345678', 3, '1765827855_images.jfif', '2025-12-15 19:44:15', 'Male', 'jean claude'),
(2, 'WANJA BEATRICE', '2025-11-11', '0766666666', 3, '1766572113_stu_6939a7aeebbfd.jpg', '2025-12-24 10:28:33', 'Female', 'DANIEL MULWOTO'),
(3, 'FRANSIS MBATIA', '2025-12-06', '0798765432', 3, '1766572210_images.jfif', '2025-12-24 10:30:10', 'Male', 'FRANK MARAGA'),
(4, 'ADRIAN INGUTIA', '2025-10-25', '0712345678', 3, '1766572299_images (1).png', '2025-12-24 10:31:39', 'Male', 'INGUTIA DAN'),
(6, 'Avery Johnson', '2025-05-30', '0712812543', 3, '1766573793_images (9).jfif', '2025-12-24 10:56:33', 'Female', 'Michael Johnson'),
(8, 'IRAKOZE KABANO', '2021-02-26', '0785660106', 3, '1766574071_images (6).jfif', '2025-12-24 11:01:11', 'Male', 'KABANO FELECIEN'),
(9, 'ABEWE NIYIBIZI', '2021-08-02', '0786161589', 3, '1766574147_download.jfif', '2025-12-24 11:02:27', 'Male', 'NIYIBIZI CHARLES'),
(15, 'NSHIMIYIMANA ASLAM JUNIOR', '2021-03-23', '0784455556', 3, '', '2026-01-04 09:09:54', 'Male', 'NSHIMIYIMANA RAMATHAN'),
(16, 'AKARIZA KETIA', '2021-03-12', '0788775008', 3, '', '2026-01-04 09:11:51', 'Female', 'MUSIRIKALE ESIDRAS'),
(17, 'NDAYISHIMIYE SALOMO', '2021-02-24', '0786219935', 3, '', '2026-01-04 09:13:39', 'Male', 'NIYITEGEKA PASCAL'),
(18, 'AGANZE BERIZE', '2021-01-15', '0783791163', 3, '', '2026-01-04 09:16:27', 'Female', 'HABIMANA JEAN PAUL'),
(19, 'NKWARI SUGIRA', '2020-05-12', '0788270820', 3, '', '2026-01-04 09:18:25', 'Male', 'NSABIMANA ALPHONSE'),
(20, 'AKARIZA ORNELLA RAMIYA', '2020-12-30', '0783005112', 3, '', '2026-01-04 09:20:25', 'Female', 'MATABARO AMANI'),
(21, 'IGANZE ERNEST', '2021-03-21', '0782336613', 3, '', '2026-01-04 09:23:36', 'Male', 'MURWANASHYAKA'),
(22, 'IRAKOZE PEACE', '2021-03-06', '0788342916', 3, '', '2026-01-04 09:26:12', 'Female', 'SINIBAGIWE DOMINIQUE'),
(23, 'NTAKIRUTIMANA RAISA', '2020-04-16', '0781006206', 3, '', '2026-01-04 09:27:31', 'Female', 'NTAMBARA AYUBU'),
(24, 'GISUBIZO SAMUEL', '2020-08-13', '0788479504', 3, '', '2026-01-04 09:29:00', 'Male', 'HAVUGIMANA'),
(25, 'INEZA JAYLA', '2021-07-09', '0784104928', 3, '', '2026-01-04 09:30:38', 'Female', 'MACUMI THEOPHENE'),
(26, 'IRANZI AHMED', '2021-08-14', '0789824183', 3, '', '2026-01-04 09:32:59', 'Male', 'NIYITEGEKA RAKIBU'),
(27, 'UMWARI HORONELA', '2020-08-15', '0780266254', 3, '', '2026-01-04 09:37:33', 'Female', 'UWIZEYIMANA RAFIKI'),
(28, 'IRASUBIZA HIRWA BLESSING', '2021-01-25', '0787794274', 3, '', '2026-01-04 09:59:17', 'Male', 'NZAYISENGA JEAN CLAUDE'),
(29, 'IRADUKUNDA REMY', '2020-08-11', '0782466326', 3, '', '2026-01-04 10:00:56', 'Male', 'NSHIMIYIMANA ADRIEN'),
(30, 'IRAKOZE JOVIA', '2020-11-04', '0783436106', 3, '', '2026-01-04 10:02:35', 'Female', 'SIRIKANE HALLELUYA'),
(31, 'MUCYO GANZA BRIAN', '2020-11-24', '0784112269', 3, '', '2026-01-04 10:05:03', 'Male', 'NYAMFURA JEANNETTE'),
(32, 'UMUTESI KARINE', '2020-10-16', '0703884072', 3, '', '2026-01-04 10:07:08', 'Female', 'NIYIBIZI EMMANUEL'),
(33, 'MUGISHA FISTO', '2020-11-08', '0784399073', 3, '', '2026-01-04 10:08:24', 'Male', 'TUYISENGE JEAN PIERRE'),
(34, 'KEZA CYUZUZO PASCALINE', '2020-11-04', '0785188582', 3, '', '2026-01-04 10:10:08', 'Female', 'MUSINIFI PASCAL'),
(35, 'ISIMBI KEZA NELIA', '2020-12-07', '0785818055', 3, '', '2026-01-04 10:12:28', 'Female', 'KAVAMAHANGA EMMANUEL'),
(36, 'ISHEJA OLUA YASENTA', '2020-10-09', '0784898456', 3, '', '2026-01-04 10:14:20', 'Female', 'NYANDWA THEOJENE'),
(37, 'KIRINDA KINA GAEL', '2020-11-25', '0783035551', 3, '', '2026-01-04 10:16:23', 'Male', 'KIRINDA MAISHA'),
(38, 'UWAJENEZA MARVELLE', '2020-10-20', '0787479883', 3, '', '2026-01-04 10:18:09', 'Female', 'SEBUHORO JEAN PIERRE'),
(39, 'AHIMANISHAKIYE NURUDINE', '2020-10-18', '0788730368', 3, '', '2026-01-04 10:20:06', 'Male', 'AHIMANISHAKIYE NURU'),
(40, 'NIYNZIMA ILFANI DESTE', '2021-07-14', '0788338145', 3, '', '2026-01-04 10:22:15', 'Male', 'NIYONZIMA ABUBAKAR'),
(41, 'ADACIRO HOLY', '2022-01-06', '0780572726', 1, '', '2026-01-04 10:25:34', 'Male', 'UMUTONI ROSE'),
(42, 'IKIREZI RAY RAYMONDI', '2022-06-15', '0785020500', 1, '', '2026-01-04 10:27:09', 'Female', 'NIYOMUGABO RAYMOND'),
(43, 'NTWARI HARVE', '2022-05-21', '0781827933', 1, '', '2026-01-04 10:28:54', 'Male', 'TUYISABE DIEQUE'),
(44, 'GASORO ANTETERE MERISSA', '2022-08-06', '0788270820', 1, '', '2026-01-04 10:30:55', 'Female', 'NSABIMANA ALPHONSE'),
(45, 'MUGISHA JUNIOR', '2022-08-20', '0798786016', 1, '', '2026-01-04 10:32:35', 'Male', 'HABIMANA MUSSA'),
(46, 'MWIZA KIRENGA ANAEL', '2022-08-02', '0784602340', 1, '', '2026-01-04 10:34:14', 'Female', 'NTAMBARA PRINCE'),
(47, 'IGANZE UWASE DALLEN', '2022-06-27', '0781377995', 1, '', '2026-01-04 10:35:53', 'Female', 'SIBOMANA EMMANUEL'),
(48, 'UHIRIWE VANESA', '2022-01-28', '0738269093', 1, '', '2026-01-04 10:37:26', 'Female', 'HAKIZIMANA JEAN BOSCO'),
(49, 'IRIZA JANA JOLIE', '2022-08-12', '0781903454', 1, '', '2026-01-04 10:38:53', 'Female', 'HATEGEKIMANA FELICIEN'),
(50, 'SHAMI BLAIZE BONEUR', '2022-02-27', '0791041632', 1, '', '2026-01-04 10:40:41', 'Male', 'TERERA INNOCENT'),
(51, 'KUNDWA CLEO WINNY', '2022-12-17', '0784629408', 1, '', '2026-01-04 10:42:14', 'Female', 'NSHIMIYIMANA'),
(52, 'IRADUKUNDA KIRY BRAYAN', '2022-05-14', '0782035296', 1, '', '2026-01-04 10:43:47', 'Male', 'NIYONCUTI PACIFIQUE'),
(53, 'GENZI NTWARI KENNEDY', '2022-06-19', '0786498967', 1, '', '2026-01-04 10:45:22', 'Male', 'DUSENGIMANA JEAN CLAUDE'),
(54, 'CYUSA NOLAN LACKSON', '2022-03-01', '0785495129', 1, '', '2026-01-04 10:47:25', 'Male', 'NDAGIJIMANA EMMANUEL'),
(55, 'HIRWA ENOS BRAYAN', '2022-12-13', '0783303483', 1, '', '2026-01-04 10:49:18', 'Male', 'MUSHIMIYIMANA VALENTINE'),
(56, 'AMAHIRWE NUR FARITUNI', '2022-01-25', '0781537545', 1, '', '2026-01-04 10:50:54', 'Female', 'BITWAYIKI EZAYAS'),
(57, 'KWIZERA FAHIM', '2022-04-02', '0795507631', 1, '', '2026-01-04 10:52:22', 'Male', 'NYIRANZABAHIMANA SHADIA'),
(58, 'MAWEMBI GANZA BRIGHTON', '2022-09-16', '0789111649', 1, '', '2026-01-04 10:54:16', 'Male', 'TWAGIRAYEZU JEAN CLAUDE'),
(59, 'MPAWENAYO IRERA ELLA', '2022-02-25', '0787700852', 1, '', '2026-01-04 10:57:33', 'Female', 'MPAWENAYO JULLE'),
(60, 'GANZA GABY BRAYAN', '2022-03-20', '0786599240', 1, '', '2026-01-04 10:59:12', 'Male', 'NIYOKWIZERA DAVID'),
(61, 'UMURERWA RITHA GAELLA', '2023-04-24', '0784898456', 1, '', '2026-01-04 11:01:21', 'Female', 'NYANDWI THEOGENE'),
(62, 'MUGISHA HAPPY', '2022-10-31', '0782099602', 1, '', '2026-01-04 11:03:22', 'Male', 'MUGISHA BONHEUR'),
(63, 'KWIZERA ASHIFAKI', '2023-03-13', '0786628604', 1, '', '2026-01-04 11:04:41', 'Male', 'BIZIMANA HABUBA'),
(64, 'INEZA ANGE', '2022-07-19', '0786747230', 1, '', '2026-01-04 11:05:50', 'Female', 'NIYOGAKIZA METUSELA'),
(65, 'MANZI BLEZE', '2021-03-16', '0785115540', 1, '', '2026-01-04 11:07:36', 'Male', 'INGABIRE FLORENCE'),
(66, 'HIRWA JOHN TERRY', '2023-01-08', '0788434968', 1, '', '2026-01-04 11:08:50', 'Male', 'NSANZUMUKIZA EMMANUEL'),
(67, 'ASHIMWE NEMEYINGABIRE RAMADHAN', '2023-04-14', '0785528072', 1, '', '2026-01-04 11:10:55', 'Male', 'NEMEYINKURU EVARISTE'),
(68, 'IGANZE KUNDWA BRUNELLA', '2022-03-06', '0786880455', 1, '', '2026-01-04 11:12:07', 'Female', 'IRANKUNDA AGNES'),
(69, 'IHIMBAZWE ELLA LAVINIA', '2023-02-01', '0783276375', 1, '', '2026-01-04 11:13:26', 'Female', 'HABINEZA FRANCOIS'),
(70, 'KAMIRWA SAFAMBA KESI', '2023-12-17', '0786431599', 1, '', '2026-01-04 11:15:03', 'Female', 'SAGAMBA JUSTE'),
(71, 'MUGENZI ALINE BEZA', '2022-12-15', '0788772962', 1, '', '2026-01-04 11:16:42', 'Female', 'MUGENZI JEAN BOSCO'),
(72, 'NTWARI KEVIN', '2023-02-26', '0785766627', 1, '', '2026-01-04 11:18:07', 'Male', 'NSABANYAGASANI EMMANUEL'),
(73, 'ISHIMWE JUNIOR SHALOM', '2022-08-13', '0785435123', 1, '', '2026-01-04 11:19:33', 'Male', 'NISHIMWE ELYSEE'),
(74, 'ISHIMWE DELICE EXONCE', '2022-12-23', '0787794274', 1, '', '2026-01-04 11:21:13', 'Female', 'NZAYISENGA JEAN CLAUDE'),
(75, 'NIYOTUBIKESHA JONATHA', '2023-03-08', '0790426651', 1, '', '2026-01-04 11:23:40', 'Male', 'NIYITEGEKA PASCAL'),
(76, 'INEZA SANO ', '2022-11-29', '0787984484', 1, '', '2026-01-04 11:25:13', 'Male', 'NIYONKURU JEAN BOSCO'),
(77, 'IMANIRAHARI JOVANI', '2022-08-22', '0782575062', 1, '', '2026-01-04 11:26:44', 'Male', 'MANIRAHARI HABIMANA'),
(78, 'NIYOYAVUZE BLESSING JEREMY', '2022-12-18', '0780515567', 1, '', '2026-01-04 11:28:09', 'Male', 'ICYISHAKA JEREMY'),
(79, 'AMIZERO SHIMA KERIA', '2023-10-13', '0785701550', 1, '', '2026-01-04 11:30:35', 'Female', 'NYABYENDA PATRICK'),
(80, 'IHIRWE AVILA MEGHAN', '2022-09-29', '0784857820', 1, '', '2026-01-04 11:32:12', 'Female', 'NGENDANANAYO AVIRA'),
(81, 'BIGWI MPAMBARA WHYLEN', '2023-08-25', '0788273907', 1, '', '2026-01-04 11:34:41', 'Male', 'MPAMBARA JEROME'),
(82, 'ISHIMWE CHRIS GAELL', '2021-10-14', '0786667761', 1, '', '2026-01-04 11:36:58', 'Male', 'NSHIMIYIMANA JUSELLE'),
(83, 'IZERE CHRIS EMMANUEL', '2022-06-17', '0784302373', 1, '', '2026-01-04 11:38:15', 'Male', 'NIYONSENGA EMMANUEL'),
(84, 'MUNEZERO CLEVER', '2023-04-01', '0795503225', 1, '', '2026-01-04 11:39:26', 'Male', 'SINZABAKIRA JEAN CLAUDE'),
(85, 'MPANO MIGEL YANUS', '2022-09-13', '0784400861', 1, '', '2026-01-04 11:40:33', 'Male', 'KETU CHANCE'),
(86, 'UWACU INEZA', '2022-05-06', '07874776010', 1, '', '2026-01-04 11:41:38', 'Female', 'NDAHIMANA JEAN PIERRE'),
(87, 'ISHIMWE JEINA', '2022-08-22', '0787933768', 1, '', '2026-01-04 11:42:46', 'Female', 'BAYINGANA EMMANUEL'),
(88, 'ISHIMWE JOYCE', '2019-09-16', '0788211954', 1, '', '2026-01-04 11:44:09', 'Female', 'MUGABE AMABRE'),
(89, 'NGANJI DANNY PRIORE', '2020-08-30', '0788797100', 1, '', '2026-01-04 11:45:46', 'Male', 'NYORIMANA DANIEL'),
(90, 'UKWISHAKA JAWIDU', '2023-06-02', '0783350878', 1, '', '2026-01-04 11:47:25', 'Male', 'MUJAWAMARIA YVETTE');

-- --------------------------------------------------------

--
-- Table structure for table `system_settings`
--

CREATE TABLE `system_settings` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(100) DEFAULT NULL,
  `setting_value` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `system_settings`
--

INSERT INTO `system_settings` (`id`, `setting_key`, `setting_value`) VALUES
(1, 'theme', 'dark'),
(2, 'language', 'en'),
(3, 'primary_color', '#0d6efd'),
(4, 'school_logo', 'logo.png');

-- --------------------------------------------------------

--
-- Table structure for table `teachers`
--

CREATE TABLE `teachers` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `admission_date` date DEFAULT NULL,
  `class_id` int(11) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `teachers`
--

INSERT INTO `teachers` (`id`, `user_id`, `full_name`, `gender`, `phone`, `dob`, `admission_date`, `class_id`, `photo`, `created_at`) VALUES
(8, 24, 'MANIRAGABA JEAN CLAUDE', 'Male', '0791231070', '1984-12-12', '2024-12-12', 2, '1766422286_stu_693064c95ead1.jpg', '2025-12-22 16:51:26'),
(9, 25, 'PACIFIQUE PASCAL', 'Male', '0791231070', '1984-12-12', '2024-12-12', 1, '1766574779_1766040393_images (3).jfif', '2025-12-24 11:11:58');

-- --------------------------------------------------------

--
-- Table structure for table `teacher_salary`
--

CREATE TABLE `teacher_salary` (
  `id` int(11) NOT NULL,
  `teacher_id` int(11) DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `month` varchar(20) DEFAULT NULL,
  `year` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `timetable`
--

CREATE TABLE `timetable` (
  `id` int(11) NOT NULL,
  `class_id` int(11) NOT NULL,
  `day` enum('Monday','Tuesday','Wednesday','Thursday','Friday') NOT NULL,
  `subject` varchar(50) NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','teacher') NOT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `photo` varchar(255) DEFAULT NULL,
  `theme` enum('light','dark') DEFAULT 'dark',
  `language` varchar(10) DEFAULT 'en'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `password`, `role`, `status`, `created_at`, `photo`, `theme`, `language`) VALUES
(24, NULL, 'pjpasito@gmail.com', '$2y$10$whGFXOWgOl6cLdVoh872AOBFELbdqkZ29i8wni9sO1rJ5ngHSP/Nq', 'admin', 'active', '2025-12-19 19:48:23', NULL, 'light', 'en'),
(25, NULL, 'pacifiquepascal2005@gmail.com', '$2y$10$pcvy9CIgD14MZC//o18B4.KVrxwAjEw2oao3cnoWmQ9BRxPkRxGNW', 'teacher', 'active', '2025-12-22 19:30:04', NULL, 'dark', 'en');

-- --------------------------------------------------------

--
-- Table structure for table `user_profiles`
--

CREATE TABLE `user_profiles` (
  `user_id` int(11) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `gender` enum('male','female','other') DEFAULT NULL,
  `avatar` varchar(255) DEFAULT 'default.png',
  `bio` text DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_profiles`
--

INSERT INTO `user_profiles` (`user_id`, `phone`, `address`, `gender`, `avatar`, `bio`, `updated_at`) VALUES
(24, NULL, NULL, NULL, 'default.png', NULL, '2025-12-23 13:13:31'),
(25, NULL, NULL, NULL, 'default.png', NULL, '2025-12-23 13:13:31');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `academic_terms`
--
ALTER TABLE `academic_terms`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `classes`
--
ALTER TABLE `classes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `fees`
--
ALTER TABLE `fees`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `finance`
--
ALTER TABLE `finance`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `receipt_no` (`receipt_no`),
  ADD KEY `fk_finance_student` (`student_id`);

--
-- Indexes for table `finances`
--
ALTER TABLE `finances`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `finance_payments`
--
ALTER TABLE `finance_payments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `finance_students`
--
ALTER TABLE `finance_students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `receipt_no` (`receipt_no`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `graduates`
--
ALTER TABLE `graduates`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `fee_id` (`fee_id`);

--
-- Indexes for table `reports`
--
ALTER TABLE `reports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_report_user` (`generated_by`);

--
-- Indexes for table `school_fees`
--
ALTER TABLE `school_fees`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_student_class` (`class_id`);

--
-- Indexes for table `system_settings`
--
ALTER TABLE `system_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Indexes for table `teachers`
--
ALTER TABLE `teachers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_teachers_user` (`user_id`);

--
-- Indexes for table `teacher_salary`
--
ALTER TABLE `teacher_salary`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `timetable`
--
ALTER TABLE `timetable`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_timetable_class` (`class_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `user_profiles`
--
ALTER TABLE `user_profiles`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `academic_terms`
--
ALTER TABLE `academic_terms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `announcements`
--
ALTER TABLE `announcements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `classes`
--
ALTER TABLE `classes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `fees`
--
ALTER TABLE `fees`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `finance`
--
ALTER TABLE `finance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `finances`
--
ALTER TABLE `finances`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `finance_payments`
--
ALTER TABLE `finance_payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `finance_students`
--
ALTER TABLE `finance_students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `graduates`
--
ALTER TABLE `graduates`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reports`
--
ALTER TABLE `reports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `school_fees`
--
ALTER TABLE `school_fees`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=91;

--
-- AUTO_INCREMENT for table `system_settings`
--
ALTER TABLE `system_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `teachers`
--
ALTER TABLE `teachers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `teacher_salary`
--
ALTER TABLE `teacher_salary`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `timetable`
--
ALTER TABLE `timetable`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `finance`
--
ALTER TABLE `finance`
  ADD CONSTRAINT `fk_finance_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `finances`
--
ALTER TABLE `finances`
  ADD CONSTRAINT `finances_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `finance_students`
--
ALTER TABLE `finance_students`
  ADD CONSTRAINT `finance_students_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`);

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `payments_ibfk_2` FOREIGN KEY (`fee_id`) REFERENCES `fees` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reports`
--
ALTER TABLE `reports`
  ADD CONSTRAINT `fk_report_user` FOREIGN KEY (`generated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `students`
--
ALTER TABLE `students`
  ADD CONSTRAINT `fk_student_class` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`);

--
-- Constraints for table `teachers`
--
ALTER TABLE `teachers`
  ADD CONSTRAINT `fk_teachers_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `timetable`
--
ALTER TABLE `timetable`
  ADD CONSTRAINT `fk_timetable_class` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_profiles`
--
ALTER TABLE `user_profiles`
  ADD CONSTRAINT `user_profiles_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
