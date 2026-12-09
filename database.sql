-- ============================================================
-- Northstar PeopleOS — Employee Management System
-- MySQL 8.0+ / MariaDB 10.5+ Schema & Seed Data
-- ============================================================

CREATE DATABASE IF NOT EXISTS `ems_db`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `ems_db`;

-- ------------------------------------------------------------
-- Table: users (Authentication & Role Access)
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `employees`;
DROP TABLE IF EXISTS `departments`;
DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `role` ENUM('admin', 'hr_manager') NOT NULL DEFAULT 'hr_manager',
  `created_at` DATETIME NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Table: departments
-- ------------------------------------------------------------
CREATE TABLE `departments` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `code` VARCHAR(16) NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `manager_name` VARCHAR(100) NULL,
  `location` VARCHAR(100) NULL,
  `budget` DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
  `description` TEXT NULL,
  `created_at` DATETIME NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_departments_code` (`code`),
  UNIQUE KEY `uq_departments_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Table: employees
-- ------------------------------------------------------------
CREATE TABLE `employees` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `employee_code` VARCHAR(20) NOT NULL,
  `first_name` VARCHAR(80) NOT NULL,
  `last_name` VARCHAR(80) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `phone` VARCHAR(30) NULL,
  `department_id` INT UNSIGNED NULL,
  `job_title` VARCHAR(120) NOT NULL,
  `employment_type` ENUM('Full-time', 'Part-time', 'Contract') NOT NULL DEFAULT 'Full-time',
  `status` ENUM('Active', 'On Leave', 'Inactive') NOT NULL DEFAULT 'Active',
  `salary` DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
  `hire_date` DATE NOT NULL,
  `address` VARCHAR(255) NULL,
  `created_at` DATETIME NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_employees_code` (`employee_code`),
  UNIQUE KEY `uq_employees_email` (`email`),
  KEY `idx_employees_department` (`department_id`),
  KEY `idx_employees_status` (`status`),
  CONSTRAINT `fk_employees_department`
    FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`)
    ON UPDATE CASCADE
    ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Seed Data: users
--   admin@northstar.io / admin123
--   hr@northstar.io    / hr123456
-- ------------------------------------------------------------
INSERT INTO `users` (`name`, `email`, `password_hash`, `role`) VALUES
('Elena Vance', 'admin@northstar.io', '$2y$10$VdriVHi8tEJpjenDQCOYJuAEtBCcJKUQE5X06i2O88y.pEJgeNK1G', 'admin'),
('Marcus Chen', 'hr@northstar.io', '$2y$10$SJajdSrIl4Lzh8y7MHxsL.KCZtEe838GC6j.n3hlz0rYN3KMwdrnK', 'hr_manager');

-- ------------------------------------------------------------
-- Seed Data: departments
-- ------------------------------------------------------------
INSERT INTO `departments` (`code`, `name`, `manager_name`, `location`, `budget`, `description`) VALUES
('ENG', 'Engineering', 'Nadia Patel', 'Floor 4 · West Wing', 1450000.00, 'Core platform architecture, backend services, and web infrastructure.'),
('DES', 'Product Design', 'Liam O\'Connor', 'Floor 3 · Studio B', 620000.00, 'User research, interface systems, and brand design.'),
('OPS', 'People & Operations', 'Marcus Chen', 'Floor 2 · Suite 201', 480000.00, 'Talent acquisition, employee experience, and workplace operations.'),
('FIN', 'Finance & Legal', 'claire.dubois@northstar.io', 'Floor 5 · East Wing', 540000.00, 'Corporate accounting, payroll compliance, and commercial contracts.'),
('MKT', 'Growth & Marketing', 'Hannah Brooks', 'Floor 3 · Studio A', 510000.00, 'Demand generation, lifecycle campaigns, and product positioning.'),
('SUP', 'Customer Success', 'Devon Morales', 'Floor 2 · Suite 210', 430000.00, 'Enterprise onboarding, technical support, and account renewals.');

UPDATE `departments` SET `manager_name` = 'Claire Dubois' WHERE `code` = 'FIN';

