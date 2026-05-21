-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 09, 2024 at 04:32 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `orione`
--

-- --------------------------------------------------------

--
-- Table structure for table `academic`
--

CREATE TABLE `academic` (
  `id` int(50) NOT NULL,
  `course` varchar(50) NOT NULL,
  `semester` varchar(50) NOT NULL,
  `th_email` varchar(80) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `academic`
--

INSERT INTO `academic` (`id`, `course`, `semester`, `th_email`) VALUES
(1, '5', '6', 'alana@gmail.com'),
(2, '5', '6', 'elsa@gmail.com'),
(3, '5', '6', 'josna@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `alumni`
--

CREATE TABLE `alumni` (
  `full_name` varchar(50) NOT NULL,
  `address` varchar(50) NOT NULL,
  `gender` varchar(10) NOT NULL,
  `dob` date NOT NULL,
  `age` varchar(20) NOT NULL,
  `blood` varchar(18) NOT NULL,
  `email` varchar(50) NOT NULL,
  `ph` varchar(12) NOT NULL,
  `password` varchar(20) NOT NULL,
  `confirm` varchar(30) NOT NULL,
  `year` year(4) NOT NULL,
  `course` varchar(30) NOT NULL,
  `img` varchar(50) NOT NULL DEFAULT 'default.png'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `alumni`
--

INSERT INTO `alumni` (`full_name`, `address`, `gender`, `dob`, `age`, `blood`, `email`, `ph`, `password`, `confirm`, `year`, `course`, `img`) VALUES
('Aparana Santhosh', 'vadakkunkarayil(h) maneed po.AArakunnam', 'Female', '2002-12-11', '23', 'AB+ve', 'aparana33@gmail.com', '9876545678', '5678', '5678', '2018', '1', 'default.png'),
('Archa vj', 'uranattu(h)kazakoottam, thiruvananthapuram', 'Female', '2001-03-21', '22', 'A+ve', 'archa@gmail.com', '9865324234', 'asdf', 'asdf', '2018', '4', 'default.png'),
('Bechu Benny', 'Substation kothamangalm', 'Male', '2002-03-12', '23', 'O+ve', 'bechuputh@gmail.com', '3456787654', 'bechu', 'bechu', '2018', '5', 'bechuputhgmailcom.jpg'),
('Enara vinod ', 'houses(H) eerattupetta ,muvattupuzha', 'Female', '2000-03-12', '22', 'B+ve', 'enara@gmail.com', '9873654879', 'asdf', 'asdf', '2017', '1', 'default.png'),
('Haifa Shahul', 'Puthedath(h) substation kothamangalam', 'Female', '2003-05-20', '22', 'A+ve', 'hayfaa@gamil.com', '3456787654', 'rahul', 'rahul', '2019', '1', 'default.png'),
('Haifa Shahul', 'Puthedath(h) substation kothamangalam', 'Female', '2003-05-20', '22', 'A+ve', 'hayfaa@gmail.com', '8797865654', 'rahul', 'rahul', '2019', '1', 'hayfaagmailcom.jpg'),
('Muhammad Sabith', 'puthedath(h) ,substation,kothamangalam,', 'Male', '2002-05-17', '21', 'A+ve', 'sabi@gmail.com', '7944549956', 'asdf', 'asdf', '2018', '5', 'default.png'),
('Sandra VK', 'kanjikkuzhiyil(h)south maraday', 'Female', '2004-03-12', '22', 'O+ve', 'sandra@gmail.com', '7896583247', 'asdf', 'asdf', '2019', '3', 'default.png');

-- --------------------------------------------------------

--
-- Table structure for table `announcement`
--

CREATE TABLE `announcement` (
  `id` int(11) NOT NULL,
  `title` varchar(40) NOT NULL,
  `des` varchar(50) NOT NULL,
  `time` timestamp NOT NULL DEFAULT current_timestamp(),
  `th_email` varchar(50) NOT NULL,
  `img` varchar(500) NOT NULL,
  `csid` int(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `announcement`
--

INSERT INTO `announcement` (`id`, `title`, `des`, `time`, `th_email`, `img`, `csid`) VALUES
(3, 'UNIT 1', 'Everyone should take a copy of this before next cl', '2024-01-09 14:23:34', 'elsa@gmail.com', '../uploads/class/class_3.jpg', 2),
(4, 'Program', 'Plz check the programs given provided', '2024-01-09 14:26:01', 'elsa@gmail.com', '../uploads/class/class_4.jpg', 2),
(5, 'Android unit 1 ', 'Everyone buy the Android text book, it is availabl', '2024-01-09 14:35:11', 'josna@gmail.com', '../uploads/class/class_5.png', 3),
(6, 'UNIT 1', 'Every one write notes on the book', '2024-01-09 14:40:56', 'alana@gmail.com', '../uploads/class/class_6.png', 1),
(7, 'CHAPTER EXAM', 'Tomorrow there will be a exam  about the first mod', '2024-01-09 14:45:07', 'alana@gmail.com', '../uploads/class/class_7.png', 1);

-- --------------------------------------------------------

--
-- Table structure for table `appraiser`
--

CREATE TABLE `appraiser` (
  `id` int(11) NOT NULL,
  `th_email` varchar(50) NOT NULL,
  `edate` date NOT NULL,
  `status` int(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appraiser`
--

INSERT INTO `appraiser` (`id`, `th_email`, `edate`, `status`) VALUES
(1, 'alana@gmail.com', '2024-01-27', 0),
(2, 'elsa@gmail.com', '2024-01-27', 1),
(3, 'josna@gmail.com', '2024-01-27', 1);

-- --------------------------------------------------------

--
-- Table structure for table `book`
--

CREATE TABLE `book` (
  `id` int(30) NOT NULL,
  `course` varchar(40) NOT NULL,
  `semester` varchar(40) NOT NULL,
  `subject` varchar(40) NOT NULL,
  `bookname` varchar(50) NOT NULL,
  `name` varchar(50) NOT NULL,
  `address` varchar(50) NOT NULL,
  `bemail` varchar(50) NOT NULL,
  `bphone` varchar(12) NOT NULL,
  `email` varchar(50) NOT NULL,
  `status` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `book`
--

INSERT INTO `book` (`id`, `course`, `semester`, `subject`, `bookname`, `name`, `address`, `bemail`, `bphone`, `email`, `status`) VALUES
(1, '1', '1', 'English', 'Fine Tune my English', 'Haifa Shahul', 'kothamangalam', 'hayfaa@gmail.com', '8765436587', 'hayfaa@gmail.com', '0'),
(2, '1', '4', 'Economics', 'Modern economics', 'Haifa Shahul', 'kothamangalam', 'hayfaa@gmail.com', '9387462437', 'hayfaa@gmail.com', '0'),
(3, '5', '3', 'Data Structure', 'Data Structures with C', 'Bechu kurian benny', 'kothamangalam', 'bechuputh@gmail.com', '9283673526', 'bechuputh@gmail.com', '0'),
(4, '5', '4', 'Linux', 'Linux Administration', 'Bechu kurian benny', 'kothamangalam', 'bechuputh@gmail.com', '9283673526', 'bechuputh@gmail.com', '0'),
(5, '1', '5', 'Accountancy', 'Financial Accounting', 'Haifa Shahul', 'kothamangalam', 'hayfaa@gmail.com', '9283673526', 'hayfaa@gmail.com', '2'),
(6, '1', '2', 'Business Studies', 'Business Economics II', 'Haifa Shahul', 'kothamangalam', 'hayfaa@gmail.com', '9283673526', 'hayfaa@gmail.com', '2'),
(7, '5', '4', 'PHP', 'Web programing using PHP', 'Bechu kurian benny', 'kathitgr(h)puthuppadi,kothamangalam', 'bechuputh@gmail.com', '9283673526', 'bechuputh@gmail.com', '0');

-- --------------------------------------------------------

--
-- Table structure for table `booking`
--

CREATE TABLE `booking` (
  `id` int(50) NOT NULL,
  `bookid` int(50) NOT NULL,
  `semail` varchar(50) NOT NULL,
  `status` int(40) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `booking`
--

INSERT INTO `booking` (`id`, `bookid`, `semail`, `status`) VALUES
(1, 5, 'rahulreji760@gmail.com', 2),
(2, 6, 'rahulreji760@gmail.com', 2),
(3, 1, 'rahulreji760@gmail.com', 1),
(4, 2, 'rahulreji760@gmail.com', 1);

-- --------------------------------------------------------

--
-- Table structure for table `classroom`
--

CREATE TABLE `classroom` (
  `cid` int(12) NOT NULL,
  `course` varchar(50) NOT NULL,
  `subject` varchar(50) NOT NULL,
  `th_email` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `classroom`
--

INSERT INTO `classroom` (`cid`, `course`, `subject`, `th_email`) VALUES
(1, '1', 'Data Mining', 'alana@gmail.com'),
(2, '2', 'CLOUD COMPUTING', 'elsa@gmail.com'),
(3, '3', 'ANDROID', 'josna@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `complaint`
--

CREATE TABLE `complaint` (
  `id` int(100) NOT NULL,
  `title` varchar(50) NOT NULL,
  `discription` varchar(1000) NOT NULL,
  `priority` varchar(40) NOT NULL,
  `date` varchar(60) NOT NULL,
  `email` varchar(40) NOT NULL,
  `reply` varchar(100) NOT NULL,
  `status` int(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `complaint`
--

INSERT INTO `complaint` (`id`, `title`, `discription`, `priority`, `date`, `email`, `reply`, `status`) VALUES
(1, 'Exam fees', 'When is the last day to pay exam fees', 'medium', '2024-01-02', 'rahulreji760@gmail.com', '0', 0),
(2, 'ID card', ' There is no ID card issued for me', 'high', '2024-01-02', 'rahulreji760@gmail.com', 'I will check it and inform you', 1),
(3, 'Documentation', 'When i should bind the documnets', 'low', '2024-01-02', 'joel@gmail.com', '0', 0),
(4, 'Record', 'There is no Records avalible on the store', 'high', '2024-01-02', 'jewel@gmail.com', 'There is a shortage of records, i will inform when it available', 1),
(5, 'RECORD AVALIABILITY', 'There is not enough records available in the store for students , 5th sem practical exam is coming soon!!!', 'medium', '2024-01-09', 'elsa@gmail.com', '0', 0),
(6, 'Computer Lab', 'There are some computers not functioning well in the computer lab, so there is not as much enough computers for students, please contact a technician.', 'high', '2024-01-09', 'josna@gmail.com', '0', 0),
(7, 'Tour', 'Can you issue us a date for our tour', 'low', '2024-01-09', 'rahulreji760@gmail.com', '0', 0);

-- --------------------------------------------------------

--
-- Table structure for table `course`
--

CREATE TABLE `course` (
  `course_id` int(11) NOT NULL,
  `course` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `course`
--

INSERT INTO `course` (`course_id`, `course`) VALUES
(1, 'B.Com Computer Applications'),
(2, 'B.Com Travel and Tourism'),
(3, 'B.Com Finance and Taxation'),
(4, 'BBA'),
(5, 'BCA'),
(6, 'M.Com Finance and Taxation');

-- --------------------------------------------------------

--
-- Table structure for table `event`
--

CREATE TABLE `event` (
  `eventid` int(100) NOT NULL,
  `title` varchar(30) NOT NULL,
  `venue` varchar(50) NOT NULL,
  `date` date NOT NULL,
  `stime` varchar(30) NOT NULL,
  `etime` varchar(30) NOT NULL,
  `instructions` varchar(80) NOT NULL,
  `coordinator` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `event`
--

INSERT INTO `event` (`eventid`, `title`, `venue`, `date`, `stime`, `etime`, `instructions`, `coordinator`) VALUES
(7, 'Republic Day', 'Bps piramadom', '2024-01-26', '10', '16', 'Every-one should be in uniform', 'Alaana Shaji (Computer)'),
(8, 'Onam', 'Bps piramadom', '2024-07-02', '11', '16', 'There will be a pookala malasaram and vadamvali , so every one practice well ', 'Josna Jose'),
(9, 'Anti Drug Day', 'Seminar HAll', '2024-05-26', '11', '17', 'SAY NO TO DRUGS !!', 'ELSA SABU (COMPUTER)'),
(10, 'Christmas 2023', 'Bps piramadom', '2023-12-21', '10', '22', 'There will be a competition for various items , carol,christmas tree, tablo,etc.', 'Mariya Sabu'),
(11, 'Deepavali', 'Bps piramadom', '2003-11-06', '12', '17', 'Happy deepavali', 'None'),
(12, 'National Sports day', 'Bps piramadom', '2023-11-26', '12', '17', 'All the Best', 'Alaana Shaji (Computer)'),
(13, 'Esperanza ', 'Bps piramadom', '2024-01-09', '13', '24', 'All are welcome', 'NSS volunteers '),
(14, 'Photography contest', 'Bps piramadom', '2024-01-09', '17', '24', 'All the best for everyone', 'Sheeja(Commerce)');

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

CREATE TABLE `login` (
  `email` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `usertype` int(50) NOT NULL,
  `status` int(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `login`
--

INSERT INTO `login` (`email`, `password`, `usertype`, `status`) VALUES
('abhi@gmail.com', 'asdf', 1, -1),
('abhinav@gmail.com', 'asdf', 1, -1),
('admin@gmail.com', 'a', 0, 1),
('alana@gmail.com', 'asdf', 2, 1),
('Anjali@gmail.com', 'asdf', 2, -1),
('aparana33@gmail.com', '5678', 3, 0),
('arathy@gmail.com', 'asdf', 1, -2),
('archa@gmail.com', 'asdf', 3, 0),
('bechuputh@gmail.com', 'bechu', 3, 1),
('elsa@gmail.com', 'asdf', 2, 1),
('enara@gmail.com', 'asdf', 3, -1),
('hayfaa@gmail.com', 'rahul', 3, 1),
('jewel@gmail.com', 'asdf', 1, 1),
('joel@gmail.com', 'asdf', 1, 1),
('josna@gmail.com', 'asdf', 2, 1),
('malavilka@gmail.com', 'asdf', 1, -1),
('rahu678@gmail.com', '5678', 1, 1),
('rahulreji760@gmail.com', 'poker', 1, 1),
('rony@gmail.com', 'asdf', 1, 0),
('sabi@gmail.com', 'asdf', 3, -2),
('sandra@gmail.com', 'asdf', 3, -1),
('sheeba@gmail.com', 'asdf', 2, -1),
('sheena@gmail.com', 'asdf', 2, -2),
('sinoj@gmail.com', 'asdf', 2, 1),
('vibil@gmail.com', 'asdf', 1, 1),
('vichu10@gmail.com', 'asdf', 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `question`
--

CREATE TABLE `question` (
  `id` int(11) NOT NULL,
  `appid` int(200) NOT NULL,
  `acid` int(200) NOT NULL,
  `q1` varchar(80) NOT NULL,
  `q2` varchar(80) NOT NULL,
  `q3` varchar(80) NOT NULL,
  `q4` varchar(80) NOT NULL,
  `q5` varchar(80) NOT NULL,
  `comm` varchar(200) NOT NULL,
  `s_email` varchar(40) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `question`
--

INSERT INTO `question` (`id`, `appid`, `acid`, `q1`, `q2`, `q3`, `q4`, `q5`, `comm`, `s_email`) VALUES
(1, 1, 1, '3', '3', '4', '2', '4', 'Good looking nice teacher', 'rahulreji760@gmail.com'),
(2, 2, 2, '4', '4', '4', '4', '4', 'Good responsible bold teacher', 'rahulreji760@gmail.com'),
(3, 3, 3, '4', '3', '4', '5', '5', 'Very nice teacher , just like a mother !!', 'rahulreji760@gmail.com'),
(4, 1, 1, '2', '3', '2', '2', '2', 'Average', 'jewel@gmail.com'),
(5, 2, 2, '4', '3', '5', '3', '5', 'GOOD Taecher', 'jewel@gmail.com'),
(6, 3, 3, '5', '5', '5', '5', '5', 'Very nice taecher, need teachers like this', 'jewel@gmail.com'),
(7, 2, 2, '5', '4', '4', '3', '4', 'Nice teacher', 'vibil@gmail.com'),
(8, 3, 3, '5', '5', '5', '5', '5', 'Very nice polite teacher', 'vibil@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `student`
--

CREATE TABLE `student` (
  `full_name` varchar(50) NOT NULL,
  `address` varchar(50) NOT NULL,
  `gender` varchar(10) NOT NULL,
  `dob` date NOT NULL,
  `blood` varchar(18) NOT NULL,
  `email` varchar(50) NOT NULL,
  `phone` varchar(12) NOT NULL,
  `password` varchar(30) NOT NULL,
  `confirm` varchar(30) NOT NULL,
  `course` varchar(20) NOT NULL,
  `semester` int(10) NOT NULL,
  `admno` varchar(50) NOT NULL,
  `img` varchar(500) NOT NULL DEFAULT 'default.png'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student`
--

INSERT INTO `student` (`full_name`, `address`, `gender`, `dob`, `blood`, `email`, `phone`, `password`, `confirm`, `course`, `semester`, `admno`, `img`) VALUES
('Abhirami suresh', 'uppelka(h), southmarady ,po,muvattupuzha', 'Female', '2003-01-23', 'B+ve', 'abhi@gmail.com', '9876557564', 'asdf', 'asdf', '2', 3, '7241', 'default.png'),
('Abhinav Tk', 'uranattu(h)kazakoottam, kollam,thuttaram', 'Male', '2000-02-04', 'B-ve', 'abhinav@gmail.com', '9847356666', 'asdf', 'asdf', '3', 5, '7240', 'default.png'),
('Aarathy Tk', 'kathitgr(h)puthuppadi,kothamangalam', 'Female', '2000-02-20', 'O+ve', 'arathy@gmail.com', '9847356666', 'asdf', 'asdf', '2', 3, '7820', 'default.png'),
('Jewel Skariya ', 'pazhakkulayil (h) chettikandanm pambakkuda', 'Female', '2003-06-04', 'AB+ve', 'jewel@gmail.com', '7306759463', 'asdf', 'asdf', '5', 6, '7221', 'jewelgmailcom.jpg'),
('Joel Shibu', 'kavarathn(h) mulamturutti ernakulam', 'Male', '2003-08-22', 'B+ve', 'joel@gmail.com', '9865576875', 'asdf', 'asdf', '5', 6, '7224', 'joelgmailcom.jpg'),
('Malavika Ms', 'kalthsirewdfw(h)Muvtattupuzha , ernakulam', 'Female', '2001-05-23', 'AB+ve', 'malavilka@gmail.com', '9867363583', 'asdf', 'asdf', '6', 4, '7242', 'default.png'),
('Rahul Reji', 'oolothi(h) oonakkoor periyappuram p.o', 'Male', '2002-09-19', 'O+ve', 'rahu678@gmail.com', '7306759463', '5678', '5678', '5', 6, '7218', 'default.png'),
('RAHUL REJI DAMODARN', 'Naduthottathil(h) south marady muvattupuzha', 'Male', '2003-11-06', 'A+ve', 'rahulreji760@gmail.com', '8137904013', 'poker', 'poker', '5', 6, '7200', 'rahulreji760gmailcom.jpg'),
('Rony sunil', 'pambakkuda ,686345', 'Male', '2003-11-02', 'AB+ve', 'rony@gmail.com', '8974386748', 'asdf', 'asdf', '5', 6, '7239', 'default.png'),
('Vibil Viji', 'nadaveettil(h) piravom', 'Male', '2004-04-04', 'O+ve', 'vibil@gmail.com', '6545464566', 'asdf', 'asdf', '5', 6, '7229', 'vibilgmailcom.jpg'),
('Abhishek Vishnu', 'piravom', 'Male', '2003-12-03', 'A+ve', 'vichu10@gmail.com', '9374637555', 'asdf', 'asdf', '5', 6, '7226', 'vichu10gmailcom.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `teacher`
--

CREATE TABLE `teacher` (
  `full_name` varchar(50) NOT NULL,
  `address` varchar(50) NOT NULL,
  `gender` varchar(10) NOT NULL,
  `dob` varchar(50) NOT NULL,
  `blood` varchar(30) NOT NULL,
  `email` varchar(50) NOT NULL,
  `phone` varchar(12) NOT NULL,
  `password` varchar(20) NOT NULL,
  `confirm` varchar(30) NOT NULL,
  `qualification` varchar(50) NOT NULL,
  `exp` varchar(80) NOT NULL,
  `ins` varchar(600) NOT NULL,
  `department` varchar(30) NOT NULL,
  `img` varchar(50) NOT NULL DEFAULT 'default.png'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `teacher`
--

INSERT INTO `teacher` (`full_name`, `address`, `gender`, `dob`, `blood`, `email`, `phone`, `password`, `confirm`, `qualification`, `exp`, `ins`, `department`, `img`) VALUES
('Alaana Shaji', 'kothamangalam', 'Female', '1998-12-12', 'O+ve', 'alana@gmail.com', '7456434376', 'asdf', 'asdf', 'MCA', '0', 'na', 'Computer', 'alanagmailcom.jpg'),
('Anjali MS', 'eeranattu(h) vyttila', 'Female', '1991-03-04', 'AB+ve', 'Anjali@gmail.com', '9485763557', 'asdf', 'asdf', 'BA LITARATURE', '0', 'na', 'English', 'default.png'),
('Elsa Sabu', 'puthefthul(h) vazhappillly', 'Female', '1996-12-23', 'AB+ve', 'elsa@gmail.com', '9865473843', 'asdf', 'asdf', 'MCA', '2', 'Puthuppadi, kothamangalam', 'Computer', 'elsagmailcom.jpg'),
('Josna Jose', 'piravom', 'Female', '1994-04-04', 'B+ve', 'josna@gmail.com', '9687679574', 'asdf', 'asdf', 'MCA', '0', 'na', 'Computer', 'default.png'),
('Sheeba gorge', 'cathappadi(h),north maraday', 'Female', '1992-12-23', 'B+ve', 'sheeba@gmail.com', '7627628532', 'asdf', 'asdf', 'M COM', '0', 'na', 'Business', 'default.png'),
('Sheena Gorge', 'chattanngadi,(h) south piravom', 'Female', '1989-02-21', 'O+ve', 'sheena@gmail.com', '9876352888', 'asdf', 'asdf', 'M COM', '3', 'Chandrithos Institution', 'Commerce', 'default.png'),
('Sinoj varkey', 'garhios(h) vazhappilly ,muvattupuzha', 'Male', '1996-03-02', 'A+ve', 'sinoj@gmail.com', '9378625388', 'asdf', 'asdf', 'M COM', '8', 'Marbasil,kothamangalam', 'Computer', 'default.png');

-- --------------------------------------------------------

--
-- Table structure for table `time`
--

CREATE TABLE `time` (
  `id` int(11) NOT NULL,
  `time` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `time`
--

INSERT INTO `time` (`id`, `time`) VALUES
(1, '00:00'),
(2, '01:00'),
(3, '02:00'),
(4, '03:00'),
(5, '04:00'),
(6, '05:00'),
(7, '06:00'),
(8, '07:00'),
(9, '08:00'),
(10, '09:00'),
(11, '10:00'),
(12, '11:00'),
(13, '12:00'),
(14, '13:00'),
(15, '14:00'),
(16, '15:00'),
(17, '16:00'),
(18, '17:00'),
(19, '18:00'),
(20, '19:00'),
(21, '20:00'),
(22, '21:00'),
(23, '22:00'),
(24, '23:00');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `academic`
--
ALTER TABLE `academic`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `alumni`
--
ALTER TABLE `alumni`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `announcement`
--
ALTER TABLE `announcement`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `appraiser`
--
ALTER TABLE `appraiser`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `book`
--
ALTER TABLE `book`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `booking`
--
ALTER TABLE `booking`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `classroom`
--
ALTER TABLE `classroom`
  ADD PRIMARY KEY (`cid`);

--
-- Indexes for table `complaint`
--
ALTER TABLE `complaint`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `course`
--
ALTER TABLE `course`
  ADD PRIMARY KEY (`course_id`);

--
-- Indexes for table `event`
--
ALTER TABLE `event`
  ADD PRIMARY KEY (`eventid`);

--
-- Indexes for table `login`
--
ALTER TABLE `login`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `question`
--
ALTER TABLE `question`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `student`
--
ALTER TABLE `student`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `teacher`
--
ALTER TABLE `teacher`
  ADD PRIMARY KEY (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `academic`
--
ALTER TABLE `academic`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `announcement`
--
ALTER TABLE `announcement`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `appraiser`
--
ALTER TABLE `appraiser`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `book`
--
ALTER TABLE `book`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `booking`
--
ALTER TABLE `booking`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `classroom`
--
ALTER TABLE `classroom`
  MODIFY `cid` int(12) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `complaint`
--
ALTER TABLE `complaint`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `course`
--
ALTER TABLE `course`
  MODIFY `course_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `event`
--
ALTER TABLE `event`
  MODIFY `eventid` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `question`
--
ALTER TABLE `question`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
