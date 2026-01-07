-- phpMyAdmin SQL Dump
-- version 5.1.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 21, 2022 at 10:42 AM
-- Server version: 10.4.24-MariaDB
-- PHP Version: 7.4.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `mena`
--

-- --------------------------------------------------------

--
-- Table structure for table `osssb_clients`
--

CREATE TABLE `osssb_clients` (
  `client_id` int(11) NOT NULL,
  `client_date_created` datetime NOT NULL,
  `client_date_modified` datetime NOT NULL,
  `client_name` varchar(100) DEFAULT NULL,
  `client_address_1` varchar(100) DEFAULT '',
  `client_address_2` varchar(100) DEFAULT '',
  `client_city` varchar(45) DEFAULT '',
  `client_state` varchar(35) DEFAULT '',
  `client_zip` varchar(15) DEFAULT '',
  `client_country` varchar(35) DEFAULT '',
  `client_phone` varchar(20) DEFAULT '',
  `client_fax` varchar(20) DEFAULT '',
  `client_mobile` varchar(20) DEFAULT '',
  `client_email` varchar(100) DEFAULT '',
  `client_web` varchar(100) DEFAULT '',
  `client_vat_id` varchar(100) NOT NULL DEFAULT '',
  `client_tax_code` varchar(100) NOT NULL DEFAULT '',
  `client_active` int(1) NOT NULL DEFAULT 1,
  `misc_client_name` varchar(200) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

--
-- Dumping data for table `osssb_clients`
--

INSERT INTO `osssb_clients` (`client_id`, `client_date_created`, `client_date_modified`, `client_name`, `client_address_1`, `client_address_2`, `client_city`, `client_state`, `client_zip`, `client_country`, `client_phone`, `client_fax`, `client_mobile`, `client_email`, `client_web`, `client_vat_id`, `client_tax_code`, `client_active`, `misc_client_name`) VALUES
(3, '2022-07-26 10:06:58', '2022-07-26 10:06:58', 'KL 12 D 8920', '', '', '', '', '', '', '', '', '', '', '', '', '', 1, NULL),
(4, '2022-07-26 10:07:46', '2022-07-26 10:07:46', 'KL 12 F 5138', '', '', '', '', '', '', '', '', '', '', '', '', '', 1, NULL),
(5, '2022-07-26 10:08:03', '2022-07-26 10:08:03', 'KL 13 J 8520', '', '', '', '', '', '', '', '', '', '', '', '', '', 1, NULL),
(6, '2022-07-26 10:08:33', '2022-07-26 10:08:33', 'KL 72 C 2569', '', '', '', '', '', '', '', '', '', '', '', '', '', 1, NULL),
(7, '2022-07-26 10:09:15', '2022-07-26 10:09:15', 'KL 64 J 665', '', '', '', '', '', '', '', '', '', '', '', '', '', 1, NULL),
(8, '2022-07-26 10:09:43', '2022-07-26 10:09:43', 'KL 72B 881', '', '', '', '', '', '', '', '', '', '', '', '', '', 1, NULL),
(9, '2022-07-26 10:10:04', '2022-07-26 10:10:04', 'KL 12 H 4703', '', '', '', '', '', '', '', '', '', '', '', '', '', 1, NULL),
(10, '2022-07-26 10:10:26', '2022-07-26 10:10:26', 'KL 12 D 7918', '', '', '', '', '', '', '', '', '', '', '', '', '', 1, NULL),
(11, '2022-07-26 10:10:46', '2022-07-26 10:10:46', 'PONNAMPETTA 6703', '', '', '', '', '', '', '', '', '', '', '', '', '', 1, NULL),
(12, '2022-07-26 10:11:05', '2022-07-26 10:11:05', 'THOLPETTY 8787', '', '', '', '', '', '', '', '', '', '', '', '', '', 1, NULL),
(13, '2022-07-26 10:11:46', '2022-07-26 10:11:46', 'SONA 6066', '', '', '', '', '', '', '', '', '', '', '', '', '', 1, NULL),
(14, '2022-07-26 10:12:02', '2022-07-26 10:12:02', 'KL 12F 5219', '', '', '', '', '', '', '', '', '', '', '', '', '', 1, NULL),
(15, '2022-07-26 10:12:17', '2022-07-26 10:12:17', 'KL 72 A 9788', '', '', '', '', '', '', '', '', '', '', '', '', '', 1, NULL),
(16, '2022-07-26 10:12:31', '2022-07-26 10:12:31', 'KL 72 B 6631', '', '', '', '', '', '', '', '', '', '', '', '', '', 1, NULL),
(17, '2022-11-11 23:21:09', '2022-11-11 23:21:09', NULL, '', '', '', '', '', '', '', '', '', '', '', '', '', 1, NULL),
(18, '2022-11-11 23:37:32', '2022-11-11 23:37:32', 'ressa', '', '', '', '', '', '', '', '', '', '', '', '', '', 1, NULL),
(19, '2022-11-11 23:39:37', '2022-11-11 23:39:37', 'KL 72 E 1', '', '', '', '', '', '', '', '', '', '', '', '', '', 1, NULL),
(20, '2022-11-11 23:46:48', '2022-11-11 23:46:48', 'test', '', '', '', '', '', '', '', '', '', '', '', '', '', 1, NULL),
(21, '2022-11-11 23:57:21', '2022-11-11 23:57:21', 'asdasff', '', '', '', '', '', '', '', '', '', '', '', '', '', 1, NULL),
(22, '2022-11-12 00:32:33', '2022-11-12 00:32:33', 'ssdadsadsadwq', '', '', '', '', '', '', '', '', '', '', '', '', '', 1, NULL),
(23, '2022-11-12 00:35:12', '2022-11-12 00:35:12', 'dsadsad', '', '', '', '', '', '', '', '', '', '', '', '', '', 1, NULL),
(24, '2022-11-12 05:35:17', '2022-11-12 05:35:17', 'qwefdh', '', '', '', '', '', '', '', '', '', '', '', '', '', 1, NULL),
(25, '2022-11-12 07:40:32', '2022-11-12 07:40:32', 'Tes Vehicle ', '', '', '', '', '', '', '', '', '', '', '', '', '', 1, NULL),
(26, '2022-11-12 07:42:04', '2022-11-12 07:42:04', 'Three Star', '', '', '', '', '', '', '', '', '', '', '', '', '', 1, NULL),
(27, '2022-11-12 07:51:15', '2022-11-12 07:51:15', 'kl 12 b 1233', '', '', '', '', '', '', '', '', '', '', '', '', '', 1, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `osssb_client_custom`
--

CREATE TABLE `osssb_client_custom` (
  `client_custom_id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

--
-- Dumping data for table `osssb_client_custom`
--

INSERT INTO `osssb_client_custom` (`client_custom_id`, `client_id`) VALUES
(3, 3),
(4, 4),
(5, 5),
(6, 6),
(7, 7),
(8, 8),
(9, 9),
(10, 10),
(11, 11),
(12, 12),
(13, 13),
(14, 14),
(15, 15),
(16, 16),
(17, 26);

-- --------------------------------------------------------

--
-- Table structure for table `osssb_client_notes`
--

CREATE TABLE `osssb_client_notes` (
  `client_note_id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `client_note_date` date NOT NULL,
  `client_note` longtext NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `osssb_custom_fields`
--

CREATE TABLE `osssb_custom_fields` (
  `custom_field_id` int(11) NOT NULL,
  `custom_field_table` varchar(35) NOT NULL,
  `custom_field_label` varchar(64) NOT NULL,
  `custom_field_column` varchar(64) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `osssb_email_templates`
--

CREATE TABLE `osssb_email_templates` (
  `email_template_id` int(11) NOT NULL,
  `email_template_title` varchar(255) NOT NULL,
  `email_template_type` varchar(255) DEFAULT NULL,
  `email_template_body` longtext NOT NULL,
  `email_template_subject` varchar(255) DEFAULT NULL,
  `email_template_from_name` varchar(255) DEFAULT NULL,
  `email_template_from_email` varchar(255) DEFAULT NULL,
  `email_template_cc` varchar(255) DEFAULT NULL,
  `email_template_bcc` varchar(255) DEFAULT NULL,
  `email_template_pdf_template` varchar(255) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `osssb_families`
--

CREATE TABLE `osssb_families` (
  `family_id` int(11) NOT NULL,
  `family_name` varchar(50) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

--
-- Dumping data for table `osssb_families`
--

INSERT INTO `osssb_families` (`family_id`, `family_name`) VALUES
(1, 'Midas Rubber'),
(2, 'Patch'),
(3, 'Labour'),
(4, 'JJ Rubber'),
(5, 'RM Rubber');

-- --------------------------------------------------------

--
-- Table structure for table `osssb_imports`
--

CREATE TABLE `osssb_imports` (
  `import_id` int(11) NOT NULL,
  `import_date` datetime NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `osssb_import_details`
--

CREATE TABLE `osssb_import_details` (
  `import_detail_id` int(11) NOT NULL,
  `import_id` int(11) NOT NULL,
  `import_lang_key` varchar(35) NOT NULL,
  `import_table_name` varchar(35) NOT NULL,
  `import_record_id` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `osssb_invoices`
--

CREATE TABLE `osssb_invoices` (
  `invoice_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `client_id` int(11) DEFAULT NULL,
  `invoice_group_id` int(11) NOT NULL,
  `invoice_status_id` tinyint(2) NOT NULL DEFAULT 1,
  `is_read_only` tinyint(1) DEFAULT NULL,
  `invoice_password` varchar(90) DEFAULT NULL,
  `invoice_date_created` date NOT NULL,
  `invoice_time_created` time NOT NULL DEFAULT '00:00:00',
  `invoice_date_modified` datetime NOT NULL,
  `invoice_date_due` date NOT NULL,
  `invoice_number` varchar(100) NOT NULL,
  `invoice_discount_amount` decimal(20,2) NOT NULL DEFAULT 0.00,
  `invoice_discount_percent` decimal(20,2) NOT NULL DEFAULT 0.00,
  `invoice_terms` longtext NOT NULL,
  `invoice_url_key` char(32) NOT NULL,
  `payment_method` int(11) NOT NULL DEFAULT 0,
  `creditinvoice_parent_id` int(11) DEFAULT NULL,
  `type` text DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

--
-- Dumping data for table `osssb_invoices`
--

INSERT INTO `osssb_invoices` (`invoice_id`, `user_id`, `client_id`, `invoice_group_id`, `invoice_status_id`, `is_read_only`, `invoice_password`, `invoice_date_created`, `invoice_time_created`, `invoice_date_modified`, `invoice_date_due`, `invoice_number`, `invoice_discount_amount`, `invoice_discount_percent`, `invoice_terms`, `invoice_url_key`, `payment_method`, `creditinvoice_parent_id`, `type`) VALUES
(5, 1, 3, 3, 4, 1, '', '2022-06-10', '10:17:51', '2022-07-26 10:25:04', '2022-07-01', '5', '0.00', '0.00', '0', 'm07d7xd0TnhYTcP', 0, NULL, NULL),
(6, 1, 4, 3, 4, 1, '', '2022-06-03', '10:19:08', '2022-07-26 10:23:14', '2022-07-01', '6', '0.00', '0.00', '0', 'njmCGrN1mkBVBJ9', 0, NULL, NULL),
(4, 1, 10, 3, 4, 1, '', '2022-06-01', '10:13:20', '2022-07-26 10:22:35', '2022-07-01', '4', '0.00', '0.00', '0', '74IM29qeVSE3fo5', 0, NULL, NULL),
(7, 1, 9, 3, 4, 1, '', '2022-06-08', '10:20:13', '2022-07-26 10:25:54', '2022-07-01', '7', '0.00', '0.00', '0', 'b4urNSlnDwi3L0o', 0, NULL, NULL),
(8, 1, 11, 3, 4, 1, '', '2022-06-06', '10:26:44', '2022-07-26 10:27:37', '2022-08-25', '8', '0.00', '0.00', '0', 'KA8CMxMvSWdCQf4', 0, NULL, NULL),
(9, 1, 12, 3, 4, 1, '', '2022-06-13', '10:28:40', '2022-07-26 10:29:21', '2022-07-13', '9', '0.00', '0.00', '0', 'xcbYEUanRGyRS9K', 0, NULL, NULL),
(10, 1, 5, 3, 4, 1, '', '2022-06-15', '10:30:02', '2022-07-26 10:30:45', '2022-07-15', '10', '0.00', '0.00', '0', 'Tw7wdPn5RhmlE7r', 0, NULL, NULL),
(11, 1, 7, 3, 4, 1, '', '2022-06-15', '10:30:55', '2022-07-26 10:31:29', '2022-07-15', '11', '0.00', '0.00', '0', 'X7LHJ5XF1of2qrt', 0, NULL, NULL),
(12, 1, 15, 3, 4, 1, '', '2022-06-18', '10:31:37', '2022-07-26 10:35:12', '2022-07-15', '12', '0.00', '0.00', '0', 'Cct6obDnZqqlI6F', 0, NULL, NULL),
(13, 1, 15, 3, 4, 1, '', '2022-06-18', '10:31:37', '2022-07-26 10:35:28', '2022-07-15', '13', '0.00', '0.00', '0', 'O1lKNvxl695AcwI', 0, NULL, NULL),
(14, 1, 13, 3, 4, 1, '', '2022-06-20', '10:33:51', '2022-07-26 10:34:32', '2022-07-20', '14', '0.00', '0.00', '0', '2W8e0c21Ql0gSkQ', 0, NULL, NULL),
(15, 1, 16, 3, 4, 1, '', '2022-06-22', '10:35:45', '2022-07-26 10:36:56', '2022-07-22', '15', '0.00', '0.00', '0', 'lw3A0sjGwmAGCUX', 0, NULL, NULL),
(16, 1, 8, 3, 4, 1, '', '2022-06-27', '10:37:22', '2022-07-26 10:38:07', '2022-07-27', '16', '0.00', '0.00', '0', 'x5mlE3yILj8M41a', 0, NULL, NULL),
(22, 1, 19, 3, 1, NULL, '', '2022-11-11', '23:39:11', '2022-11-11 23:43:54', '2022-12-11', '26', '0.00', '0.00', '0', 'kBN08JgYs2J5ul5', 0, NULL, NULL),
(23, 1, 20, 3, 1, NULL, '', '2022-11-11', '23:46:40', '2022-11-11 23:47:33', '2022-12-11', '27', '0.00', '0.00', '0', '54nHFXVFmMn8PWd', 0, NULL, NULL),
(24, 1, 21, 3, 1, NULL, NULL, '2022-11-11', '23:57:14', '2022-11-11 23:57:21', '2022-12-11', '28', '0.00', '0.00', '', 'nDJg0mHRVi5OOa6', 0, NULL, NULL),
(25, 1, 22, 3, 1, NULL, NULL, '2022-11-12', '00:32:28', '2022-11-12 00:32:33', '2022-12-12', '29', '0.00', '0.00', '', 'o9qii6EGV9dro8J', 0, NULL, NULL),
(26, 1, 23, 3, 1, NULL, '', '2022-11-12', '00:35:09', '2022-11-12 00:35:12', '2022-12-12', '30', '0.00', '0.00', '', '5lWyKNGmoyFQ86H', 0, NULL, NULL),
(27, 1, 24, 3, 1, NULL, NULL, '2022-11-12', '05:34:58', '2022-11-12 05:35:17', '2022-12-12', '31', '0.00', '0.00', '', 'Ox3p5lqCEGhUW4M', 0, NULL, NULL),
(28, 1, 25, 3, 1, NULL, NULL, '2022-11-12', '07:40:18', '2022-11-12 07:40:32', '2022-12-12', '32', '0.00', '0.00', '', 'SvYie5bXXFXYArY', 0, NULL, NULL),
(29, 1, 26, 3, 1, NULL, '', '2022-11-11', '07:48:50', '2022-11-12 07:49:03', '2022-12-11', '33', '0.00', '0.00', '', '14VFNhuHlFYT8LA', 0, NULL, NULL),
(30, 1, 27, 3, 1, NULL, '', '2022-11-11', '07:51:05', '2022-11-12 07:53:56', '2022-12-11', '34', '0.00', '0.00', '0', 'DMTvRkxzj6LePXS', 0, NULL, NULL),
(31, 1, 26, 3, 1, NULL, '', '2022-11-12', '07:55:09', '2022-11-12 08:11:17', '2022-12-12', '35', '0.00', '0.00', '0', 'PzRzLnNobeKHRrK', 0, NULL, NULL),
(32, 1, 21, 3, 1, NULL, '', '2022-11-12', '20:21:24', '2022-11-12 20:21:55', '2022-12-12', '36', '0.00', '0.00', '', '3qS0usP8HjIRMg3', 0, NULL, NULL),
(33, 1, 26, 3, 1, NULL, '', '2022-11-12', '20:48:43', '2022-11-12 20:48:55', '2022-12-12', '37', '0.00', '0.00', '', '1kzlEFENpvODEcL', 0, NULL, NULL),
(34, 1, 26, 3, 4, 1, '', '2022-11-14', '13:37:08', '2022-11-17 19:27:19', '2022-12-14', '38', '0.00', '0.00', '0', 'Ol72L7s9d1QShsV', 0, NULL, NULL),
(35, 1, 26, 3, 1, NULL, '', '2022-11-14', '10:03:06', '2022-11-17 10:03:20', '2022-12-14', '39', '0.00', '0.00', '', 'K2h5h50nChRsJXM', 0, NULL, NULL),
(36, 1, 26, 3, 4, 1, '', '2022-11-14', '19:28:21', '2022-11-17 19:37:30', '2022-12-14', '40', '0.00', '0.00', '0', 'oIWXGnHpy1ZHUiz', 0, NULL, NULL),
(37, 1, 26, 3, 1, NULL, '', '2022-11-14', '19:44:43', '2022-11-17 19:44:57', '2022-12-14', '41', '0.00', '0.00', '', 'OeSkvhLiCHmZj9Q', 0, NULL, NULL),
(38, 1, 21, 3, 1, NULL, '', '2022-11-14', '19:46:53', '2022-11-17 19:46:58', '2022-12-14', '42', '0.00', '0.00', '', 'wtPefbHzHipapsn', 0, NULL, NULL),
(39, 1, 21, 3, 1, NULL, '', '2022-11-14', '19:54:53', '2022-11-17 19:54:59', '2022-12-14', '43', '0.00', '0.00', '', 'Ifcl6XBbYeinXc7', 0, NULL, NULL),
(40, 1, 21, 3, 1, NULL, '', '2022-11-14', '20:01:45', '2022-11-18 21:25:22', '2022-12-14', '44', '0.00', '0.00', '0', '6F3XJqMBAUK4KDf', 0, NULL, 'Mena');

-- --------------------------------------------------------

--
-- Table structure for table `osssb_invoices_recurring`
--

CREATE TABLE `osssb_invoices_recurring` (
  `invoice_recurring_id` int(11) NOT NULL,
  `invoice_id` int(11) NOT NULL,
  `recur_start_date` date NOT NULL,
  `recur_end_date` date NOT NULL,
  `recur_frequency` char(2) NOT NULL,
  `recur_next_date` date NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `osssb_invoice_amounts`
--

CREATE TABLE `osssb_invoice_amounts` (
  `invoice_amount_id` int(11) NOT NULL,
  `invoice_id` int(11) NOT NULL,
  `invoice_sign` enum('1','-1') NOT NULL DEFAULT '1',
  `invoice_item_subtotal` decimal(20,2) DEFAULT NULL,
  `invoice_item_tax_total` decimal(20,2) DEFAULT NULL,
  `invoice_tax_total` decimal(20,2) DEFAULT NULL,
  `invoice_total` decimal(20,2) DEFAULT NULL,
  `invoice_paid` decimal(20,2) DEFAULT NULL,
  `invoice_balance` decimal(20,2) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

--
-- Dumping data for table `osssb_invoice_amounts`
--

INSERT INTO `osssb_invoice_amounts` (`invoice_amount_id`, `invoice_id`, `invoice_sign`, `invoice_item_subtotal`, `invoice_item_tax_total`, `invoice_tax_total`, `invoice_total`, `invoice_paid`, `invoice_balance`) VALUES
(4, 4, '1', '11520.00', '2073.60', '0.00', '13593.60', '13593.60', '0.00'),
(5, 5, '1', '28800.00', '5184.00', '0.00', '33984.00', '33984.00', '0.00'),
(6, 6, '1', '23000.00', '4140.00', '0.00', '27140.00', '27140.00', '0.00'),
(7, 7, '1', '13800.00', '2484.00', '0.00', '16284.00', '16284.00', '0.00'),
(8, 8, '1', '29000.00', '5220.00', '0.00', '34220.00', '34220.00', '0.00'),
(9, 9, '1', '36250.00', '6525.00', '0.00', '42775.00', '42775.00', '0.00'),
(10, 10, '1', '4800.00', '864.00', '0.00', '5664.00', '5664.00', '0.00'),
(11, 11, '1', '5750.00', '1035.00', '0.00', '6785.00', '6785.00', '0.00'),
(12, 12, '1', '3840.00', '691.20', '0.00', '4531.20', '4531.20', '0.00'),
(13, 13, '1', '3072.00', '552.96', '0.00', '3624.96', '3624.96', '0.00'),
(14, 14, '1', '2880.00', '518.40', '0.00', '3398.40', '3398.40', '0.00'),
(15, 15, '1', '5520.00', '993.60', '0.00', '6513.60', '6513.60', '0.00'),
(16, 16, '1', '6480.00', '1166.40', '0.00', '7646.40', '7646.40', '0.00'),
(25, 24, '1', NULL, NULL, NULL, NULL, NULL, NULL),
(23, 22, '1', '2230.00', '401.40', '0.00', '2631.40', '0.00', '2631.40'),
(24, 23, '1', '4370.00', '786.60', '0.00', '5156.60', '0.00', '5156.60'),
(26, 25, '1', NULL, NULL, NULL, NULL, NULL, NULL),
(27, 26, '1', NULL, NULL, NULL, NULL, NULL, NULL),
(28, 27, '1', NULL, NULL, NULL, NULL, NULL, NULL),
(29, 28, '1', NULL, NULL, NULL, NULL, NULL, NULL),
(30, 29, '1', NULL, NULL, NULL, NULL, NULL, NULL),
(31, 30, '1', '5760.00', '1036.80', '0.00', '6796.80', '0.00', '6796.80'),
(32, 31, '1', '8760.00', '1576.80', '0.00', '10336.80', '0.00', '10336.80'),
(33, 32, '1', NULL, NULL, NULL, NULL, NULL, NULL),
(34, 33, '1', NULL, NULL, NULL, NULL, NULL, NULL),
(35, 34, '1', '1895.65', '341.21', '0.00', '2236.86', '0.00', '2236.86'),
(36, 35, '1', NULL, NULL, NULL, NULL, NULL, NULL),
(37, 36, '1', '847.46', '152.54', '0.00', '1000.00', '0.00', '1000.00'),
(38, 37, '1', NULL, NULL, NULL, NULL, NULL, NULL),
(39, 38, '1', NULL, NULL, NULL, NULL, NULL, NULL),
(40, 39, '1', NULL, NULL, NULL, NULL, NULL, NULL),
(41, 40, '1', '8474.58', '1525.42', '0.00', '10000.00', '0.00', '10000.00');

-- --------------------------------------------------------

--
-- Table structure for table `osssb_invoice_custom`
--

CREATE TABLE `osssb_invoice_custom` (
  `invoice_custom_id` int(11) NOT NULL,
  `invoice_id` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

--
-- Dumping data for table `osssb_invoice_custom`
--

INSERT INTO `osssb_invoice_custom` (`invoice_custom_id`, `invoice_id`) VALUES
(2, 4),
(3, 5),
(4, 6),
(5, 7),
(6, 8),
(7, 9),
(8, 10),
(9, 11),
(10, 13),
(11, 12),
(12, 14),
(13, 15),
(14, 16);

-- --------------------------------------------------------

--
-- Table structure for table `osssb_invoice_groups`
--

CREATE TABLE `osssb_invoice_groups` (
  `invoice_group_id` int(11) NOT NULL,
  `invoice_group_name` varchar(50) NOT NULL DEFAULT '',
  `invoice_group_identifier_format` varchar(255) NOT NULL,
  `invoice_group_next_id` int(11) NOT NULL,
  `invoice_group_left_pad` int(2) NOT NULL DEFAULT 0
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

--
-- Dumping data for table `osssb_invoice_groups`
--

INSERT INTO `osssb_invoice_groups` (`invoice_group_id`, `invoice_group_name`, `invoice_group_identifier_format`, `invoice_group_next_id`, `invoice_group_left_pad`) VALUES
(3, 'Invoice Default', '{{{id}}}', 45, 0);

-- --------------------------------------------------------

--
-- Table structure for table `osssb_invoice_items`
--

CREATE TABLE `osssb_invoice_items` (
  `item_id` int(11) NOT NULL,
  `invoice_id` int(11) NOT NULL,
  `item_tax_rate_id` int(11) NOT NULL DEFAULT 0,
  `item_date_added` date NOT NULL,
  `item_name` varchar(100) NOT NULL,
  `item_description` longtext NOT NULL,
  `item_quantity` decimal(10,2) NOT NULL,
  `item_price` decimal(10,2) NOT NULL,
  `item_discount_amount` decimal(20,2) NOT NULL DEFAULT 0.00,
  `item_order` int(2) NOT NULL DEFAULT 0
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

--
-- Dumping data for table `osssb_invoice_items`
--

INSERT INTO `osssb_invoice_items` (`item_id`, `invoice_id`, `item_tax_rate_id`, `item_date_added`, `item_name`, `item_description`, `item_quantity`, `item_price`, `item_discount_amount`, `item_order`) VALUES
(5, 5, 1, '2022-07-26', 'Rubber-Midas', '', '120.00', '240.00', '0.00', 1),
(4, 4, 1, '2022-07-26', 'Rubber-Midas', '', '48.00', '240.00', '0.00', 1),
(27, 34, 1, '2022-11-17', 'Labour', 'Labour', '1.00', '423.73', '0.00', 3),
(9, 8, 1, '2022-07-26', 'Rubber-RM', '', '200.00', '145.00', '0.00', 1),
(8, 7, 1, '2022-07-26', 'Rubber Midas R2', '', '60.00', '230.00', '0.00', 1),
(10, 9, 1, '2022-07-26', 'Rubber-RM', '', '250.00', '145.00', '0.00', 1),
(11, 10, 1, '2022-07-26', 'Rubber-Midas', '', '20.00', '240.00', '0.00', 1),
(12, 11, 1, '2022-07-26', 'Rubber Midas R2', '', '25.00', '230.00', '0.00', 1),
(13, 13, 1, '2022-07-26', 'Rubber-Midas', '', '12.80', '240.00', '0.00', 1),
(14, 12, 1, '2022-07-26', 'Rubber-Midas', '', '16.00', '240.00', '0.00', 1),
(15, 14, 1, '2022-07-26', 'Rubber-Midas', '', '12.00', '240.00', '0.00', 1),
(16, 15, 1, '2022-07-26', 'Rubber-Midas', '', '23.00', '240.00', '0.00', 1),
(17, 16, 1, '2022-07-26', 'Rubber-Midas', '', '27.00', '240.00', '0.00', 1),
(18, 22, 1, '2022-11-11', 'Rubber - JJ', '', '10.00', '223.00', '0.00', 1),
(19, 23, 1, '2022-11-11', 'Rubber Midas R2', '', '19.00', '230.00', '0.00', 1),
(20, 30, 1, '2022-11-12', 'Rubber-Midas', '', '24.00', '240.00', '0.00', 1),
(21, 31, 1, '2022-11-12', 'Rubber-Midas', '', '24.00', '240.00', '0.00', 1),
(22, 31, 1, '2022-11-12', 'Labour', '', '1.00', '3000.00', '0.00', 2),
(25, 34, 1, '2022-11-17', 'Rubber - JJ', '', '1.00', '223.00', '0.00', 1),
(26, 34, 1, '2022-11-17', 'Labour', 'Labour', '1.00', '200.73', '0.00', 2),
(28, 34, 1, '2022-11-17', 'Labour', 'Labour', '1.00', '1048.19', '0.00', 4),
(35, 36, 1, '2022-11-17', 'Rubber - JJ', '', '1.00', '223.00', '0.00', 1),
(36, 36, 1, '2022-11-17', 'Labour', 'Labour', '1.00', '624.46', '0.00', 2),
(37, 40, 1, '2022-11-18', 'Rubber-Midas', '', '24.00', '240.00', '0.00', 1),
(40, 40, 1, '2022-11-18', 'Labour', 'Labour', '1.00', '2714.58', '0.00', 2);

-- --------------------------------------------------------

--
-- Table structure for table `osssb_invoice_item_amounts`
--

CREATE TABLE `osssb_invoice_item_amounts` (
  `item_amount_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `item_subtotal` decimal(20,2) DEFAULT NULL,
  `item_tax_total` decimal(20,2) DEFAULT NULL,
  `item_discount` decimal(20,2) NOT NULL DEFAULT 0.00,
  `item_total` decimal(20,2) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

--
-- Dumping data for table `osssb_invoice_item_amounts`
--

INSERT INTO `osssb_invoice_item_amounts` (`item_amount_id`, `item_id`, `item_subtotal`, `item_tax_total`, `item_discount`, `item_total`) VALUES
(5, 5, '28800.00', '5184.00', '0.00', '33984.00'),
(4, 4, '11520.00', '2073.60', '0.00', '13593.60'),
(26, 6, '0.00', '0.00', '0.00', '0.00'),
(9, 9, '29000.00', '5220.00', '0.00', '34220.00'),
(8, 8, '13800.00', '2484.00', '0.00', '16284.00'),
(10, 10, '36250.00', '6525.00', '0.00', '42775.00'),
(11, 11, '4800.00', '864.00', '0.00', '5664.00'),
(12, 12, '5750.00', '1035.00', '0.00', '6785.00'),
(13, 13, '3072.00', '552.96', '0.00', '3624.96'),
(14, 14, '3840.00', '691.20', '0.00', '4531.20'),
(15, 15, '2880.00', '518.40', '0.00', '3398.40'),
(16, 16, '5520.00', '993.60', '0.00', '6513.60'),
(17, 17, '6480.00', '1166.40', '0.00', '7646.40'),
(18, 18, '2230.00', '401.40', '0.00', '2631.40'),
(19, 19, '4370.00', '786.60', '0.00', '5156.60'),
(20, 20, '5760.00', '1036.80', '0.00', '6796.80'),
(21, 21, '5760.00', '1036.80', '0.00', '6796.80'),
(22, 22, '3000.00', '540.00', '0.00', '3540.00'),
(25, 25, '223.00', '40.14', '0.00', '263.14'),
(27, 26, '200.73', '36.13', '0.00', '236.86'),
(28, 27, '423.73', '76.27', '0.00', '500.00'),
(29, 28, '1048.19', '188.67', '0.00', '1236.86'),
(36, 35, '223.00', '40.14', '0.00', '263.14'),
(37, 36, '624.46', '112.40', '0.00', '736.86'),
(38, 37, '5760.00', '1036.80', '0.00', '6796.80'),
(41, 40, '2714.58', '488.62', '0.00', '3203.20');

-- --------------------------------------------------------

--
-- Table structure for table `osssb_invoice_tax_rates`
--

CREATE TABLE `osssb_invoice_tax_rates` (
  `invoice_tax_rate_id` int(11) NOT NULL,
  `invoice_id` int(11) NOT NULL,
  `tax_rate_id` int(11) NOT NULL,
  `include_item_tax` int(1) NOT NULL DEFAULT 0,
  `invoice_tax_rate_amount` decimal(10,2) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `osssb_item_lookups`
--

CREATE TABLE `osssb_item_lookups` (
  `item_lookup_id` int(11) NOT NULL,
  `item_name` varchar(100) NOT NULL DEFAULT '',
  `item_description` longtext NOT NULL,
  `item_price` decimal(10,2) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `osssb_merchant_responses`
--

CREATE TABLE `osssb_merchant_responses` (
  `merchant_response_id` int(11) NOT NULL,
  `invoice_id` int(11) NOT NULL,
  `merchant_response_date` date NOT NULL,
  `merchant_response_driver` varchar(35) NOT NULL,
  `merchant_response` varchar(255) NOT NULL,
  `merchant_response_reference` varchar(255) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `osssb_payments`
--

CREATE TABLE `osssb_payments` (
  `payment_id` int(11) NOT NULL,
  `invoice_id` int(11) NOT NULL,
  `payment_method_id` int(11) NOT NULL DEFAULT 0,
  `payment_date` date NOT NULL,
  `payment_amount` decimal(10,2) NOT NULL,
  `payment_note` longtext NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

--
-- Dumping data for table `osssb_payments`
--

INSERT INTO `osssb_payments` (`payment_id`, `invoice_id`, `payment_method_id`, `payment_date`, `payment_amount`, `payment_note`) VALUES
(2, 16, 0, '2022-07-26', '7646.40', ''),
(3, 15, 0, '2022-07-26', '6513.60', ''),
(4, 14, 0, '2022-07-26', '3398.40', ''),
(5, 13, 0, '2022-07-26', '3624.96', ''),
(6, 12, 0, '2022-07-26', '4531.20', ''),
(7, 11, 0, '2022-07-26', '6785.00', ''),
(8, 10, 0, '2022-07-26', '5664.00', ''),
(9, 9, 0, '2022-07-26', '42775.00', ''),
(10, 8, 0, '2022-07-26', '34220.00', ''),
(11, 7, 0, '2022-07-26', '16284.00', ''),
(12, 6, 0, '2022-07-26', '27140.00', ''),
(13, 5, 0, '2022-07-26', '33984.00', ''),
(14, 4, 0, '2022-07-26', '13593.60', '');

-- --------------------------------------------------------

--
-- Table structure for table `osssb_payment_custom`
--

CREATE TABLE `osssb_payment_custom` (
  `payment_custom_id` int(11) NOT NULL,
  `payment_id` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `osssb_payment_methods`
--

CREATE TABLE `osssb_payment_methods` (
  `payment_method_id` int(11) NOT NULL,
  `payment_method_name` varchar(35) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `osssb_products`
--

CREATE TABLE `osssb_products` (
  `product_id` int(11) NOT NULL,
  `family_id` int(11) NOT NULL,
  `product_sku` varchar(15) NOT NULL,
  `product_name` varchar(50) NOT NULL,
  `product_description` longtext NOT NULL,
  `product_price` float(10,2) NOT NULL,
  `purchase_price` float(10,2) NOT NULL,
  `tax_rate_id` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

--
-- Dumping data for table `osssb_products`
--

INSERT INTO `osssb_products` (`product_id`, `family_id`, `product_sku`, `product_name`, `product_description`, `product_price`, `purchase_price`, `tax_rate_id`) VALUES
(3, 1, 'PCTR-R2', 'Rubber Midas R2', '', 230.00, 228.81, 0),
(2, 1, 'PCTR-M9', 'Rubber-Midas', '', 240.00, 237.29, 0),
(4, 5, '4006', 'Rubber-RM', '', 145.00, 140.00, 0),
(5, 4, '40061000', 'Rubber - JJ', '', 223.00, 220.30, 0),
(6, 3, '001Labour', 'Labour', '', 1.00, 0.00, 0);

-- --------------------------------------------------------

--
-- Table structure for table `osssb_projects`
--

CREATE TABLE `osssb_projects` (
  `project_id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `project_name` varchar(150) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `osssb_quotes`
--

CREATE TABLE `osssb_quotes` (
  `quote_id` int(11) NOT NULL,
  `invoice_id` int(11) NOT NULL DEFAULT 0,
  `user_id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `invoice_group_id` int(11) NOT NULL,
  `quote_status_id` tinyint(2) NOT NULL DEFAULT 1,
  `quote_date_created` date NOT NULL,
  `quote_date_modified` datetime NOT NULL,
  `quote_date_expires` date NOT NULL,
  `quote_number` varchar(100) NOT NULL,
  `quote_discount_amount` decimal(20,2) NOT NULL DEFAULT 0.00,
  `quote_discount_percent` decimal(20,2) NOT NULL DEFAULT 0.00,
  `quote_url_key` char(32) NOT NULL,
  `quote_password` varchar(90) DEFAULT NULL,
  `notes` longtext DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `osssb_quote_amounts`
--

CREATE TABLE `osssb_quote_amounts` (
  `quote_amount_id` int(11) NOT NULL,
  `quote_id` int(11) NOT NULL,
  `quote_item_subtotal` decimal(20,2) DEFAULT NULL,
  `quote_item_tax_total` decimal(20,2) DEFAULT NULL,
  `quote_tax_total` decimal(20,2) DEFAULT NULL,
  `quote_total` decimal(20,2) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `osssb_quote_custom`
--

CREATE TABLE `osssb_quote_custom` (
  `quote_custom_id` int(11) NOT NULL,
  `quote_id` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `osssb_quote_items`
--

CREATE TABLE `osssb_quote_items` (
  `item_id` int(11) NOT NULL,
  `quote_id` int(11) NOT NULL,
  `item_tax_rate_id` int(11) NOT NULL,
  `item_date_added` date NOT NULL,
  `item_name` varchar(100) NOT NULL,
  `item_description` longtext NOT NULL,
  `item_quantity` decimal(10,2) NOT NULL,
  `item_price` decimal(10,2) NOT NULL,
  `item_discount_amount` decimal(20,2) NOT NULL DEFAULT 0.00,
  `item_order` int(2) NOT NULL DEFAULT 0
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `osssb_quote_item_amounts`
--

CREATE TABLE `osssb_quote_item_amounts` (
  `item_amount_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `item_subtotal` decimal(20,2) DEFAULT NULL,
  `item_tax_total` decimal(20,2) DEFAULT NULL,
  `item_discount` decimal(20,2) NOT NULL DEFAULT 0.00,
  `item_total` decimal(20,2) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `osssb_quote_tax_rates`
--

CREATE TABLE `osssb_quote_tax_rates` (
  `quote_tax_rate_id` int(11) NOT NULL,
  `quote_id` int(11) NOT NULL,
  `tax_rate_id` int(11) NOT NULL,
  `include_item_tax` int(1) NOT NULL DEFAULT 0,
  `quote_tax_rate_amount` decimal(10,2) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `osssb_settings`
--

CREATE TABLE `osssb_settings` (
  `setting_id` int(11) NOT NULL,
  `setting_key` varchar(50) NOT NULL,
  `setting_value` longtext NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

--
-- Dumping data for table `osssb_settings`
--

INSERT INTO `osssb_settings` (`setting_id`, `setting_key`, `setting_value`) VALUES
(19, 'default_language', 'english'),
(20, 'date_format', 'm/d/Y'),
(21, 'currency_symbol', 'Rs '),
(22, 'currency_symbol_placement', 'before'),
(23, 'invoices_due_after', '30'),
(24, 'quotes_expire_after', '15'),
(25, 'default_invoice_group', ''),
(26, 'default_quote_group', ''),
(27, 'thousands_separator', ','),
(28, 'decimal_point', '.'),
(29, 'cron_key', 'K0tTB4nMAdbo5DGQ'),
(30, 'tax_rate_decimal_places', '2'),
(31, 'pdf_invoice_template', 'default'),
(32, 'pdf_invoice_template_paid', 'default'),
(33, 'pdf_invoice_template_overdue', 'default'),
(34, 'pdf_quote_template', 'default'),
(35, 'public_invoice_template', 'default'),
(36, 'public_quote_template', 'default'),
(37, 'disable_sidebar', '1'),
(38, 'read_only_toggle', 'paid'),
(39, 'invoice_pre_password', ''),
(40, 'quote_pre_password', ''),
(41, 'email_pdf_attachment', '1'),
(42, 'first_day_of_week', '0'),
(43, 'default_country', ''),
(44, 'quote_overview_period', 'this-month'),
(45, 'invoice_overview_period', 'this-month'),
(46, 'disable_quickactions', '0'),
(47, 'default_list_limit', '15'),
(48, 'bcc_mails_to_admin', '0'),
(49, 'custom_title', 'Mena Tyre Crafts'),
(50, 'monospace_amounts', '0'),
(51, 'invoice_default_payment_method', ''),
(52, 'automatic_email_on_recur', '0'),
(53, 'mark_invoices_sent_pdf', '0'),
(54, 'default_invoice_terms', ''),
(55, 'email_invoice_template', ''),
(56, 'email_invoice_template_paid', ''),
(57, 'email_invoice_template_overdue', ''),
(58, 'pdf_invoice_footer', ''),
(59, 'mark_quotes_sent_pdf', '0'),
(60, 'default_quote_notes', ''),
(61, 'email_quote_template', ''),
(62, 'default_invoice_tax_rate', ''),
(63, 'default_include_item_tax', ''),
(64, 'default_item_tax_rate', ''),
(65, 'email_send_method', ''),
(66, 'smtp_server_address', ''),
(67, 'smtp_authentication', '0'),
(68, 'smtp_username', ''),
(69, 'smtp_password', 'A2cIblVvVTwCawNAAjBVZlYz'),
(70, 'smtp_port', ''),
(71, 'smtp_security', ''),
(72, 'merchant_enabled', '0'),
(73, 'merchant_driver', ''),
(74, 'merchant_test_mode', '0'),
(75, 'merchant_username', ''),
(76, 'merchant_signature', ''),
(77, 'merchant_currency_code', ''),
(78, 'online_payment_method', '');

-- --------------------------------------------------------

--
-- Table structure for table `osssb_tasks`
--

CREATE TABLE `osssb_tasks` (
  `task_id` int(11) NOT NULL,
  `project_id` int(11) NOT NULL,
  `task_name` varchar(50) NOT NULL,
  `task_description` longtext NOT NULL,
  `task_price` float(10,2) NOT NULL,
  `task_finish_date` date NOT NULL,
  `task_status` tinyint(1) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `osssb_tax_rates`
--

CREATE TABLE `osssb_tax_rates` (
  `tax_rate_id` int(11) NOT NULL,
  `tax_rate_name` varchar(60) NOT NULL,
  `tax_rate_percent` decimal(5,2) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

--
-- Dumping data for table `osssb_tax_rates`
--

INSERT INTO `osssb_tax_rates` (`tax_rate_id`, `tax_rate_name`, `tax_rate_percent`) VALUES
(1, 'GST', '18.00');

-- --------------------------------------------------------

--
-- Table structure for table `osssb_uploads`
--

CREATE TABLE `osssb_uploads` (
  `upload_id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `url_key` char(32) NOT NULL,
  `file_name_original` longtext NOT NULL,
  `file_name_new` longtext NOT NULL,
  `uploaded_date` date NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `osssb_users`
--

CREATE TABLE `osssb_users` (
  `user_id` int(11) NOT NULL,
  `user_type` int(1) NOT NULL DEFAULT 0,
  `user_active` tinyint(1) DEFAULT 1,
  `user_date_created` datetime NOT NULL,
  `user_date_modified` datetime NOT NULL,
  `user_name` varchar(100) DEFAULT '',
  `user_company` varchar(100) DEFAULT '',
  `user_address_1` varchar(100) DEFAULT '',
  `user_address_2` varchar(100) DEFAULT '',
  `user_city` varchar(45) DEFAULT '',
  `user_state` varchar(35) DEFAULT '',
  `user_zip` varchar(15) DEFAULT '',
  `user_country` varchar(35) DEFAULT '',
  `user_phone` varchar(20) DEFAULT '',
  `user_fax` varchar(20) DEFAULT '',
  `user_mobile` varchar(20) DEFAULT '',
  `user_email` varchar(100) NOT NULL,
  `user_password` varchar(60) NOT NULL,
  `user_web` varchar(100) DEFAULT '',
  `user_vat_id` varchar(100) NOT NULL DEFAULT '',
  `user_tax_code` varchar(100) NOT NULL DEFAULT '',
  `user_psalt` char(22) NOT NULL,
  `user_passwordreset_token` varchar(100) DEFAULT ''
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

--
-- Dumping data for table `osssb_users`
--

INSERT INTO `osssb_users` (`user_id`, `user_type`, `user_active`, `user_date_created`, `user_date_modified`, `user_name`, `user_company`, `user_address_1`, `user_address_2`, `user_city`, `user_state`, `user_zip`, `user_country`, `user_phone`, `user_fax`, `user_mobile`, `user_email`, `user_password`, `user_web`, `user_vat_id`, `user_tax_code`, `user_psalt`, `user_passwordreset_token`) VALUES
(1, 1, 1, '2022-05-10 19:56:32', '2022-05-10 19:56:32', 'Admin', '', '', '', '', '', '', '', '', '', '', 'admin@menatyrecrafts.com', '$2a$10$1eaff66351b7b23602019OXqRE5Nj2dE5t7I0nh/H0oXQFcJgMMuG', '', '', '', '1eaff66351b7b23602019b', '');

-- --------------------------------------------------------

--
-- Table structure for table `osssb_user_clients`
--

CREATE TABLE `osssb_user_clients` (
  `user_client_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `osssb_user_custom`
--

CREATE TABLE `osssb_user_custom` (
  `user_custom_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `osssb_versions`
--

CREATE TABLE `osssb_versions` (
  `version_id` int(11) NOT NULL,
  `version_date_applied` varchar(14) NOT NULL,
  `version_file` varchar(45) NOT NULL,
  `version_sql_errors` int(2) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

--
-- Dumping data for table `osssb_versions`
--

INSERT INTO `osssb_versions` (`version_id`, `version_date_applied`, `version_file`, `version_sql_errors`) VALUES
(1, '1652205304', '000_1.0.0.sql', 0),
(2, '1652205307', '001_1.0.1.sql', 0),
(3, '1652205307', '002_1.0.2.sql', 0),
(4, '1652205307', '003_1.1.0.sql', 0),
(5, '1652205307', '004_1.1.1.sql', 0),
(6, '1652205307', '005_1.1.2.sql', 0),
(7, '1652205307', '006_1.2.0.sql', 0),
(8, '1652205307', '007_1.2.1.sql', 0),
(9, '1652205307', '008_1.3.0.sql', 0),
(10, '1652205307', '009_1.3.1.sql', 0),
(11, '1652205307', '010_1.3.2.sql', 0),
(12, '1652205307', '011_1.3.3.sql', 0),
(13, '1652205308', '012_1.4.0.sql', 0),
(14, '1652205308', '013_1.4.1.sql', 0),
(15, '1652205308', '014_1.4.2.sql', 0),
(16, '1652205308', '015_1.4.3.sql', 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `osssb_clients`
--
ALTER TABLE `osssb_clients`
  ADD PRIMARY KEY (`client_id`),
  ADD KEY `client_active` (`client_active`);

--
-- Indexes for table `osssb_client_custom`
--
ALTER TABLE `osssb_client_custom`
  ADD PRIMARY KEY (`client_custom_id`),
  ADD KEY `client_id` (`client_id`);

--
-- Indexes for table `osssb_client_notes`
--
ALTER TABLE `osssb_client_notes`
  ADD PRIMARY KEY (`client_note_id`),
  ADD KEY `client_id` (`client_id`,`client_note_date`);

--
-- Indexes for table `osssb_custom_fields`
--
ALTER TABLE `osssb_custom_fields`
  ADD PRIMARY KEY (`custom_field_id`),
  ADD KEY `custom_field_table` (`custom_field_table`);

--
-- Indexes for table `osssb_email_templates`
--
ALTER TABLE `osssb_email_templates`
  ADD PRIMARY KEY (`email_template_id`);

--
-- Indexes for table `osssb_families`
--
ALTER TABLE `osssb_families`
  ADD PRIMARY KEY (`family_id`);

--
-- Indexes for table `osssb_imports`
--
ALTER TABLE `osssb_imports`
  ADD PRIMARY KEY (`import_id`);

--
-- Indexes for table `osssb_import_details`
--
ALTER TABLE `osssb_import_details`
  ADD PRIMARY KEY (`import_detail_id`),
  ADD KEY `import_id` (`import_id`,`import_record_id`);

--
-- Indexes for table `osssb_invoices`
--
ALTER TABLE `osssb_invoices`
  ADD PRIMARY KEY (`invoice_id`),
  ADD UNIQUE KEY `invoice_url_key` (`invoice_url_key`),
  ADD KEY `user_id` (`user_id`,`client_id`,`invoice_group_id`,`invoice_date_created`,`invoice_date_due`,`invoice_number`),
  ADD KEY `invoice_status_id` (`invoice_status_id`);

--
-- Indexes for table `osssb_invoices_recurring`
--
ALTER TABLE `osssb_invoices_recurring`
  ADD PRIMARY KEY (`invoice_recurring_id`),
  ADD KEY `invoice_id` (`invoice_id`);

--
-- Indexes for table `osssb_invoice_amounts`
--
ALTER TABLE `osssb_invoice_amounts`
  ADD PRIMARY KEY (`invoice_amount_id`),
  ADD KEY `invoice_id` (`invoice_id`),
  ADD KEY `invoice_paid` (`invoice_paid`,`invoice_balance`);

--
-- Indexes for table `osssb_invoice_custom`
--
ALTER TABLE `osssb_invoice_custom`
  ADD PRIMARY KEY (`invoice_custom_id`),
  ADD KEY `invoice_id` (`invoice_id`);

--
-- Indexes for table `osssb_invoice_groups`
--
ALTER TABLE `osssb_invoice_groups`
  ADD PRIMARY KEY (`invoice_group_id`),
  ADD KEY `invoice_group_next_id` (`invoice_group_next_id`),
  ADD KEY `invoice_group_left_pad` (`invoice_group_left_pad`);

--
-- Indexes for table `osssb_invoice_items`
--
ALTER TABLE `osssb_invoice_items`
  ADD PRIMARY KEY (`item_id`),
  ADD KEY `invoice_id` (`invoice_id`,`item_tax_rate_id`,`item_date_added`,`item_order`);

--
-- Indexes for table `osssb_invoice_item_amounts`
--
ALTER TABLE `osssb_invoice_item_amounts`
  ADD PRIMARY KEY (`item_amount_id`),
  ADD KEY `item_id` (`item_id`);

--
-- Indexes for table `osssb_invoice_tax_rates`
--
ALTER TABLE `osssb_invoice_tax_rates`
  ADD PRIMARY KEY (`invoice_tax_rate_id`),
  ADD KEY `invoice_id` (`invoice_id`,`tax_rate_id`);

--
-- Indexes for table `osssb_item_lookups`
--
ALTER TABLE `osssb_item_lookups`
  ADD PRIMARY KEY (`item_lookup_id`);

--
-- Indexes for table `osssb_merchant_responses`
--
ALTER TABLE `osssb_merchant_responses`
  ADD PRIMARY KEY (`merchant_response_id`),
  ADD KEY `merchant_response_date` (`merchant_response_date`),
  ADD KEY `invoice_id` (`invoice_id`);

--
-- Indexes for table `osssb_payments`
--
ALTER TABLE `osssb_payments`
  ADD PRIMARY KEY (`payment_id`),
  ADD KEY `invoice_id` (`invoice_id`),
  ADD KEY `payment_method_id` (`payment_method_id`),
  ADD KEY `payment_amount` (`payment_amount`);

--
-- Indexes for table `osssb_payment_custom`
--
ALTER TABLE `osssb_payment_custom`
  ADD PRIMARY KEY (`payment_custom_id`),
  ADD KEY `payment_id` (`payment_id`);

--
-- Indexes for table `osssb_payment_methods`
--
ALTER TABLE `osssb_payment_methods`
  ADD PRIMARY KEY (`payment_method_id`);

--
-- Indexes for table `osssb_products`
--
ALTER TABLE `osssb_products`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `osssb_projects`
--
ALTER TABLE `osssb_projects`
  ADD PRIMARY KEY (`project_id`);

--
-- Indexes for table `osssb_quotes`
--
ALTER TABLE `osssb_quotes`
  ADD PRIMARY KEY (`quote_id`),
  ADD KEY `user_id` (`user_id`,`client_id`,`invoice_group_id`,`quote_date_created`,`quote_date_expires`,`quote_number`),
  ADD KEY `invoice_id` (`invoice_id`),
  ADD KEY `quote_status_id` (`quote_status_id`);

--
-- Indexes for table `osssb_quote_amounts`
--
ALTER TABLE `osssb_quote_amounts`
  ADD PRIMARY KEY (`quote_amount_id`),
  ADD KEY `quote_id` (`quote_id`);

--
-- Indexes for table `osssb_quote_custom`
--
ALTER TABLE `osssb_quote_custom`
  ADD PRIMARY KEY (`quote_custom_id`),
  ADD KEY `quote_id` (`quote_id`);

--
-- Indexes for table `osssb_quote_items`
--
ALTER TABLE `osssb_quote_items`
  ADD PRIMARY KEY (`item_id`),
  ADD KEY `quote_id` (`quote_id`,`item_date_added`,`item_order`),
  ADD KEY `item_tax_rate_id` (`item_tax_rate_id`);

--
-- Indexes for table `osssb_quote_item_amounts`
--
ALTER TABLE `osssb_quote_item_amounts`
  ADD PRIMARY KEY (`item_amount_id`),
  ADD KEY `item_id` (`item_id`);

--
-- Indexes for table `osssb_quote_tax_rates`
--
ALTER TABLE `osssb_quote_tax_rates`
  ADD PRIMARY KEY (`quote_tax_rate_id`),
  ADD KEY `quote_id` (`quote_id`),
  ADD KEY `tax_rate_id` (`tax_rate_id`);

--
-- Indexes for table `osssb_settings`
--
ALTER TABLE `osssb_settings`
  ADD PRIMARY KEY (`setting_id`),
  ADD KEY `setting_key` (`setting_key`);

--
-- Indexes for table `osssb_tasks`
--
ALTER TABLE `osssb_tasks`
  ADD PRIMARY KEY (`task_id`);

--
-- Indexes for table `osssb_tax_rates`
--
ALTER TABLE `osssb_tax_rates`
  ADD PRIMARY KEY (`tax_rate_id`);

--
-- Indexes for table `osssb_uploads`
--
ALTER TABLE `osssb_uploads`
  ADD PRIMARY KEY (`upload_id`);

--
-- Indexes for table `osssb_users`
--
ALTER TABLE `osssb_users`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `osssb_user_clients`
--
ALTER TABLE `osssb_user_clients`
  ADD PRIMARY KEY (`user_client_id`),
  ADD KEY `user_id` (`user_id`,`client_id`);

--
-- Indexes for table `osssb_user_custom`
--
ALTER TABLE `osssb_user_custom`
  ADD PRIMARY KEY (`user_custom_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `osssb_versions`
--
ALTER TABLE `osssb_versions`
  ADD PRIMARY KEY (`version_id`),
  ADD KEY `version_date_applied` (`version_date_applied`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `osssb_clients`
--
ALTER TABLE `osssb_clients`
  MODIFY `client_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `osssb_client_custom`
--
ALTER TABLE `osssb_client_custom`
  MODIFY `client_custom_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `osssb_client_notes`
--
ALTER TABLE `osssb_client_notes`
  MODIFY `client_note_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `osssb_custom_fields`
--
ALTER TABLE `osssb_custom_fields`
  MODIFY `custom_field_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `osssb_email_templates`
--
ALTER TABLE `osssb_email_templates`
  MODIFY `email_template_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `osssb_families`
--
ALTER TABLE `osssb_families`
  MODIFY `family_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `osssb_imports`
--
ALTER TABLE `osssb_imports`
  MODIFY `import_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `osssb_import_details`
--
ALTER TABLE `osssb_import_details`
  MODIFY `import_detail_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `osssb_invoices`
--
ALTER TABLE `osssb_invoices`
  MODIFY `invoice_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `osssb_invoices_recurring`
--
ALTER TABLE `osssb_invoices_recurring`
  MODIFY `invoice_recurring_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `osssb_invoice_amounts`
--
ALTER TABLE `osssb_invoice_amounts`
  MODIFY `invoice_amount_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `osssb_invoice_custom`
--
ALTER TABLE `osssb_invoice_custom`
  MODIFY `invoice_custom_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `osssb_invoice_groups`
--
ALTER TABLE `osssb_invoice_groups`
  MODIFY `invoice_group_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `osssb_invoice_items`
--
ALTER TABLE `osssb_invoice_items`
  MODIFY `item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `osssb_invoice_item_amounts`
--
ALTER TABLE `osssb_invoice_item_amounts`
  MODIFY `item_amount_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `osssb_invoice_tax_rates`
--
ALTER TABLE `osssb_invoice_tax_rates`
  MODIFY `invoice_tax_rate_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `osssb_item_lookups`
--
ALTER TABLE `osssb_item_lookups`
  MODIFY `item_lookup_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `osssb_merchant_responses`
--
ALTER TABLE `osssb_merchant_responses`
  MODIFY `merchant_response_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `osssb_payments`
--
ALTER TABLE `osssb_payments`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `osssb_payment_custom`
--
ALTER TABLE `osssb_payment_custom`
  MODIFY `payment_custom_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `osssb_payment_methods`
--
ALTER TABLE `osssb_payment_methods`
  MODIFY `payment_method_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `osssb_products`
--
ALTER TABLE `osssb_products`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `osssb_projects`
--
ALTER TABLE `osssb_projects`
  MODIFY `project_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `osssb_quotes`
--
ALTER TABLE `osssb_quotes`
  MODIFY `quote_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `osssb_quote_amounts`
--
ALTER TABLE `osssb_quote_amounts`
  MODIFY `quote_amount_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `osssb_quote_custom`
--
ALTER TABLE `osssb_quote_custom`
  MODIFY `quote_custom_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `osssb_quote_items`
--
ALTER TABLE `osssb_quote_items`
  MODIFY `item_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `osssb_quote_item_amounts`
--
ALTER TABLE `osssb_quote_item_amounts`
  MODIFY `item_amount_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `osssb_quote_tax_rates`
--
ALTER TABLE `osssb_quote_tax_rates`
  MODIFY `quote_tax_rate_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `osssb_settings`
--
ALTER TABLE `osssb_settings`
  MODIFY `setting_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=79;

--
-- AUTO_INCREMENT for table `osssb_tasks`
--
ALTER TABLE `osssb_tasks`
  MODIFY `task_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `osssb_tax_rates`
--
ALTER TABLE `osssb_tax_rates`
  MODIFY `tax_rate_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `osssb_uploads`
--
ALTER TABLE `osssb_uploads`
  MODIFY `upload_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `osssb_users`
--
ALTER TABLE `osssb_users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `osssb_user_clients`
--
ALTER TABLE `osssb_user_clients`
  MODIFY `user_client_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `osssb_user_custom`
--
ALTER TABLE `osssb_user_custom`
  MODIFY `user_custom_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `osssb_versions`
--
ALTER TABLE `osssb_versions`
  MODIFY `version_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
