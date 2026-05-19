CREATE DATABASE IF NOT EXISTS `event` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `event`;

CREATE TABLE IF NOT EXISTS `Event_Type` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `Event_Type` VARCHAR(150) NOT NULL,
  `Status` VARCHAR(20) NOT NULL DEFAULT 'Active',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_event_type` (`Event_Type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `Department` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `Department` VARCHAR(150) NOT NULL,
  `HOD` VARCHAR(150) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_department` (`Department`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `Courses` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `Course_Name` VARCHAR(150) NOT NULL,
  `Status` VARCHAR(20) NOT NULL DEFAULT 'Active',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_course_name` (`Course_Name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `Ground` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `Ground_Name` VARCHAR(150) NOT NULL,
  `Status` VARCHAR(20) NOT NULL DEFAULT 'Active',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_ground_name` (`Ground_Name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `Room_Type` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `Room_Type` VARCHAR(100) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_room_type` (`Room_Type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `Room` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `Building_No` VARCHAR(50) DEFAULT NULL,
  `Room_No` VARCHAR(50) DEFAULT NULL,
  `Building_Name` VARCHAR(150) DEFAULT NULL,
  `Room_Type` VARCHAR(100) DEFAULT NULL,
  `Room_Capacity` INT DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `Rented_Place` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `Name` VARCHAR(150) NOT NULL,
  `Address` VARCHAR(255) DEFAULT NULL,
  `Contact` VARCHAR(50) DEFAULT NULL,
  `Rent` DECIMAL(10,2) DEFAULT 0,
  `Capacity` INT DEFAULT NULL,
  `Booking_Date` DATE DEFAULT NULL,
  `Booked_By` VARCHAR(150) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `Guest_Details` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `Guest_Name` VARCHAR(150) NOT NULL,
  `Designation` VARCHAR(150) DEFAULT NULL,
  `Organization` VARCHAR(150) DEFAULT NULL,
  `Dept` VARCHAR(150) DEFAULT NULL,
  `Qualification` VARCHAR(150) DEFAULT NULL,
  `Contact` VARCHAR(50) DEFAULT NULL,
  `Email` VARCHAR(150) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `Guest_Payment` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `Guest_Name` VARCHAR(150) NOT NULL,
  `Payment` DECIMAL(10,2) DEFAULT 0,
  `Status` VARCHAR(20) NOT NULL DEFAULT 'Active',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `Sponsor_Details` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `Name` VARCHAR(150) NOT NULL,
  `Organization` VARCHAR(150) DEFAULT NULL,
  `ALL_Status` VARCHAR(50) DEFAULT NULL,
  `Contact1` VARCHAR(50) DEFAULT NULL,
  `Contact2` VARCHAR(50) DEFAULT NULL,
  `Email` VARCHAR(150) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `Sponsor_Amount` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `Sponsor_Name` VARCHAR(150) NOT NULL,
  `Event_Name` VARCHAR(150) DEFAULT NULL,
  `Sponsor_Amount` DECIMAL(10,2) DEFAULT 0,
  `Date` DATE DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `Media` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `Media_Type` VARCHAR(100) NOT NULL,
  `Details` VARCHAR(255) DEFAULT NULL,
  `Status` VARCHAR(20) NOT NULL DEFAULT 'Active',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `Post` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `Post_Name` VARCHAR(150) NOT NULL,
  `Status` VARCHAR(20) NOT NULL DEFAULT 'Active',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_post_name` (`Post_Name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `Role` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `Role_Name` VARCHAR(100) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_role_name` (`Role_Name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `RolePrivilege` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `Role_Name` VARCHAR(100) NOT NULL,
  `Privilege` VARCHAR(150) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `Staff` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `Name` VARCHAR(150) NOT NULL,
  `Dept_Name` VARCHAR(150) DEFAULT NULL,
  `Designation` VARCHAR(150) DEFAULT NULL,
  `Contact` VARCHAR(50) DEFAULT NULL,
  `Email` VARCHAR(150) DEFAULT NULL,
  `Post` VARCHAR(150) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `Student` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `Name` VARCHAR(150) NOT NULL,
  `Dept_Name` VARCHAR(150) DEFAULT NULL,
  `Batch` VARCHAR(50) DEFAULT NULL,
  `Section` VARCHAR(50) DEFAULT NULL,
  `Contact1` VARCHAR(50) DEFAULT NULL,
  `Contact2` VARCHAR(50) DEFAULT NULL,
  `Email` VARCHAR(150) DEFAULT NULL,
  `Post` VARCHAR(150) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `Users` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `User_name` VARCHAR(100) NOT NULL,
  `Pass` VARCHAR(255) NOT NULL,
  `Role` VARCHAR(100) DEFAULT NULL,
  `Status` VARCHAR(20) NOT NULL DEFAULT 'Active',
  `Dept` VARCHAR(150) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_user_name` (`User_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `Event_Proposal` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `event_type` VARCHAR(150) NOT NULL,
  `department` VARCHAR(150) NOT NULL,
  `year` INT NOT NULL,
  `session` VARCHAR(50) NOT NULL,
  `time` VARCHAR(20) NOT NULL,
  `date` DATE NOT NULL,
  `duration` VARCHAR(50) NOT NULL,
  `name` VARCHAR(200) NOT NULL,
  `eligible_years` TEXT,
  `eligible_courses` TEXT,
  `eligible_departments` TEXT,
  `capacity` INT DEFAULT 0,
  `participation_type` VARCHAR(50) NOT NULL,
  `participants` INT DEFAULT 0,
  `location_type` VARCHAR(50) NOT NULL,
  `incampus_type` VARCHAR(50) DEFAULT NULL,
  `room` VARCHAR(100) DEFAULT NULL,
  `ground` VARCHAR(100) DEFAULT NULL,
  `offcampus_location` VARCHAR(255) DEFAULT NULL,
  `sponsor_name` VARCHAR(150) DEFAULT NULL,
  `sponsor_amount` DECIMAL(10,2) DEFAULT 0,
  `guest_name` VARCHAR(150) DEFAULT NULL,
  `guest_amount` DECIMAL(10,2) DEFAULT 0,
  `description` TEXT,
  `status` ENUM('Active','Inactive') NOT NULL DEFAULT 'Active',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

ALTER TABLE `Event_Proposal`
  ADD COLUMN IF NOT EXISTS `description` TEXT NULL AFTER `guest_amount`,
  ADD COLUMN IF NOT EXISTS `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP AFTER `status`;

CREATE TABLE IF NOT EXISTS `Proposal_Remarks` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `event_id` INT NOT NULL,
  `field_name` VARCHAR(150) DEFAULT 'General',
  `remark` TEXT NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_proposal_remarks_event_id` (`event_id`),
  CONSTRAINT `fk_proposal_remarks_event`
    FOREIGN KEY (`event_id`) REFERENCES `Event_Proposal` (`id`)
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `Event_Type` (`Event_Type`, `Status`) VALUES
  ('Seminar', 'Active'),
  ('Workshop', 'Active'),
  ('Cultural Fest', 'Active')
ON DUPLICATE KEY UPDATE `Status` = VALUES(`Status`);

INSERT INTO `Department` (`Department`, `HOD`) VALUES
  ('Computer Science', 'TBD'),
  ('Management', 'TBD'),
  ('Media Science', 'TBD')
ON DUPLICATE KEY UPDATE `HOD` = VALUES(`HOD`);

INSERT INTO `Courses` (`Course_Name`, `Status`) VALUES
  ('BCA', 'Active'),
  ('BBA', 'Active'),
  ('BSc Media', 'Active')
ON DUPLICATE KEY UPDATE `Status` = VALUES(`Status`);

INSERT INTO `Ground` (`Ground_Name`, `Status`) VALUES
  ('Main Ground', 'Active'),
  ('Auditorium Front', 'Active')
ON DUPLICATE KEY UPDATE `Status` = VALUES(`Status`);

INSERT INTO `Room_Type` (`Room_Type`) VALUES
  ('Classroom'),
  ('Seminar Hall'),
  ('Auditorium')
ON DUPLICATE KEY UPDATE `Room_Type` = VALUES(`Room_Type`);

INSERT INTO `Sponsor_Amount` (`Sponsor_Name`, `Event_Name`, `Sponsor_Amount`, `Date`) VALUES
  ('ABC Corp', 'General', 50000.00, CURRENT_DATE),
  ('XYZ Group', 'General', 30000.00, CURRENT_DATE);

INSERT INTO `Guest_Payment` (`Guest_Name`, `Payment`, `Status`) VALUES
  ('Guest Speaker 1', 10000.00, 'Active'),
  ('Guest Speaker 2', 12000.00, 'Active');

INSERT INTO `Role` (`Role_Name`) VALUES
  ('Admin'),
  ('Coordinator')
ON DUPLICATE KEY UPDATE `Role_Name` = VALUES(`Role_Name`);

INSERT INTO `Users` (`User_name`, `Pass`, `Role`, `Status`, `Dept`) VALUES
  ('admin', 'admin123', 'Admin', 'Active', 'Computer Science'),
  ('aalam', '$2y$10$WhiFgs.ZYTYI9rwFb8dsDe3V55UD.WRLdLNvdG4hzoS.TzX5wUan2', 'Admin', 'Active', 'Computer Science')
ON DUPLICATE KEY UPDATE `Pass` = VALUES(`Pass`), `Role` = VALUES(`Role`), `Status` = VALUES(`Status`), `Dept` = VALUES(`Dept`);
