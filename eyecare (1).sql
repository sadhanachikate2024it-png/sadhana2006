-- phpMyAdmin SQL Dump
-- version 4.6.5.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 18, 2024 at 11:31 AM
-- Server version: 10.1.21-MariaDB
-- PHP Version: 5.6.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `eyecare`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `ID` int(11) NOT NULL,
  `USERNAME` varchar(100) NOT NULL,
  `PASSWORD` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`ID`, `USERNAME`, `PASSWORD`) VALUES
(1, 'admin', '123');

-- --------------------------------------------------------

--
-- Table structure for table `city`
--

CREATE TABLE `city` (
  `ID` int(11) NOT NULL,
  `cname` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `city`
--

INSERT INTO `city` (`ID`, `cname`) VALUES
(1, 'Latur'),
(2, 'pune'),
(3, 'mumbai'),
(5, 'Nashik'),
(6, 'kolhapur'),
(8, 'bid'),
(9, 'Ratnagiri'),
(10, 'Nanded'),
(11, 'Raigad'),
(12, 'Ausa'),
(13, 'Nagpur'),
(14, 'Ahmadnagar'),
(15, 'Parbhani'),
(16, 'Aurangabad'),
(17, 'Osmanbad'),
(18, 'chandrapur');

-- --------------------------------------------------------

--
-- Table structure for table `department`
--

CREATE TABLE `department` (
  `ID` int(11) NOT NULL,
  `DEP_NAME` varchar(100) NOT NULL,
  `HID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `department`
--

INSERT INTO `department` (`ID`, `DEP_NAME`, `HID`) VALUES
(1, 'vv', 3),
(3, 'Operation Department', 3),
(4, 'ECH opd', 3),
(7, 'OPD1', 2),
(8, 'Operation Department', 2);

-- --------------------------------------------------------

--
-- Table structure for table `doctor`
--

CREATE TABLE `doctor` (
  `ID` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `experience` varchar(100) NOT NULL,
  `addhar` bigint(20) NOT NULL,
  `join_date` date NOT NULL,
  `gender` varchar(50) NOT NULL,
  `address` varchar(200) NOT NULL,
  `mobile` bigint(20) NOT NULL,
  `img` varchar(200) NOT NULL,
  `HID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `doctor`
--

INSERT INTO `doctor` (`ID`, `name`, `email`, `experience`, `addhar`, `join_date`, `gender`, `address`, `mobile`, `img`, `HID`) VALUES
(1, 'n', '', '', 0, '0000-00-00', 'Male', '', 0, '', 4),
(5, 'sonali Kalme', 'sm@gmail.com', '3years', 958429532, '2020-02-05', 'Female', 'latur', 5468421, 'upload/5_doctor.png', 2),
(6, 'Satish Mane', 'sm@gmail.com', '3years', 958429532, '2023-08-17', 'Male', 'pune', 546842164, 'upload/6_doctor.png', 2),
(7, 'Seema Rathi', 'seema@gmail.com', '2 years', 88766553463, '2021-04-12', 'Female', 'latur', 4356789009, 'upload/7_doctor.png', 2),
(8, 'Sanvi Patil', 'patil123@gmail.com', '4years', 564894511, '2021-06-08', 'Female', 'Pune', 7468574186, 'upload/8_doctor.png', 2);

-- --------------------------------------------------------

--
-- Table structure for table `hospital1`
--

CREATE TABLE `hospital1` (
  `ID` int(11) NOT NULL,
  `o_name` varchar(100) NOT NULL,
  `o_dob` date NOT NULL,
  `o_email` varchar(100) NOT NULL,
  `o_mob` bigint(20) NOT NULL,
  `o_addhar` bigint(20) NOT NULL,
  `o_gender` varchar(50) NOT NULL,
  `o_address` varchar(200) NOT NULL,
  `o_pan` bigint(20) NOT NULL,
  `h_name` varchar(200) NOT NULL,
  `h_city` int(11) NOT NULL,
  `h_mob` bigint(20) NOT NULL,
  `edate` date NOT NULL,
  `h_email` varchar(100) NOT NULL,
  `h_uname` varchar(100) NOT NULL,
  `h_password` varchar(100) NOT NULL,
  `himage` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `hospital1`
--

INSERT INTO `hospital1` (`ID`, `o_name`, `o_dob`, `o_email`, `o_mob`, `o_addhar`, `o_gender`, `o_address`, `o_pan`, `h_name`, `h_city`, `h_mob`, `edate`, `h_email`, `h_uname`, `h_password`, `himage`) VALUES
(2, 'Sakshi More madam', '2024-02-06', 'sk@gmail.com', 556888555, 565656, 'Female', 'pune', 78787787, 'SJ Hospital', 2, 23222223, '2024-02-07', 'ss@gmail.com', 'sk', 'sk', 'upload/2_hospital.png'),
(3, 'Sandhya Madam', '2024-02-27', 'san42@gmail.com', 8698915611, 78878877, 'Female', 'warwanti', 778787, 'LIFE CARE HOSPITAL', 1, 223233, '2024-12-31', 'sf@fmail.com', 'san', 'san', 'upload/3_hospital.png'),
(4, 'Rambhau Sheth', '2024-02-14', 'ss@gmail.com', 56655, 56656, 'Male', 'mumbai', 4544544545, 'Sahara Hospital', 1, 23232222, '2024-02-27', 'sahara@gmail.com', 'sahara', '', 'upload/4_hospital.png'),
(5, 'POOJA  Shaha', '2024-02-06', 'sahara@gmail.com', 23232222, 545454454, 'Female', 'latur golai', 56556565, 'Kidzz hospital', 3, 5555555, '2024-02-15', 'pp@gmail.com', 'pp', 'pp', 'upload/5_hospital.png'),
(6, 'radha sinha', '2000-01-12', 'sinha123@gmail.com', 984584617, 13647777778, 'Female', 'Mumbai', 3345676768, 'Sinha Hospital', 5, 13445767, '1976-12-12', 'sinha@gmial.com', 'sinha', 'sinha', 'upload/6_hospital.png'),
(7, 'Manish Shah', '2005-01-01', 'Manish@gmail.com', 97668970488, 344769097095, 'Male', 'samangaoon,mumbai', 655698098, 'Shah Hospital', 3, 86756476586, '1999-01-01', 'shah@gmail.com', 'shah', 'shah', 'upload/7_hospital.png');

-- --------------------------------------------------------

--
-- Table structure for table `patient_entry_details`
--

CREATE TABLE `patient_entry_details` (
  `ID` int(11) NOT NULL,
  `PATIENT` int(11) NOT NULL,
  `time` time NOT NULL,
  `DEP_ID` int(11) NOT NULL,
  `DOC_ID` int(11) NOT NULL,
  `STATUS` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `patient_registration`
--

CREATE TABLE `patient_registration` (
  `ID` int(100) NOT NULL,
  `pname` varchar(200) NOT NULL,
  `pemail` varchar(100) NOT NULL,
  `gender` varchar(100) NOT NULL,
  `age` varchar(100) NOT NULL,
  `problem` varchar(500) NOT NULL,
  `mob` bigint(20) NOT NULL,
  `address` varchar(200) NOT NULL,
  `HID` int(11) NOT NULL,
  `DID` int(11) NOT NULL,
  `DOCTOR` int(11) NOT NULL,
  `TIME` time NOT NULL,
  `status` varchar(20) NOT NULL,
  `IMAGE` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `patient_registration`
--

INSERT INTO `patient_registration` (`ID`, `pname`, `pemail`, `gender`, `age`, `problem`, `mob`, `address`, `HID`, `DID`, `DOCTOR`, `TIME`, `status`, `IMAGE`) VALUES
(1, 'Vedant Kapse', 'vedant346@gmail.com', 'Male', '23', 'Eye Flue', 625416515, 'Pune', 2, 7, 7, '02:10:00', 'yes', 'upload/1_patient.png'),
(2, 'Sanika Shaikh', 'sanika43@gmail.com', 'Female', '10', 'Conjuncitivs', 9487846532, 'Pune', 2, 0, 0, '00:00:00', 'no', 'upload/2_patient.png'),
(3, 'Kishor Shinde', 'kishoir7856@gamil.com', 'Male', '30', 'Vision Issue', 984584615, 'Mumbai', 2, 7, 6, '03:45:00', 'yes', 'upload/3_patient.png');

-- --------------------------------------------------------

--
-- Table structure for table `traeatment`
--

CREATE TABLE `traeatment` (
  `ID` int(11) NOT NULL,
  `PAT_ID` int(11) NOT NULL,
  `DEP` int(11) NOT NULL,
  `DOC` int(11) NOT NULL,
  `DATE` date NOT NULL,
  `MEDICINE` varchar(500) NOT NULL,
  `NEW_VDATE` date NOT NULL,
  `HID` int(11) NOT NULL,
  `TREATMENT` varchar(500) NOT NULL,
  `CHARGES` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `traeatment`
--

INSERT INTO `traeatment` (`ID`, `PAT_ID`, `DEP`, `DOC`, `DATE`, `MEDICINE`, `NEW_VDATE`, `HID`, `TREATMENT`, `CHARGES`) VALUES
(1, 1, 7, 5, '2024-02-20', '', '0000-00-00', 2, '', 0),
(2, 3, 8, 7, '2024-02-18', 'kkkk', '2024-02-20', 2, 'mnn', 2000),
(3, 1, 7, 6, '2024-02-18', 'iii', '2024-02-19', 2, 'njjn', 500);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `city`
--
ALTER TABLE `city`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `department`
--
ALTER TABLE `department`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `doctor`
--
ALTER TABLE `doctor`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `hospital1`
--
ALTER TABLE `hospital1`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `patient_entry_details`
--
ALTER TABLE `patient_entry_details`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `patient_registration`
--
ALTER TABLE `patient_registration`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `traeatment`
--
ALTER TABLE `traeatment`
  ADD PRIMARY KEY (`ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT for table `city`
--
ALTER TABLE `city`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;
--
-- AUTO_INCREMENT for table `department`
--
ALTER TABLE `department`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
--
-- AUTO_INCREMENT for table `doctor`
--
ALTER TABLE `doctor`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
--
-- AUTO_INCREMENT for table `hospital1`
--
ALTER TABLE `hospital1`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
--
-- AUTO_INCREMENT for table `patient_entry_details`
--
ALTER TABLE `patient_entry_details`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `patient_registration`
--
ALTER TABLE `patient_registration`
  MODIFY `ID` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
--
-- AUTO_INCREMENT for table `traeatment`
--
ALTER TABLE `traeatment`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