-- ------------------------------------------------------------
-- Seed Data: employees
-- ------------------------------------------------------------
INSERT INTO `employees` (`employee_code`, `first_name`, `last_name`, `email`, `phone`, `department_id`, `job_title`, `employment_type`, `status`, `salary`, `hire_date`, `address`) VALUES
('EMP-1001', 'Nadia', 'Patel', 'nadia.patel@northstar.io', '+1 (415) 555-0142', 1, 'VP of Engineering', 'Full-time', 'Active', 185000.00, '2021-03-15', '742 Evergreen Terrace, San Francisco, CA'),
('EMP-1002', 'Julian', 'Mercer', 'julian.mercer@northstar.io', '+1 (415) 555-0188', 1, 'Staff Backend Engineer', 'Full-time', 'Active', 158000.00, '2022-06-01', '1180 Howard St, San Francisco, CA'),
('EMP-1003', 'Priya', 'Nair', 'priya.nair@northstar.io', '+1 (415) 555-0194', 1, 'Senior Frontend Engineer', 'Full-time', 'Active', 146000.00, '2022-09-12', '450 Mission St, San Francisco, CA'),
('EMP-1004', 'Tomas', 'Kowalski', 'tomas.kowalski@northstar.io', '+1 (415) 555-0167', 1, 'Site Reliability Engineer', 'Full-time', 'On Leave', 142000.00, '2023-01-23', '920 Bryant St, San Francisco, CA'),
('EMP-1005', 'Liam', 'O\'Connor', 'liam.oconnor@northstar.io', '+1 (415) 555-0119', 2, 'Head of Design', 'Full-time', 'Active', 162000.00, '2021-08-09', '305 Valencia St, San Francisco, CA'),
('EMP-1006', 'Sora', 'Takahashi', 'sora.takahashi@northstar.io', '+1 (415) 555-0155', 2, 'Senior Product Designer', 'Full-time', 'Active', 134000.00, '2023-04-17', '612 Guerrero St, San Francisco, CA'),
('EMP-1007', 'Amara', 'Okafor', 'amara.okafor@northstar.io', '+1 (415) 555-0131', 2, 'UX Researcher', 'Contract', 'Active', 98000.00, '2024-02-05', '880 Harrison St, San Francisco, CA'),
('EMP-1008', 'Marcus', 'Chen', 'marcus.chen@northstar.io', '+1 (415) 555-0108', 3, 'People Operations Lead', 'Full-time', 'Active', 128000.00, '2021-11-01', '210 Townsend St, San Francisco, CA'),
('EMP-1009', 'Rachel', 'Kim', 'rachel.kim@northstar.io', '+1 (415) 555-0173', 3, 'Technical Recruiter', 'Full-time', 'Active', 104000.00, '2023-07-10', '540 Folsom St, San Francisco, CA'),
('EMP-1010', 'Claire', 'Dubois', 'claire.dubois@northstar.io', '+1 (415) 555-0126', 4, 'Finance Controller', 'Full-time', 'Active', 152000.00, '2022-02-14', '1450 Sutter St, San Francisco, CA'),
('EMP-1011', 'Owen', 'Gallagher', 'owen.gallagher@northstar.io', '+1 (415) 555-0161', 4, 'Payroll & Compliance Analyst', 'Part-time', 'Active', 76000.00, '2024-05-20', '390 Hayes St, San Francisco, CA'),
('EMP-1012', 'Hannah', 'Brooks', 'hannah.brooks@northstar.io', '+1 (415) 555-0149', 5, 'Director of Growth', 'Full-time', 'Active', 148000.00, '2022-05-02', '775 Brannan St, San Francisco, CA'),
('EMP-1013', 'Mateo', 'Silva', 'mateo.silva@northstar.io', '+1 (415) 555-0190', 5, 'Content Strategist', 'Contract', 'Inactive', 82000.00, '2023-10-09', '125 King St, San Francisco, CA'),
('EMP-1014', 'Devon', 'Morales', 'devon.morales@northstar.io', '+1 (415) 555-0138', 6, 'Customer Success Manager', 'Full-time', 'Active', 118000.00, '2023-03-06', '415 Berry St, San Francisco, CA');
