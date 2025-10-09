-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Oct 09, 2025 at 01:34 PM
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
-- Database: `coderush`
--

-- --------------------------------------------------------

--
-- Table structure for table `active_log`
--

CREATE TABLE `active_log` (
  `log_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `log_cat_id` int(11) NOT NULL,
  `log_desc` varchar(200) DEFAULT NULL,
  `log_time` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `active_login_log`
--

CREATE TABLE `active_login_log` (
  `login_id` int(11) NOT NULL,
  `login_date` date NOT NULL,
  `login_day` varchar(30) NOT NULL,
  `f_login_time` time NOT NULL,
  `l_login_time` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `category_student`
--

CREATE TABLE `category_student` (
  `id` int(11) NOT NULL,
  `sid` varchar(50) NOT NULL,
  `cname` varchar(200) NOT NULL,
  `cid` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `current_test`
--

CREATE TABLE `current_test` (
  `id` int(10) NOT NULL,
  `studentid` varchar(2000) NOT NULL,
  `examid` varchar(20) NOT NULL,
  `testcode` varchar(30) NOT NULL,
  `ques_no` int(5) NOT NULL,
  `question` varchar(200) NOT NULL,
  `img` varchar(200) DEFAULT NULL,
  `op1` varchar(200) NOT NULL,
  `op2` varchar(200) NOT NULL,
  `op3` varchar(200) NOT NULL,
  `op4` varchar(200) NOT NULL,
  `ans` varchar(200) NOT NULL,
  `student_ans` varchar(200) DEFAULT NULL,
  `code` varchar(700) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `exam_link`
--

CREATE TABLE `exam_link` (
  `id` int(11) NOT NULL,
  `examid` varchar(20) NOT NULL,
  `TC_NAME` varchar(500) NOT NULL,
  `noquestions` int(5) NOT NULL,
  `description` varchar(100) NOT NULL,
  `examdate` varchar(20) NOT NULL,
  `starttime` varchar(20) NOT NULL,
  `endtime` varchar(20) NOT NULL,
  `buffertime` int(5) NOT NULL,
  `duration` int(3) NOT NULL,
  `v_lock` varchar(5) NOT NULL,
  `category` int(11) NOT NULL DEFAULT 0 COMMENT '0 - All'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;


-- --------------------------------------------------------

--
-- Table structure for table `exam_result`
--

CREATE TABLE `exam_result` (
  `id` int(11) NOT NULL,
  `examcode` varchar(255) NOT NULL,
  `testcode` varchar(255) NOT NULL,
  `studentid` varchar(255) NOT NULL,
  `total_questions` int(11) NOT NULL,
  `right_answer` int(11) NOT NULL,
  `wrong_answer` int(11) NOT NULL,
  `skip_question` int(11) NOT NULL,
  `examdate` date NOT NULL,
  `submission_time` datetime NOT NULL,
  `marks` int(11) NOT NULL,
  `is_abs` int(11) NOT NULL DEFAULT 0 COMMENT '0-Present / 1-Absent',
  `status` int(11) DEFAULT 1 COMMENT '1- Evaluation in Progress | 2-Passed | 3-Failed'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `exam_result`
--

-- Table structure for table `logging_category`
--

CREATE TABLE `logging_category` (
  `log_cat_id` int(11) NOT NULL,
  `log_cat_name` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `logging_category`
--

INSERT INTO `logging_category` (`log_cat_id`, `log_cat_name`) VALUES
(1, 'Viewed Activity'),
(2, 'Logged In'),
(3, 'Logged Out');

-- --------------------------------------------------------

--
-- Table structure for table `logtable`
--

CREATE TABLE `logtable` (
  `logid` int(100) NOT NULL,
  `examid` varchar(50) NOT NULL,
  `examcode` varchar(50) NOT NULL,
  `sid` varchar(50) NOT NULL,
  `loginDate` varchar(20) NOT NULL,
  `loginTime` varchar(20) NOT NULL,
  `ipaddress` varchar(30) NOT NULL,
  `mac_address` varchar(300) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- --------------------------------------------------------

--
-- Table structure for table `student_test_answer`
--

CREATE TABLE `student_test_answer` (
  `id` int(10) NOT NULL,
  `studentid` varchar(2000) NOT NULL,
  `examid` varchar(500) NOT NULL,
  `testcode` varchar(500) NOT NULL,
  `ques_no` int(5) NOT NULL,
  `question` varchar(2000) NOT NULL,
  `img` varchar(2000) DEFAULT NULL,
  `op1` varchar(500) NOT NULL,
  `op2` varchar(500) NOT NULL,
  `op3` varchar(500) NOT NULL,
  `op4` varchar(500) NOT NULL,
  `ans` varchar(500) NOT NULL,
  `student_ans` varchar(500) DEFAULT NULL,
  `code` varchar(3000) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Table structure for table `tab_category`
--

CREATE TABLE `tab_category` (
  `C_ID` int(11) NOT NULL,
  `C_NAME` varchar(500) NOT NULL,
  `Description` varchar(1000) NOT NULL,
  `put_date` varchar(30) NOT NULL,
  `put_time` varchar(30) NOT NULL,
  `v_type` varchar(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Table structure for table `tab_mcq`
--

CREATE TABLE `tab_mcq` (
  `Q_ID` int(11) NOT NULL,
  `C_ID` int(11) NOT NULL,
  `U_ID` int(11) NOT NULL,
  `D_Level` varchar(10) NOT NULL,
  `Question` varchar(1000) NOT NULL,
  `code` varchar(2000) DEFAULT NULL,
  `ANS1` varchar(1000) NOT NULL,
  `ANS2` varchar(1000) NOT NULL,
  `ANS3` varchar(1000) NOT NULL,
  `ANS4` varchar(1000) NOT NULL,
  `CORRECT` varchar(1000) NOT NULL,
  `v_lock` varchar(5) NOT NULL,
  `put_date` varchar(12) NOT NULL,
  `put_time` varchar(15) NOT NULL,
  `img` varchar(200) DEFAULT '',
  `updated_time` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


--
-- Table structure for table `tab_modify`
--

CREATE TABLE `tab_modify` (
  `m_id` int(11) NOT NULL,
  `trans_id` int(11) NOT NULL,
  `transaction` varchar(50) NOT NULL,
  `trans_type` varchar(50) NOT NULL,
  `user_id` int(11) NOT NULL,
  `trans_date` varchar(50) NOT NULL,
  `trans_time` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tab_ques`
--

CREATE TABLE `tab_ques` (
  `Exam_Id` varchar(1000) NOT NULL,
  `Exam_type` varchar(500) NOT NULL,
  `q_level` varchar(50) NOT NULL,
  `q_type` varchar(100) NOT NULL,
  `Q_ID` int(11) NOT NULL,
  `Question` varchar(1000) NOT NULL,
  `CODE` varchar(3000) NOT NULL,
  `ANS1` varchar(1000) NOT NULL,
  `ANS2` varchar(1000) NOT NULL,
  `ANS3` varchar(1000) NOT NULL,
  `ANS4` varchar(1000) NOT NULL,
  `q_ans` varchar(1000) NOT NULL,
  `img` varchar(200) DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- Table structure for table `tab_testcat`
--

CREATE TABLE `tab_testcat` (
  `TC_ID` int(11) NOT NULL,
  `TC_NAME` varchar(500) NOT NULL,
  `Description` varchar(1000) NOT NULL,
  `put_date` varchar(30) NOT NULL,
  `put_time` varchar(30) NOT NULL,
  `v_type` varchar(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tab_testcat`
--

INSERT INTO `tab_testcat` (`TC_ID`, `TC_NAME`, `Description`, `put_date`, `put_time`, `v_type`) VALUES
(1, 'MCQ - MOCK - A', 'CODERUSH\'25 - MCQ MOCK SLOT(A)', '2025-10-02', '23:03:09 PM', 'v'),
(2, 'CODERUSH\'25 - ELM-A', 'MOCK\'25', '03/10/2025', '14:50:21 PM', 'v'),
(3, 'CODE (A) ELM - 1 ', 'MOCK\'25 - A1', '2025-10-08', '15:23:42 PM', 'v'),
(4, 'APTITUDE ', 'Logial,quantative', '2025-10-09', '15:52:55 PM', 'v');

-- --------------------------------------------------------

--
-- Table structure for table `tab_test_id`
--

CREATE TABLE `tab_test_id` (
  `E_id` int(100) NOT NULL,
  `Q_qty` int(5) NOT NULL,
  `Duration` int(5) NOT NULL,
  `Category` varchar(20) NOT NULL,
  `No_stu` int(5) NOT NULL,
  `E_date` varchar(20) NOT NULL,
  `E_time` varchar(30) NOT NULL,
  `v_type` varchar(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tab_userprof`
--

CREATE TABLE `tab_userprof` (
  `user_id` varchar(10) NOT NULL,
  `name` varchar(500) NOT NULL,
  `dept` varchar(500) NOT NULL,
  `admission_year` varchar(200) NOT NULL,
  `classroll` varchar(500) NOT NULL,
  `uniroll` varchar(500) NOT NULL,
  `email` varchar(500) NOT NULL,
  `pass` varchar(500) NOT NULL,
  `alt_phone` varchar(100) DEFAULT NULL,
  `photo` varchar(500) DEFAULT NULL,
  `user_type` varchar(200) NOT NULL,
  `v_lock` varchar(5) NOT NULL,
  `o_pass` varchar(200) NOT NULL DEFAULT '',
  `view_f` int(11) DEFAULT NULL COMMENT '0 - Newbie | 1 - Adult | NULL - Not Applicable'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Table structure for table `teacher_profile_req`
--

CREATE TABLE `teacher_profile_req` (
  `req_id` int(11) NOT NULL,
  `name` varchar(300) NOT NULL,
  `dept` varchar(300) NOT NULL,
  `admission_year` varchar(200) NOT NULL,
  `classroll` varchar(500) NOT NULL,
  `uniroll` varchar(300) NOT NULL,
  `email` varchar(300) NOT NULL,
  `pass` varchar(500) NOT NULL,
  `alt_phone` varchar(200) DEFAULT NULL,
  `photo` varchar(500) DEFAULT NULL,
  `user_type` varchar(200) NOT NULL,
  `v_lock` varchar(5) NOT NULL COMMENT 't-temporary | a - accepted | r - rejected',
  `requested_time` varchar(200) NOT NULL,
  `admin_action_time` varchar(200) DEFAULT NULL,
  `o_pass` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- --------------------------------------------------------

--
-- Table structure for table `test`
--

CREATE TABLE `test` (
  `code` varchar(2000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `test_link`
--

CREATE TABLE `test_link` (
  `id` int(11) NOT NULL,
  `examid` varchar(20) NOT NULL,
  `E_Type` varchar(1000) NOT NULL,
  `testcode` varchar(30) NOT NULL,
  `studentid` varchar(50) NOT NULL,
  `login_status` int(2) NOT NULL,
  `lock_status` int(2) NOT NULL,
  `completed` int(2) NOT NULL,
  `is_abs` int(11) DEFAULT 0 COMMENT '1-ABSENT/0-PRESENT'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;


--
-- Table structure for table `user_login`
--

CREATE TABLE `user_login` (
  `id` varchar(100) NOT NULL,
  `uname` varchar(100) NOT NULL,
  `upass` varchar(500) NOT NULL,
  `v_lock` varchar(5) NOT NULL,
  `user_type` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `active_log`
--
ALTER TABLE `active_log`
  ADD PRIMARY KEY (`log_id`);

--
-- Indexes for table `active_login_log`
--
ALTER TABLE `active_login_log`
  ADD PRIMARY KEY (`login_id`);

--
-- Indexes for table `category_student`
--
ALTER TABLE `category_student`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `current_test`
--
ALTER TABLE `current_test`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `exam_link`
--
ALTER TABLE `exam_link`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `exam_result`
--
ALTER TABLE `exam_result`
  ADD PRIMARY KEY (`id`),
  ADD KEY `studentid` (`studentid`),
  ADD KEY `examcode` (`examcode`),
  ADD KEY `testcode` (`testcode`);

--
-- Indexes for table `logging_category`
--
ALTER TABLE `logging_category`
  ADD PRIMARY KEY (`log_cat_id`);

--
-- Indexes for table `logtable`
--
ALTER TABLE `logtable`
  ADD PRIMARY KEY (`logid`);

--
-- Indexes for table `student_test_answer`
--
ALTER TABLE `student_test_answer`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tab_category`
--
ALTER TABLE `tab_category`
  ADD PRIMARY KEY (`C_ID`);

--
-- Indexes for table `tab_mcq`
--
ALTER TABLE `tab_mcq`
  ADD PRIMARY KEY (`Q_ID`);

--
-- Indexes for table `tab_modify`
--
ALTER TABLE `tab_modify`
  ADD PRIMARY KEY (`m_id`);

--
-- Indexes for table `tab_userprof`
--
ALTER TABLE `tab_userprof`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `teacher_profile_req`
--
ALTER TABLE `teacher_profile_req`
  ADD PRIMARY KEY (`req_id`);

--
-- Indexes for table `test_link`
--
ALTER TABLE `test_link`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_login`
--
ALTER TABLE `user_login`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `active_log`
--
ALTER TABLE `active_log`
  MODIFY `log_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `active_login_log`
--
ALTER TABLE `active_login_log`
  MODIFY `login_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `category_student`
--
ALTER TABLE `category_student`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=253;

--
-- AUTO_INCREMENT for table `current_test`
--
ALTER TABLE `current_test`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=305;

--
-- AUTO_INCREMENT for table `exam_link`
--
ALTER TABLE `exam_link`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `exam_result`
--
ALTER TABLE `exam_result`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `logging_category`
--
ALTER TABLE `logging_category`
  MODIFY `log_cat_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `logtable`
--
ALTER TABLE `logtable`
  MODIFY `logid` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT for table `student_test_answer`
--
ALTER TABLE `student_test_answer`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=167;

--
-- AUTO_INCREMENT for table `tab_mcq`
--
ALTER TABLE `tab_mcq`
  MODIFY `Q_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `tab_modify`
--
ALTER TABLE `tab_modify`
  MODIFY `m_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `teacher_profile_req`
--
ALTER TABLE `teacher_profile_req`
  MODIFY `req_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `test_link`
--
ALTER TABLE `test_link`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
