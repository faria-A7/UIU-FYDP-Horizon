-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 12, 2023 at 07:33 AM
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
-- Database: `fydp`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(255) NOT NULL,
  `username` varchar(200) NOT NULL,
  `password` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(1, 'admin', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `application`
--

CREATE TABLE `application` (
  `id` int(255) NOT NULL,
  `gid` varchar(200) NOT NULL,
  `topic` varchar(200) NOT NULL,
  `supervisor1ID` varchar(50) NOT NULL,
  `supervisor2ID` varchar(20) NOT NULL,
  `supervisor3ID` varchar(20) NOT NULL,
  `status` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `application`
--

INSERT INTO `application` (`id`, `gid`, `topic`, `supervisor1ID`, `supervisor2ID`, `supervisor3ID`, `status`) VALUES
(1, '12', 'Deep Learning', '1', '2', '3', 'Pending'),
(2, '12', 'Agartala conspiracy case', '1', '3', '2', 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `assign`
--

CREATE TABLE `assign` (
  `id` int(255) NOT NULL,
  `gid` varchar(50) NOT NULL,
  `supervisor` varchar(30) NOT NULL,
  `supervisorid` varchar(50) NOT NULL,
  `status` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `assign`
--

INSERT INTO `assign` (`id`, `gid`, `supervisor`, `supervisorid`, `status`) VALUES
(5, '12', 'Suman Ahmed', '2', 'Accepted');

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` int(255) NOT NULL,
  `title` varchar(200) NOT NULL,
  `field` varchar(50) NOT NULL,
  `writes` varchar(5000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `blogs`
--

INSERT INTO `blogs` (`id`, `title`, `field`, `writes`) VALUES
(2, 'Blockchain assisted brain tumor prediction by using swin transformer', 'blockchain', 'The safe and effective storage and exchange of medical photographs is essential for the proper functioning of modern healthcare. However, older systems often encounter issues regarding data accessibility and security. This is the specific scenario where blockchain technology is applicable. Blockchain technology is most useful in this particular situation. The innovative nature of blockchain technology makes it an attractive solution to the persistent problems of data integrity, security, and interoperability. The findings of this study provide a thorough framework for healthcare organisations to use in the safe and distributed administration of medical pictures. The suggested solution solves important problems with storing, retrieving, and sharing sensitive medical imaging data by using the Ethereum blockchain with the help of the Hardhat network, IPFS storage, smart contracts, the Advanced Encryption Standard (AES), and access control methods. By utilising blockchain technology, the framework guarantees that medical photos are more secure, immutable, and traceable. Smart contracts govern access control, ensuring that only authorised individuals within the hospital or organisation can interact with the stored data. Data redundancy and resilience are enhanced by IPFS storage\'s increasing decentralisation. The combination of these technologies creates a strong solution that protects patient privacy and helps healthcare workers save time and operate more efficiently by giving them secure access to medical pictures. Within the framework of healthcare facilities\' medical image management, our research delves into the specifics of implementing a blockchain-based system, including its advantages. The results add to the continuing discussion about how blockchain technology can improve healthcare data management and security.'),
(3, 'Blockchain assisted brain tumor prediction by using swin transformer', 'machineLearning', 'ZongRen et al. present that [12] They are using the DenseTrans model to segment brain tumours more accurately by merging blockchain technology with the Swin Transformer. The combined effort highlights the significance of teamwork in addressing computer complexity by achieving higher accuracy in the Whole Tumour (WT) and Enhancing Tumour (ET) domains. DenseTrans is excellent in capturing long-distance relationships, improving segmentation accuracy, despite certain limits with regard to specificity and flexibility.\r\n'),
(4, 'Networking technology', 'networking', 'Meshram et al.\'s represent [13], The researchers present a brand-new technique for deep learning and Swin Transformers-based brain tumour diagnosis. Their method, which analyses about 31,000 MRI pictures, tries to increase the precision of medical imaging. With the help of an intuitive application, the suggested approach generates PDF reports for medical specialists as a cloud-based application programming interface. Although the study demonstrates the viability of the model and compares its performance, it is limited in its scope by not looking at a wider range of current methodologies.\r\n\r\n'),
(5, 'hwgqdtgsdvywv', 'networking', 'Hatamizadeh et al. proposed that [7] The researchers present a brand-new technique for deep learning and Swin Transformers-based brain tumour diagnosis. Their method, which analyses about 31,000 MRI pictures, tries to increase the precision of medical imaging. With the help of an intuitive application, the suggested approach generates PDF reports for medical specialists as a cloud-based application programming interface. Although the study demonstrates the viability of the model and compares its performance, it is limited in its scope by not looking at a wider range of current methodologies.\r\n\r\n');

-- --------------------------------------------------------

--
-- Table structure for table `faculty`
--

CREATE TABLE `faculty` (
  `id` int(255) NOT NULL,
  `name` varchar(200) NOT NULL,
  `email` varchar(200) NOT NULL,
  `field` varchar(200) NOT NULL,
  `password` varchar(5000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `faculty`
--

INSERT INTO `faculty` (`id`, `name`, `email`, `field`, `password`) VALUES
(1, 'Dr.Hasan Sarwar', 'hsarwar@cse.uiu.ac.bd', 'Deep Learning', '81dc9bdb52d04dc20036dbd8313ed055'),
(2, 'Suman Ahmed', 'sahmed@cse.uiu.ac.bd', 'Software Engineering', '81dc9bdb52d04dc20036dbd8313ed055'),
(3, 'Dr. Mohammad Nurul Huda', 'mnh@cse.uiu.ac.bd', 'Deep Learning', '81dc9bdb52d04dc20036dbd8313ed055');

-- --------------------------------------------------------

--
-- Table structure for table `groups`
--

CREATE TABLE `groups` (
  `id` int(255) NOT NULL,
  `sid` varchar(50) NOT NULL,
  `gname` varchar(200) NOT NULL,
  `limits` varchar(200) NOT NULL,
  `field` varchar(200) NOT NULL,
  `des` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `groups`
--

INSERT INTO `groups` (`id`, `sid`, `gname`, `limits`, `field`, `des`) VALUES
(12, '011201261', 'Griffyndor', '5', 'Machine Learning', 'We all the group members will give the best effort to publish the paper.'),
(14, '011201142', 'The Pirates ', '6', 'Networking ', 'We will work on the network based materials and we need dynamic members for that. '),
(15, '011201088', 'Hufflepuff ', '5', 'Blockchain', 'We need a dynamic group to bring out the best of the projects.'),
(16, '011201403', 'The Gladiators ', '6', 'Machine Learning ', 'We will work on the machine Learning based project and we need dynamic members for that. ');

-- --------------------------------------------------------

--
-- Table structure for table `members`
--

CREATE TABLE `members` (
  `id` int(255) NOT NULL,
  `gid` varchar(200) NOT NULL,
  `gname` varchar(200) NOT NULL,
  `memid` varchar(200) NOT NULL,
  `mname` varchar(200) NOT NULL,
  `topic` varchar(200) NOT NULL,
  `status` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `members`
--

INSERT INTO `members` (`id`, `gid`, `gname`, `memid`, `mname`, `topic`, `status`) VALUES
(13, '12', 'Griffyndor', '011201261', 'Habib Ahashan', 'Machine Learning', 'Accepted'),
(16, '12', 'Griffyndor', '011202135', 'Faria Akter', 'Machine Learning', 'Accepted'),
(18, '14', 'The Pirates ', '011201142', ' Israt Jahan Khan', 'Networking ', 'Accepted'),
(19, '15', 'Hufflepuff ', '011201088', ' Fashat Bin Faruk', 'Blockchain', 'Accepted'),
(20, '16', 'The Gladiators ', '011201403', ' Dibosh Rajbongshi', 'Machine Learning ', 'Accepted'),
(22, '12', 'Griffyndor', '011203023', 'Sabbir Hossain ', 'Machine Learning', 'Accepted'),
(23, '12', 'Griffyndor', '011201261', 'Habib Ahashan', 'Machine Learning', 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `msg`
--

CREATE TABLE `msg` (
  `id` int(255) NOT NULL,
  `gid` varchar(50) NOT NULL,
  `mentor` varchar(50) NOT NULL,
  `msg` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `msg`
--

INSERT INTO `msg` (`id`, `gid`, `mentor`, `msg`) VALUES
(2, '12', 'Suman Ahmed', 'In publishing and graphic design, Lorem ipsum is a placeholder text commonly used to demonstrate the visual form of a document or a typeface without relying on meaningful content. Lorem ipsum may be used as a placeholder before final copy is available');

-- --------------------------------------------------------

--
-- Table structure for table `notes`
--

CREATE TABLE `notes` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `group_id` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `progress`
--

CREATE TABLE `progress` (
  `id` int(255) NOT NULL,
  `gid` varchar(50) NOT NULL,
  `value` int(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `progress`
--

INSERT INTO `progress` (`id`, `gid`, `value`) VALUES
(5, '12', 70);

-- --------------------------------------------------------

--
-- Table structure for table `signup`
--

CREATE TABLE `signup` (
  `id` int(255) NOT NULL,
  `name` varchar(500) NOT NULL,
  `u_id` varchar(200) NOT NULL,
  `email` varchar(200) NOT NULL,
  `password` varchar(5000) NOT NULL,
  `verification_code` int(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `signup`
--

INSERT INTO `signup` (`id`, `name`, `u_id`, `email`, `password`, `verification_code`) VALUES
(18, 'Sonjoy Dey', '011202074', 'sdey202074@bscse.uiu.ac.bd', '81dc9bdb52d04dc20036dbd8313ed055', 0),
(19, ' Farhan Shahriar Alvi', '011192010', 'falvi192010@bscse.uiu.ac.bd', '81dc9bdb52d04dc20036dbd8313ed055', 0),
(20, 'Al-Momen Reyad', '011203011', 'areyad203011@bscse.uiu.ac.bd', '81dc9bdb52d04dc20036dbd8313ed055', 0),
(21, ' Masud Bhuiyan', '011183071', 'mbhuiyan183071@bscse.uiu.ac.bd', '81dc9bdb52d04dc20036dbd8313ed055', 0),
(22, 'Anas', '011203004', 'aosmani203004@bscse.uiu.ac.bd', '81dc9bdb52d04dc20036dbd8313ed055', 0),
(23, ' Md. Ariful Islam', '011191014', 'mislam191014@bscse.uiu.ac.bd', '81dc9bdb52d04dc20036dbd8313ed055', 0),
(24, ' Mobashera Israq', '011202275', 'misraq202275@bscse.uiu.ac.bd', '81dc9bdb52d04dc20036dbd8313ed055', 0),
(25, 'Sahadat Islam Evan', '011203030', 'sevan203030@bscse.uiu.ac.bd', '81dc9bdb52d04dc20036dbd8313ed055', 0),
(26, ' Most. Sumiya Yeasmin Labannya', '011192001', 'mlabannya192001@bscse.uiu.ac.bd', '81dc9bdb52d04dc20036dbd8313ed055', 0),
(27, ' Rafiul Hassan', '011193038', 'rhassan193038@bscse.uiu.ac.bd', '81dc9bdb52d04dc20036dbd8313ed055', 0),
(28, ' Ramisa Hossain', '011202337', 'rhossain202337@bscse.uiu.ac.bd', '81dc9bdb52d04dc20036dbd8313ed055', 0),
(29, 'Mir Akram', '011202265', 'makram202265@bscse.uiu.ac.bd', '81dc9bdb52d04dc20036dbd8313ed055', 0),
(30, 'Santi Brata Nath (Joy)', '011201230', 'snath201230@bscse.uiu.ac.bd', '050248cd2efad770e194ca0e12d44264', 0),
(31, 'Taimur Rahman', '011221427', 'trahman221427@bscse.uiu.ac.bd', '81dc9bdb52d04dc20036dbd8313ed055', 0),
(32, 'Mirza Shemin', '011183050', 'mshemin183050@bscse.uiu.ac.bd', '2c89109d42178de8a367c0228f169bf8', 0),
(35, ' Mithila Farjana', '011201127', 'mfarjana201127@bscse.uiu.ac.bd', '81dc9bdb52d04dc20036dbd8313ed055', 0),
(36, ' Md. Jubair Hossain Sheebly', '011183017', 'msheebly183017@bscse.uiu.ac.bd', '81dc9bdb52d04dc20036dbd8313ed055', 0),
(37, 'Shahariar Sarkar', '011201237', 'ssarkar201237@bscse.uiu.ac.bd', '81dc9bdb52d04dc20036dbd8313ed055', 0),
(38, ' Md.Abdul Kader', '011202244', 'mkader202244@bscse.uiu.ac.bd', '81dc9bdb52d04dc20036dbd8313ed055', 0),
(39, 'Md.Aman Ulla Faisal', '011192136', 'mfaisal192136@bscse.uiu.ac.bd', '81dc9bdb52d04dc20036dbd8313ed055', 0),
(40, 'Md.Arshadul Mokaddis', '011201260', 'mmokaddis201260@bscse.uiu.ac.bd', '81dc9bdb52d04dc20036dbd8313ed055', 0),
(41, ' Samira Raisha Ferdous', '011201334', 'sferdous201334@bscse.uiu.ac.bd', '81dc9bdb52d04dc20036dbd8313ed055', 0),
(42, 'Toufoque Eamam', '011203018', 'teamam203018@bscse.uiu.ac.bd', '81dc9bdb52d04dc20036dbd8313ed055', 0),
(43, ' Tasmima Hossain Jamim', '011201216', 'tjamim201216@bscse.uiu.ac.bd', '81dc9bdb52d04dc20036dbd8313ed055', 0),
(44, 'Md.Awinul Hoque Utsha', '011202163', 'mutsha202163@bscse.uiu.ac.bd', '81dc9bdb52d04dc20036dbd8313ed055', 0),
(45, 'Tun Tun U', '011193035', 'tu193035@bscse.uiu.ac.bd', '81dc9bdb52d04dc20036dbd8313ed055', 0),
(46, ' Umma Hani Mim', '011201068', 'umim201068@bscse.uiu.ac.bd', '81dc9bdb52d04dc20036dbd8313ed055', 0),
(47, 'Emon Karmokar', '011201386', 'ekarmoker201386@bscse.uiu.ac.bd', '81dc9bdb52d04dc20036dbd8313ed055', 0),
(48, ' Tarikuzzaman Tuhin', '011192003', 'ttuhin192003@bscse.uiu.ac.bd', '81dc9bdb52d04dc20036dbd8313ed055', 0),
(49, 'Taiyaba Taskin', '011162063', 'ttaskin162063@bscse.uiu.ac.bd', '81dc9bdb52d04dc20036dbd8313ed055', 0),
(50, ' Abdullah Al Noman', '011203043', 'anoman203043@bscse.uiu.ac.bd', '81dc9bdb52d04dc20036dbd8313ed055', 0),
(51, 'Susmita ', '011191188', 'sreia191188@bscse.uiu.ac.bd', '81dc9bdb52d04dc20036dbd8313ed055', 0),
(52, 'Nazmul Hoda', '011201224', 'nhoda201224@bscse.uiu.ac.bd', '81dc9bdb52d04dc20036dbd8313ed055', 0),
(53, 'Sumaiya Akter', '0112011069', 'sakhter201069@bscse.uiu.ac.bd', '81dc9bdb52d04dc20036dbd8313ed055', 0),
(54, ' Abu Hasib Muhammad Nanzil', '011192094', 'a192094@bscse.uiu.ac.bd', '81dc9bdb52d04dc20036dbd8313ed055', 0),
(55, 'Nur Islam Shourab', '011201318', 'nsahourab201318@bscse.uiu.ac.bd', '81dc9bdb52d04dc20036dbd8313ed055', 0),
(56, 'Mirza Hasan', '011201247', 'mhasan201247@bscse.uiu.ac.bd', '81dc9bdb52d04dc20036dbd8313ed055', 0),
(57, ' Amina Afroz', '011201391', 'aafroz201391@bscse.uiu.ac.bd', '81dc9bdb52d04dc20036dbd8313ed055', 0),
(58, 'Kabirul Hossain ', '011202026', 'mhossain202026@bscse.uiu.ac.bd', '81dc9bdb52d04dc20036dbd8313ed055', 0),
(59, 'Md.Sazzad Mazumder', '011201285', 'mmazumder201285@bscse.uiu.ac.bd', '81dc9bdb52d04dc20036dbd8313ed055', 0),
(60, ' Dhiman Mozumder', '011202286', 'dmozumder202286@bscse.uiu.ac.bd', '81dc9bdb52d04dc20036dbd8313ed055', 0),
(61, ' Dibosh Rajbongshi', '011201403', 'drajbongshi201403@bscse.uiu.ac.bd', '81dc9bdb52d04dc20036dbd8313ed055', 0),
(62, ' Fashat Bin Faruk', '011201088', 'ffaruk201088@bscse.uiu.ac.bd', '81dc9bdb52d04dc20036dbd8313ed055', 0),
(63, ' Israt Jahan Khan', '011201142', 'ikhan201142@bscse.uiu.ac.bd', '81dc9bdb52d04dc20036dbd8313ed055', 0),
(64, 'Md.Masud', '011193145', 'mmasud193145@bscse.uiu.ac.bd', '81dc9bdb52d04dc20036dbd8313ed055', 0),
(65, 'Mahamudul', '011193088', 'mhaque193088@bscse.uiu.ac.bd', '81dc9bdb52d04dc20036dbd8313ed055', 0),
(66, 'Tanvir Hasan', '011203033', 'thasan203033@bscse.uiu.ac.bd', '81dc9bdb52d04dc20036dbd8313ed055', 0),
(75, 'Habib Ahashan', '011201261', 'mhabib201261@bscse.uiu.ac.bd', '81dc9bdb52d04dc20036dbd8313ed055', 0),
(76, 'Pritam Gupta Jitu', '011202301', 'pgupta202301@bscse.uiu.ac.bd', '81dc9bdb52d04dc20036dbd8313ed055', 0),
(77, 'Faria Akter', '011202135', 'fakter202135@bscse.uiu.ac.bd', '81dc9bdb52d04dc20036dbd8313ed055', 0),
(78, 'Md.A Tareq', '011213171', 'mtareq213171@bscse.uiu.ac.bd', '81dc9bdb52d04dc20036dbd8313ed055', 0),
(79, 'Sabbir Hossain ', '011203023', 'msourav203023@bscse.uiu.ac.bd', '81dc9bdb52d04dc20036dbd8313ed055', 0),
(80, 'Habib', '0112003261', 'jahidmr75@gmail.com', '81dc9bdb52d04dc20036dbd8313ed055', 0);

-- --------------------------------------------------------

--
-- Table structure for table `smsg`
--

CREATE TABLE `smsg` (
  `id` int(255) NOT NULL,
  `gid` varchar(50) NOT NULL,
  `msgs` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `smsg`
--

INSERT INTO `smsg` (`id`, `gid`, `msgs`) VALUES
(1, '12', 'Hi'),
(2, '12', 'hello\r\n'),
(3, '12', 'hi');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `sid` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `department` varchar(255) NOT NULL,
  `aboutme` text NOT NULL,
  `completeproj` varchar(255) NOT NULL,
  `interests` text NOT NULL,
  `publication` varchar(255) NOT NULL,
  `profilePic` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `sid`, `name`, `email`, `department`, `aboutme`, `completeproj`, `interests`, `publication`, `profilePic`) VALUES
(2, '011201261', 'Habib Ahashan', 'mhabib201261@bscse.uiu.ac.bd', 'CSE', 'Hello, I am Habib', '5', 'Machine Learning', 'No Publication', 'uploads/397953743_2026364671080503_6259154799941894798_n.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `tprofile`
--

CREATE TABLE `tprofile` (
  `id` int(255) NOT NULL,
  `tid` varchar(50) NOT NULL,
  `biography` varchar(2000) NOT NULL,
  `education` varchar(2000) NOT NULL,
  `activities` varchar(2000) NOT NULL,
  `publication` varchar(2000) NOT NULL,
  `image_path` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tprofile`
--

INSERT INTO `tprofile` (`id`, `tid`, `biography`, `education`, `activities`, `publication`, `image_path`) VALUES
(3, '2', 'Consultancy (June’11 –Dec’2012): ATI Limited, Uttara, Dhaka  Responsibilities:  Worked as the process analyst in the different projects. Conducted IT Audit at BEPZA and RJSC (Register of Joint Stock Company) between July’11 to June’12 under world bank funded project. Design and determining the standard approaches for practicing Agile Methodology for developing different project. Consultancy (Jan’11 – July’11): Premium Web Cart, An outsourcing software company, 5rd Floor, House # 381, Road # 28, DOHS, Mohakhali,Dhaka-1212.     Responsibilities:  Design and determining the standard approaches for practicing Agile Methodology for developing different project. Worked as the process analyst in the different projects. Conducting the Technical Resources recruitment process    Consultancy (Jan’09 – Nov’09):Athena Software Associates Limited, An outsourcing software company, 3rd Floor, House # 47-72, Road # 08,Block # C, Niketon,Gulshan,Dhaka-1211.  Responsibilities:  Determining the standard approaches for practicing', 'PhD Researcher (cont. Dept. of CSE at Jahangir Nagar University, Savar Dhaka). PhD Researcher, Universite Lumiere Lyon 2, Lyon, France. (January 25, 2010 – November 24, 2010 )  M.Sc. Engg. in Computer Science and Engineering (CSE), Bangladesh University of Engineering and Technology (BUET), Dhaka, Bangladesh.  B.Sc. Engg. in Computer Science and Engineering (CSE), Bangladesh University of Engineering and Technology (BUET), Dhaka, 1997.  H.S.C. from Kushtia Govt. College with 1st Division, Jessore Board, 1990.  S.S.C. from Kushtia Zilla School with 1st Division, Jessore Board, 1988.', 'Artificial Intelligence, Machine Translation, Information Technology Audit, System Study, Process Analysis, Business Intelligence, Bangla Speech Recognition, Neural Networks, Optimization techniques (Ant Colony Optimization, Particle Swarm Optimization) etc..', 'Journals:  1. Foyzul Hasan, Rokibul Alam Kotwal, Suman Ahmmed, BKM Mizanur Rahman,Tasneem Halim and Mohammad Nurul Huda, “Gender Factor Supression for Bangla ASR,” “Information and Communication Technology”, Vol.22, No.1, 2013, International Journal of Tomography & Simulation, December 2012.  2. Faisal Muhammad Shah, Khairul Hasan, Mohammad Moinul Hoque, and Suman Ahmmed, “Architecture and Weight Optimization of ANN Using Sensitive Analysis and Adaptive Particle Swarm Optimization”, International Journal of Computer Science and Network Security, IJCSNS, vol.10, no.8, pp. 103–111, Aug. 2010.  3. Md. Khairul Hasan, Mohammad Asif Ashraf Khan, Suman Ahmmed,  and Ahmed Yousuf Saber, “An Efficient Hybrid Model to Load Forecasting”,International Journal of Computer Science and Network Security, IJCSNS, vol.10, no.8, pp. 61–68, Aug. 2010.  4. Suman Ahmmed, Khondaker Abdullah-Al-Mamun, Md. Monirul Islam “A Novel Algorithm for Designing Three Layered Artificial Neural Networks”, International Journal of Soft Computing,', 'uploads/sa.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `application`
--
ALTER TABLE `application`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `assign`
--
ALTER TABLE `assign`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `faculty`
--
ALTER TABLE `faculty`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `groups`
--
ALTER TABLE `groups`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `members`
--
ALTER TABLE `members`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `msg`
--
ALTER TABLE `msg`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notes`
--
ALTER TABLE `notes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `progress`
--
ALTER TABLE `progress`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `signup`
--
ALTER TABLE `signup`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `smsg`
--
ALTER TABLE `smsg`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tprofile`
--
ALTER TABLE `tprofile`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `application`
--
ALTER TABLE `application`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `assign`
--
ALTER TABLE `assign`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `faculty`
--
ALTER TABLE `faculty`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `groups`
--
ALTER TABLE `groups`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `members`
--
ALTER TABLE `members`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `msg`
--
ALTER TABLE `msg`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `notes`
--
ALTER TABLE `notes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `progress`
--
ALTER TABLE `progress`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `signup`
--
ALTER TABLE `signup`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=81;

--
-- AUTO_INCREMENT for table `smsg`
--
ALTER TABLE `smsg`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tprofile`
--
ALTER TABLE `tprofile`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
