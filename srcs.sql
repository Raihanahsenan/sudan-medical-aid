-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 27, 2026 at 11:15 PM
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
-- Database: `srcs`
--

-- --------------------------------------------------------

--
-- Table structure for table `campaign`
--

CREATE TABLE `campaign` (
  `CAMP_ID` int(11) NOT NULL,
  `ORG_NAME` varchar(100) NOT NULL,
  `ORG_TYPE` varchar(50) NOT NULL,
  `ORG_REG_NUM` varchar(50) NOT NULL,
  `CAMP_TITLE` varchar(255) NOT NULL,
  `CAMP_DESC` text NOT NULL,
  `TARGET_AMOUNT` decimal(10,2) NOT NULL,
  `RAISED_AMOUNT` decimal(10,2) DEFAULT 0.00,
  `TARGET_PEOPLE` int(11) NOT NULL,
  `START_DATE` date NOT NULL,
  `END_DATE` date NOT NULL,
  `COVER_IMAGE` varchar(255) DEFAULT NULL,
  `STATUS` enum('pending','active','completed','rejected') DEFAULT 'pending',
  `CREATED_AT` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `campaign`
--

INSERT INTO `campaign` (`CAMP_ID`, `ORG_NAME`, `ORG_TYPE`, `ORG_REG_NUM`, `CAMP_TITLE`, `CAMP_DESC`, `TARGET_AMOUNT`, `RAISED_AMOUNT`, `TARGET_PEOPLE`, `START_DATE`, `END_DATE`, `COVER_IMAGE`, `STATUS`, `CREATED_AT`) VALUES
(1, 'Sudan Medical Relief Foundation', 'NGO', 'SMR-2023-001', 'Emergency Medical Supplies for Rural Areas', 'Providing essential medical supplies and equipment to underserved rural communities across Sudan. This campaign aims to deliver life-saving medications, first aid kits, and basic medical equipment to remote villages.', 500000.00, 250000.00, 1500, '2025-12-28', '2026-03-28', NULL, 'active', '2026-01-27 15:36:01'),
(2, 'Red Crescent Sudan', 'International Organization', 'RCS-2022-015', 'Mobile Health Clinic Initiative', 'Establishing mobile health clinics to reach remote communities with limited access to healthcare. Each clinic will be equipped with basic diagnostic tools, medications, and staffed by qualified medical professionals.', 800000.00, 350000.00, 2500, '2026-01-07', '2026-04-07', NULL, 'active', '2026-01-27 15:36:01'),
(3, 'Sudan Medical Relief Foundation', 'NGO', 'SMR-2023-001', 'Clean Water & Sanitation for Health Centers', 'Installing clean water systems and improving sanitation facilities in 10 health centers across Sudan. Clean water is essential for maintaining hygiene and preventing the spread of diseases.', 350000.00, 150000.00, 800, '2026-01-12', '2026-03-13', NULL, 'active', '2026-01-27 15:36:01'),
(4, 'Red Crescent Sudan', 'International Organization', 'RCS-2022-015', 'Maternal & Child Health Program', 'Supporting pregnant mothers and children under 5 with essential healthcare services, nutrition programs, and vaccination campaigns. Our goal is to reduce maternal and infant mortality rates.', 600000.00, 480000.00, 3000, '2025-12-13', '2026-02-11', NULL, 'active', '2026-01-27 15:36:01'),
(5, 'Sudan Medical Relief Foundation', 'NGO', 'SMR-2023-001', 'COVID-19 Vaccination Drive', 'Mass vaccination campaign to protect vulnerable communities from COVID-19. We aim to vaccinate 10,000 people in remote areas with limited access to healthcare facilities.', 450000.00, 200000.00, 10000, '2026-01-17', '2026-03-18', NULL, 'active', '2026-01-27 15:36:01'),
(6, 'Red Crescent Sudan', 'International Organization', 'RCS-2022-015', 'Mental Health Support Services', 'Establishing mental health support centers and training counselors to provide psychological support to communities affected by conflict and displacement.', 300000.00, 120000.00, 600, '2026-01-02', '2026-04-02', NULL, 'active', '2026-01-27 15:36:01'),
(7, 'Sudan Medical Relief Foundation', 'NGO', 'SMR-2023-001', 'Emergency Medical Supplies for Rural Areas', 'Providing essential medical supplies and equipment to underserved rural communities across Sudan. This campaign aims to deliver life-saving medications, first aid kits, and basic medical equipment to remote villages.', 500000.00, 250000.00, 1500, '2025-12-28', '2026-03-28', NULL, 'active', '2026-01-27 15:40:05'),
(8, 'Red Crescent Sudan', 'International Organization', 'RCS-2022-015', 'Mobile Health Clinic Initiative', 'Establishing mobile health clinics to reach remote communities with limited access to healthcare. Each clinic will be equipped with basic diagnostic tools, medications, and staffed by qualified medical professionals.', 800000.00, 350000.00, 2500, '2026-01-07', '2026-04-07', NULL, 'active', '2026-01-27 15:40:05'),
(9, 'Sudan Medical Relief Foundation', 'NGO', 'SMR-2023-001', 'Clean Water & Sanitation for Health Centers', 'Installing clean water systems and improving sanitation facilities in 10 health centers across Sudan. Clean water is essential for maintaining hygiene and preventing the spread of diseases.', 350000.00, 150000.00, 800, '2026-01-12', '2026-03-13', NULL, 'active', '2026-01-27 15:40:05'),
(10, 'Red Crescent Sudan', 'International Organization', 'RCS-2022-015', 'Maternal & Child Health Program', 'Supporting pregnant mothers and children under 5 with essential healthcare services, nutrition programs, and vaccination campaigns. Our goal is to reduce maternal and infant mortality rates.', 600000.00, 480000.00, 3000, '2025-12-13', '2026-02-11', NULL, 'active', '2026-01-27 15:40:05'),
(11, 'Sudan Medical Relief Foundation', 'NGO', 'SMR-2023-001', 'COVID-19 Vaccination Drive', 'Mass vaccination campaign to protect vulnerable communities from COVID-19. We aim to vaccinate 10,000 people in remote areas with limited access to healthcare facilities.', 450000.00, 200000.00, 10000, '2026-01-17', '2026-03-18', NULL, 'active', '2026-01-27 15:40:05'),
(12, 'Red Crescent Sudan', 'International Organization', 'RCS-2022-015', 'Mental Health Support Services', 'Establishing mental health support centers and training counselors to provide psychological support to communities affected by conflict and displacement.', 300000.00, 120000.00, 600, '2026-01-02', '2026-04-02', NULL, 'active', '2026-01-27 15:40:05'),
(13, 'Salam for Sudan', 'ngo', '98007489392', 'Together, We End the Hunger', 'This campaign aims to fight hunger and help people have the food needs', 130000.00, 1000.00, 50, '2026-01-28', '2026-01-31', 'uploads/6978e165b1fd3_Shaye-Moris-FEAM_hungerFB_IG.jpg', 'active', '2026-01-27 16:01:41'),
(14, 'WHO Partnership', 'international_organization', 'WHO-2024-001', 'Cholera Outbreak Emergency Response', 'Sudan is facing a severe cholera outbreak affecting thousands. We urgently need medical supplies, clean water solutions, and healthcare workers to combat this crisis and save lives. Your donation will provide essential medications, water purification systems, and support for healthcare workers on the frontlines.', 150000.00, 87500.00, 5000, '2025-01-01', '2025-01-31', 'assets/campaign-cholera.jpg', 'active', '2026-01-27 17:20:29');

-- --------------------------------------------------------

--
-- Table structure for table `donation`
--

CREATE TABLE `donation` (
  `DONATION_ID` int(11) NOT NULL,
  `DONOR_ID` int(11) NOT NULL,
  `CASE_ID` int(11) DEFAULT NULL,
  `CAMP_ID` int(11) DEFAULT NULL,
  `DONATION_TYPE` enum('case','campaign','general') NOT NULL,
  `DONATION_AMOUNT` decimal(10,2) NOT NULL,
  `DONATION_DATE` timestamp NOT NULL DEFAULT current_timestamp(),
  `IS_ANONYMOUS` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `donation`
--

INSERT INTO `donation` (`DONATION_ID`, `DONOR_ID`, `CASE_ID`, `CAMP_ID`, `DONATION_TYPE`, `DONATION_AMOUNT`, `DONATION_DATE`, `IS_ANONYMOUS`) VALUES
(1, 1, NULL, NULL, 'general', 25.00, '2026-01-18 17:04:01', 0),
(2, 1, NULL, 13, 'campaign', 1000.00, '2026-01-27 16:25:09', 0),
(3, 2, NULL, 14, 'campaign', 500.00, '2026-01-27 08:24:36', 0),
(4, 1, NULL, 14, 'campaign', 250.00, '2026-01-27 05:24:36', 0),
(5, 1, 3, NULL, 'case', 500.00, '2026-01-27 17:38:16', 0),
(6, 1, 8, NULL, 'case', 250.00, '2026-01-27 17:47:19', 0),
(7, 1, 8, NULL, 'case', 1000.00, '2026-01-27 17:49:01', 0);

-- --------------------------------------------------------

--
-- Table structure for table `medical_case`
--

CREATE TABLE `medical_case` (
  `CASE_ID` int(11) NOT NULL,
  `PATIENT_ID` int(11) NOT NULL,
  `USER_ID` int(11) NOT NULL,
  `CASE_TYPE` enum('treatment','medication') NOT NULL,
  `CASE_TITLE` varchar(255) NOT NULL,
  `CASE_DESCRIPTION` text NOT NULL,
  `CASE_REQ_AMOUNT` decimal(10,2) NOT NULL,
  `CASE_COLL_AMOUNT` decimal(10,2) DEFAULT 0.00,
  `CASE_STATUS` enum('pending','approved','rejected','completed') DEFAULT 'pending',
  `CASE_URGENCY` enum('low','medium','high','critical') NOT NULL,
  `CASE_CREATED_AT` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `medical_case`
--

INSERT INTO `medical_case` (`CASE_ID`, `PATIENT_ID`, `USER_ID`, `CASE_TYPE`, `CASE_TITLE`, `CASE_DESCRIPTION`, `CASE_REQ_AMOUNT`, `CASE_COLL_AMOUNT`, `CASE_STATUS`, `CASE_URGENCY`, `CASE_CREATED_AT`) VALUES
(1, 1, 1, 'treatment', 'Cold and Flu', 'Bad cold and high fever', 10.00, 0.00, 'approved', 'medium', '2026-01-18 17:02:35'),
(2, 2, 2, 'treatment', 'Urgent Kidney Dialysis Treatment', 'Patient needs regular dialysis treatment for chronic kidney disease. Currently undergoing treatment twice a week but struggling to afford the costs.', 150000.00, 0.00, 'approved', 'high', '2026-01-27 15:21:01'),
(3, 3, 2, 'treatment', 'Heart Surgery for Young Child', 'Young girl diagnosed with congenital heart defect requiring urgent surgical intervention. Family cannot afford the procedure costs.', 350000.00, 500.00, 'approved', 'critical', '2026-01-27 15:21:01'),
(4, 4, 2, 'medication', 'Cancer Medication Supply', 'Patient diagnosed with stage 2 cancer requires continuous medication. Needs help covering the medication costs for the next 3 months.', 120000.00, 0.00, 'approved', 'medium', '2026-01-27 15:21:01'),
(5, 5, 2, 'medication', 'Diabetes Medication and Insulin', 'Patient with type 1 diabetes needs regular insulin supply and monitoring equipment. Cannot afford the monthly medication costs.', 80000.00, 0.00, 'approved', 'medium', '2026-01-27 15:21:01'),
(6, 6, 2, 'treatment', 'Orthopedic Surgery After Accident', 'Patient suffered severe leg fracture in an accident and requires orthopedic surgery. Currently unable to work and needs financial assistance.', 200000.00, 0.00, 'approved', 'high', '2026-01-27 15:21:01'),
(8, 9, 2, 'treatment', 'Heart Surgery for Baby Ahmed', 'Baby Ahmed needs urgent heart surgery to correct a congenital defect. Your support can give him a chance at a healthy life.', 15000.00, 10000.00, 'approved', 'high', '2026-01-27 17:41:04'),
(9, 10, 2, 'treatment', 'Dialysis Treatment for Fatima', 'Fatima is a mother of three who requires ongoing dialysis treatment. Help her continue receiving life-saving care.', 8000.00, 5200.00, 'approved', 'medium', '2026-01-27 17:41:04'),
(10, 11, 2, 'treatment', 'Spinal Surgery for Youssef', 'Youssef was injured in an accident and needs spinal surgery. Help him walk again and return to his family.', 12000.00, 3600.00, 'approved', 'high', '2026-01-27 17:41:04');

--
-- Triggers `medical_case`
--
DELIMITER $$
CREATE TRIGGER `trg_med_case_audit` AFTER UPDATE ON `medical_case` FOR EACH ROW BEGIN
            IF NEW.CASE_STATUS <> OLD.CASE_STATUS THEN
                INSERT INTO MED_CASE_HISTORY (
                    FIELD_UPDATED,
                    OLD_VALUE,
                    NEW_VALUE,
                    HIS_UPDATED_AT,
                    HIS_UPDATED_BY,
                    CASE_ID
                ) VALUES (
                    'CASE_STATUS',
                    OLD.CASE_STATUS,
                    NEW.CASE_STATUS,
                    NOW(),
                    'ADMIN',
                    NEW.CASE_ID
                );
            END IF;
            
            IF NEW.CASE_URGENCY <> OLD.CASE_URGENCY THEN
                INSERT INTO MED_CASE_HISTORY (
                    FIELD_UPDATED,
                    OLD_VALUE,
                    NEW_VALUE,
                    HIS_UPDATED_AT,
                    HIS_UPDATED_BY,
                    CASE_ID
                ) VALUES (
                    'CASE_URGENCY',
                    OLD.CASE_URGENCY,
                    NEW.CASE_URGENCY,
                    NOW(),
                    'ADMIN',
                    NEW.CASE_ID
                );
            END IF;
        END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `medical_file`
--

CREATE TABLE `medical_file` (
  `FILE_ID` int(11) NOT NULL,
  `CASE_ID` int(11) NOT NULL,
  `FILE_NAME` varchar(255) NOT NULL,
  `FILE_PATH` varchar(255) NOT NULL,
  `FILE_TYPE` enum('image','video','document') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `medical_file`
--

INSERT INTO `medical_file` (`FILE_ID`, `CASE_ID`, `FILE_NAME`, `FILE_PATH`, `FILE_TYPE`) VALUES
(1, 1, 'red.png', 'uploads/cases/696d122bc92a2_red.png', 'document');

-- --------------------------------------------------------

--
-- Table structure for table `medical_provider`
--

CREATE TABLE `medical_provider` (
  `PROVIDER_ID` int(11) NOT NULL,
  `NAME` varchar(100) NOT NULL,
  `TYPE` enum('hospital','pharmacy') NOT NULL,
  `LICENSE_NO` varchar(50) DEFAULT NULL,
  `EMAIL` varchar(100) NOT NULL,
  `CITY` varchar(100) DEFAULT NULL,
  `PHONE` varchar(20) DEFAULT NULL,
  `ADDRESS` text DEFAULT NULL,
  `DOCTOR_NAME` varchar(100) DEFAULT NULL,
  `SPECIALTY` varchar(100) DEFAULT NULL,
  `STATUS` enum('pending','approved','rejected') DEFAULT 'pending',
  `CREATED_AT` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `medical_provider`
--

INSERT INTO `medical_provider` (`PROVIDER_ID`, `NAME`, `TYPE`, `LICENSE_NO`, `EMAIL`, `CITY`, `PHONE`, `ADDRESS`, `DOCTOR_NAME`, `SPECIALTY`, `STATUS`, `CREATED_AT`) VALUES
(1, 'Al-Shifa\'a Pharmacy', 'pharmacy', '09090909090', 'Alshifa\'a.medical@gmail.com', 'Khartoum', '+249123456789', 'Nile Street', 'Saad', 'Clinical Doctor', 'approved', '2026-01-18 17:33:30'),
(2, 'Khartoum Teaching Hospital', 'hospital', 'H-KH-001', 'contact@kth.sd', 'Khartoum', '+249 123 456 789', 'University Street, Khartoum', 'Dr. Ahmed Hassan', 'Cardiology', 'approved', '2026-01-27 19:08:03'),
(3, 'Al-Salam Pharmacy', 'pharmacy', 'P-OM-002', 'info@alsalam-pharmacy.sd', NULL, '+249 987 654 321', 'Market Street, Omdurman', 'Dr. Fatima Ibrahim', 'General Pharmacy', 'approved', '2026-01-27 19:08:03'),
(4, 'Omdurman Medical Center', 'hospital', 'H-OM-003', 'contact@omc.sd', 'Omdurman', '+249 111 222 333', 'City Center, Omdurman', 'Dr. Mohamed Ali', 'General Surgery', 'approved', '2026-01-27 19:08:03'),
(5, 'MediCare Pharmacy', 'pharmacy', 'P-PS-004', 'info@medicare.sd', 'Port Sudan', '+249 444 555 666', 'Port Road, Port Sudan', 'Dr. Aisha Omar', 'Clinical Pharmacy', 'approved', '2026-01-27 19:08:03'),
(6, 'Khartoum Teaching Hospital', 'hospital', 'H-KH-001', 'Alshifa\'a.medical@gmail.com', NULL, '+249 123 456 789', 'Khartoum', 'Sa\'ad Idris', 'Internal medicine', 'approved', '2026-01-27 19:41:58');

-- --------------------------------------------------------

--
-- Table structure for table `medication`
--

CREATE TABLE `medication` (
  `CASE_ID` int(11) NOT NULL,
  `MEDICATION_NAME` varchar(100) NOT NULL,
  `DOSAGE` varchar(100) NOT NULL,
  `DURATION` varchar(50) DEFAULT NULL,
  `HAS_PRESCRIPTION` tinyint(1) DEFAULT 0,
  `HOSPITAL_NAME` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `medication`
--

INSERT INTO `medication` (`CASE_ID`, `MEDICATION_NAME`, `DOSAGE`, `DURATION`, `HAS_PRESCRIPTION`, `HOSPITAL_NAME`) VALUES
(4, 'Chemotherapy drugs', 'As prescribed by oncologist', '3 months', 1, 'Port Sudan Hospital'),
(5, 'Insulin and diabetes medication', 'Daily as prescribed', '6 months', 1, 'Kassala Teaching Hospital');

-- --------------------------------------------------------

--
-- Table structure for table `med_case_history`
--

CREATE TABLE `med_case_history` (
  `HISTORY_ID` int(11) NOT NULL,
  `CASE_ID` int(11) NOT NULL,
  `FIELD_UPDATED` varchar(50) NOT NULL,
  `OLD_VALUE` varchar(255) DEFAULT NULL,
  `NEW_VALUE` varchar(255) DEFAULT NULL,
  `HIS_UPDATED_BY` varchar(100) NOT NULL DEFAULT 'System',
  `UPDATED_BY` int(11) DEFAULT NULL,
  `UPDATED_AT` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `med_case_history`
--

INSERT INTO `med_case_history` (`HISTORY_ID`, `CASE_ID`, `FIELD_UPDATED`, `OLD_VALUE`, `NEW_VALUE`, `HIS_UPDATED_BY`, `UPDATED_BY`, `UPDATED_AT`) VALUES
(1, 1, 'CASE_STATUS', 'approved', 'approved', 'Admin User', NULL, '2026-01-27 19:49:48');

-- --------------------------------------------------------

--
-- Table structure for table `organization`
--

CREATE TABLE `organization` (
  `ORG_ID` int(11) NOT NULL,
  `ORG_NAME` varchar(100) NOT NULL,
  `ORG_EMAIL` varchar(100) NOT NULL,
  `ORG_PHONE` varchar(20) DEFAULT NULL,
  `ORG_ADDRESS` varchar(255) DEFAULT NULL,
  `ORG_STATUS` enum('active','inactive') DEFAULT 'active',
  `CREATED_AT` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `organization`
--

INSERT INTO `organization` (`ORG_ID`, `ORG_NAME`, `ORG_EMAIL`, `ORG_PHONE`, `ORG_ADDRESS`, `ORG_STATUS`, `CREATED_AT`) VALUES
(1, 'Sudan Medical Relief Foundation', 'contact@sudanrelief.org', '+249911223344', 'Khartoum, Sudan', 'active', '2026-01-27 15:28:45'),
(2, 'Red Crescent Sudan', 'info@redcrescent-sudan.org', '+249922334455', 'Omdurman, Sudan', 'active', '2026-01-27 15:28:45');

-- --------------------------------------------------------

--
-- Table structure for table `patient`
--

CREATE TABLE `patient` (
  `PATIENT_ID` int(11) NOT NULL,
  `USER_ID` int(11) NOT NULL,
  `FIRST_NAME` varchar(50) NOT NULL,
  `LAST_NAME` varchar(50) NOT NULL,
  `AGE` int(11) NOT NULL,
  `CITY` varchar(100) NOT NULL,
  `GENDER` enum('male','female') NOT NULL,
  `PHONE` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `patient`
--

INSERT INTO `patient` (`PATIENT_ID`, `USER_ID`, `FIRST_NAME`, `LAST_NAME`, `AGE`, `CITY`, `GENDER`, `PHONE`) VALUES
(1, 1, 'Haidi', 'Naeem', 25, 'Port Sudan', 'male', '+249123456789'),
(2, 2, 'Ahmed', 'Mohamed', 45, 'Khartoum', 'male', '+249912345678'),
(3, 2, 'Fatima', 'Ibrahim', 8, 'Omdurman', 'female', '+249923456789'),
(4, 2, 'Omar', 'Hassan', 62, 'Port Sudan', 'male', '+249934567890'),
(5, 2, 'Aisha', 'Ali', 35, 'Kassala', 'female', '+249945678901'),
(6, 2, 'Mahmoud', 'Ahmed', 28, 'Khartoum', 'male', '+249956789012'),
(8, 2, 'Ahmed', '', 1, 'Khartoum', 'male', ''),
(9, 2, 'Ahmed', '', 1, 'Khartoum', 'male', ''),
(10, 2, 'Fatima', '', 45, 'Omdurman', 'female', ''),
(11, 2, 'Youssef', '', 28, 'Khartoum', 'male', '');

-- --------------------------------------------------------

--
-- Table structure for table `provider_donation`
--

CREATE TABLE `provider_donation` (
  `DONATION_ID` int(11) NOT NULL,
  `PROVIDER_ID` int(11) NOT NULL,
  `CASE_ID` int(11) NOT NULL,
  `SERVICE_DESCRIPTION` text DEFAULT NULL,
  `ESTIMATED_VALUE` decimal(10,2) DEFAULT 0.00,
  `STATUS` enum('pending','completed','cancelled') DEFAULT 'pending',
  `CREATED_AT` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `provider_donation`
--

INSERT INTO `provider_donation` (`DONATION_ID`, `PROVIDER_ID`, `CASE_ID`, `SERVICE_DESCRIPTION`, `ESTIMATED_VALUE`, `STATUS`, `CREATED_AT`) VALUES
(1, 1, 8, 'Heart Surgery for Baby Ahmed - Full surgical procedure', 50000.00, 'completed', '2026-01-27 18:58:16'),
(2, 1, 9, 'Dialysis Treatment for Fatima - 6 months treatment', 25000.00, 'completed', '2026-01-27 18:58:16'),
(7, 2, 8, 'Heart Surgery for Baby Ahmed - Full surgical procedure', 25000.00, 'completed', '2026-01-27 19:08:03'),
(8, 2, 9, 'Cancer Treatment for Mariam - Chemotherapy sessions', 20000.00, 'completed', '2026-01-27 19:08:03'),
(9, 3, 8, 'Insulin Supply for Mohamed - 6 months supply', 6000.00, 'completed', '2026-01-27 19:08:03'),
(10, 3, 9, 'Antibiotics for Aisha - Full course treatment', 6000.00, 'completed', '2026-01-27 19:08:03'),
(11, 4, 9, 'Dialysis for Fatima - 3 months treatment', 18000.00, 'completed', '2026-01-27 19:08:03'),
(12, 4, 10, 'Orthopedic Care - Spinal surgery support', 14000.00, 'completed', '2026-01-27 19:08:03'),
(13, 5, 8, 'Chronic Medications - Long-term medication supply', 4500.00, 'completed', '2026-01-27 19:08:03'),
(14, 5, 9, 'Emergency Drugs Supply - Critical medications', 4000.00, 'completed', '2026-01-27 19:08:03'),
(15, 6, 1, 'Giving prescription for the case (medication) - full', 10.00, 'completed', '2026-01-27 19:41:58'),
(16, 1, 8, 'Heart Surgery for Baby Ahmed - Full surgical procedure', 50000.00, 'completed', '2026-01-27 19:52:05'),
(17, 1, 9, 'Dialysis Treatment for Fatima - 6 months treatment', 25000.00, 'completed', '2026-01-27 19:52:05'),
(18, 2, 10, 'Medications for Youssef - Post-surgery medications', 5000.00, 'completed', '2026-01-27 19:52:05'),
(19, 2, 8, 'Pain management medications', 3000.00, 'completed', '2026-01-27 19:52:05'),
(20, 3, 9, 'Laboratory tests and scans', 8000.00, 'completed', '2026-01-27 19:52:05'),
(21, 3, 10, 'Spinal Surgery - Complete procedure', 45000.00, 'completed', '2026-01-27 19:52:05');

-- --------------------------------------------------------

--
-- Table structure for table `treatment`
--

CREATE TABLE `treatment` (
  `CASE_ID` int(11) NOT NULL,
  `TREATMENT_TYPE` varchar(100) NOT NULL,
  `SPECIALTY` varchar(100) NOT NULL,
  `REQUIRES_HOSPITALIZATION` tinyint(1) DEFAULT 0,
  `ESTIMATED_DURATION` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `treatment`
--

INSERT INTO `treatment` (`CASE_ID`, `TREATMENT_TYPE`, `SPECIALTY`, `REQUIRES_HOSPITALIZATION`, `ESTIMATED_DURATION`) VALUES
(1, 'therapy', 'Internist ', 0, '2 weeks'),
(2, 'Dialysis', 'Nephrology', 1, '6 months'),
(3, 'Cardiac Surgery', 'Cardiology', 1, '2 months'),
(6, 'Orthopedic Surgery', 'Orthopedics', 1, '1 month');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `USER_ID` int(11) NOT NULL,
  `USER_FULL_NAME` varchar(100) NOT NULL,
  `USER_EMAIL` varchar(100) NOT NULL,
  `PASSWORD_HASH` varchar(255) NOT NULL,
  `ROLE` enum('admin','donor','patient','organization','provider') DEFAULT 'donor',
  `CREATED_AT` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`USER_ID`, `USER_FULL_NAME`, `USER_EMAIL`, `PASSWORD_HASH`, `ROLE`, `CREATED_AT`) VALUES
(1, 'Sam Noah', 'sam.noah@medicinlife.com', '$2y$10$UNJ5MD3vJyIdElmfOg39Vuif9OjbEl8FSCYl4b8Y7VFHQmi6kvTNC', 'donor', '2026-01-18 16:27:26'),
(2, 'Admin User', 'admin@sudanaid.org', '$2y$10$45DYkWEWNkI/2mQWmgvEWOc1BqDImjDHCgiXzgd9nXgwtTB2TkUlS', 'admin', '2026-01-18 17:41:49');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `campaign`
--
ALTER TABLE `campaign`
  ADD PRIMARY KEY (`CAMP_ID`);

--
-- Indexes for table `donation`
--
ALTER TABLE `donation`
  ADD PRIMARY KEY (`DONATION_ID`),
  ADD KEY `DONOR_ID` (`DONOR_ID`),
  ADD KEY `CASE_ID` (`CASE_ID`),
  ADD KEY `CAMP_ID` (`CAMP_ID`);

--
-- Indexes for table `medical_case`
--
ALTER TABLE `medical_case`
  ADD PRIMARY KEY (`CASE_ID`),
  ADD KEY `PATIENT_ID` (`PATIENT_ID`),
  ADD KEY `USER_ID` (`USER_ID`);

--
-- Indexes for table `medical_file`
--
ALTER TABLE `medical_file`
  ADD PRIMARY KEY (`FILE_ID`),
  ADD KEY `CASE_ID` (`CASE_ID`);

--
-- Indexes for table `medical_provider`
--
ALTER TABLE `medical_provider`
  ADD PRIMARY KEY (`PROVIDER_ID`);

--
-- Indexes for table `medication`
--
ALTER TABLE `medication`
  ADD PRIMARY KEY (`CASE_ID`);

--
-- Indexes for table `med_case_history`
--
ALTER TABLE `med_case_history`
  ADD PRIMARY KEY (`HISTORY_ID`),
  ADD KEY `CASE_ID` (`CASE_ID`);

--
-- Indexes for table `organization`
--
ALTER TABLE `organization`
  ADD PRIMARY KEY (`ORG_ID`);

--
-- Indexes for table `patient`
--
ALTER TABLE `patient`
  ADD PRIMARY KEY (`PATIENT_ID`),
  ADD KEY `USER_ID` (`USER_ID`);

--
-- Indexes for table `provider_donation`
--
ALTER TABLE `provider_donation`
  ADD PRIMARY KEY (`DONATION_ID`),
  ADD KEY `PROVIDER_ID` (`PROVIDER_ID`),
  ADD KEY `CASE_ID` (`CASE_ID`);

--
-- Indexes for table `treatment`
--
ALTER TABLE `treatment`
  ADD PRIMARY KEY (`CASE_ID`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`USER_ID`),
  ADD UNIQUE KEY `USER_EMAIL` (`USER_EMAIL`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `campaign`
--
ALTER TABLE `campaign`
  MODIFY `CAMP_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `donation`
--
ALTER TABLE `donation`
  MODIFY `DONATION_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `medical_case`
--
ALTER TABLE `medical_case`
  MODIFY `CASE_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `medical_file`
--
ALTER TABLE `medical_file`
  MODIFY `FILE_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `medical_provider`
--
ALTER TABLE `medical_provider`
  MODIFY `PROVIDER_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `med_case_history`
--
ALTER TABLE `med_case_history`
  MODIFY `HISTORY_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `organization`
--
ALTER TABLE `organization`
  MODIFY `ORG_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `patient`
--
ALTER TABLE `patient`
  MODIFY `PATIENT_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `provider_donation`
--
ALTER TABLE `provider_donation`
  MODIFY `DONATION_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `USER_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `donation`
--
ALTER TABLE `donation`
  ADD CONSTRAINT `donation_ibfk_1` FOREIGN KEY (`DONOR_ID`) REFERENCES `user` (`USER_ID`),
  ADD CONSTRAINT `donation_ibfk_2` FOREIGN KEY (`CASE_ID`) REFERENCES `medical_case` (`CASE_ID`),
  ADD CONSTRAINT `donation_ibfk_3` FOREIGN KEY (`CAMP_ID`) REFERENCES `campaign` (`CAMP_ID`);

--
-- Constraints for table `medical_case`
--
ALTER TABLE `medical_case`
  ADD CONSTRAINT `medical_case_ibfk_1` FOREIGN KEY (`PATIENT_ID`) REFERENCES `patient` (`PATIENT_ID`) ON DELETE CASCADE,
  ADD CONSTRAINT `medical_case_ibfk_2` FOREIGN KEY (`USER_ID`) REFERENCES `user` (`USER_ID`);

--
-- Constraints for table `medical_file`
--
ALTER TABLE `medical_file`
  ADD CONSTRAINT `medical_file_ibfk_1` FOREIGN KEY (`CASE_ID`) REFERENCES `medical_case` (`CASE_ID`) ON DELETE CASCADE;

--
-- Constraints for table `medication`
--
ALTER TABLE `medication`
  ADD CONSTRAINT `medication_ibfk_1` FOREIGN KEY (`CASE_ID`) REFERENCES `medical_case` (`CASE_ID`) ON DELETE CASCADE;

--
-- Constraints for table `med_case_history`
--
ALTER TABLE `med_case_history`
  ADD CONSTRAINT `med_case_history_ibfk_1` FOREIGN KEY (`CASE_ID`) REFERENCES `medical_case` (`CASE_ID`) ON DELETE CASCADE;

--
-- Constraints for table `patient`
--
ALTER TABLE `patient`
  ADD CONSTRAINT `patient_ibfk_1` FOREIGN KEY (`USER_ID`) REFERENCES `user` (`USER_ID`) ON DELETE CASCADE;

--
-- Constraints for table `provider_donation`
--
ALTER TABLE `provider_donation`
  ADD CONSTRAINT `provider_donation_ibfk_1` FOREIGN KEY (`PROVIDER_ID`) REFERENCES `medical_provider` (`PROVIDER_ID`) ON DELETE CASCADE,
  ADD CONSTRAINT `provider_donation_ibfk_2` FOREIGN KEY (`CASE_ID`) REFERENCES `medical_case` (`CASE_ID`) ON DELETE CASCADE;

--
-- Constraints for table `treatment`
--
ALTER TABLE `treatment`
  ADD CONSTRAINT `treatment_ibfk_1` FOREIGN KEY (`CASE_ID`) REFERENCES `medical_case` (`CASE_ID`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
