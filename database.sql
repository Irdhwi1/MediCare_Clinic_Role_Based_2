CREATE DATABASE IF NOT EXISTS medicare_clinic CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE medicare_clinic;

CREATE TABLE IF NOT EXISTS users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 full_name VARCHAR(120) NOT NULL,
 username VARCHAR(60) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 role ENUM('Administrator','Receptionist / Clinic Staff','Doctor') NOT NULL,
 status ENUM('Active','Inactive') NOT NULL DEFAULT 'Active',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS patients (
 id INT AUTO_INCREMENT PRIMARY KEY,
 patient_code VARCHAR(30) NOT NULL UNIQUE,
 full_name VARCHAR(120) NOT NULL,
 nic VARCHAR(30) NOT NULL UNIQUE,
 date_of_birth DATE NULL,
 gender VARCHAR(20) NULL,
 contact_no VARCHAR(30) NOT NULL,
 email VARCHAR(120) NULL,
 address VARCHAR(255) NULL,
 emergency_contact VARCHAR(120) NULL,
 notes TEXT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS doctors (
 id INT AUTO_INCREMENT PRIMARY KEY,
 full_name VARCHAR(120) NOT NULL,
 user_id INT NULL UNIQUE,
 specialty VARCHAR(100) NULL,
 phone VARCHAR(30) NULL,
 email VARCHAR(120) NULL,
 status ENUM('Active','Inactive') NOT NULL DEFAULT 'Active',
 FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS time_slots (
 id INT AUTO_INCREMENT PRIMARY KEY,
 doctor_id INT NOT NULL,
 day_of_week VARCHAR(15) NOT NULL,
 start_time TIME NOT NULL,
 end_time TIME NOT NULL,
 slot_duration INT NOT NULL DEFAULT 30,
 status ENUM('Available','Unavailable') NOT NULL DEFAULT 'Available',
 FOREIGN KEY (doctor_id) REFERENCES doctors(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS appointments (
 id INT AUTO_INCREMENT PRIMARY KEY,
 patient_id INT NOT NULL,
 doctor_id INT NOT NULL,
 appointment_date DATE NOT NULL,
 appointment_time TIME NOT NULL,
 reason VARCHAR(255) NULL,
 status ENUM('Scheduled','Waiting','In Consultation','Completed','Cancelled') NOT NULL DEFAULT 'Scheduled',
 created_by INT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (patient_id) REFERENCES patients(id),
 FOREIGN KEY (doctor_id) REFERENCES doctors(id),
 FOREIGN KEY (created_by) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS queues (
 id INT AUTO_INCREMENT PRIMARY KEY,
 appointment_id INT NOT NULL UNIQUE,
 queue_date DATE NOT NULL,
 queue_number INT NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE CASCADE,
 UNIQUE KEY uq_daily_queue(queue_date,queue_number)
) ENGINE=InnoDB;

INSERT INTO doctors(full_name,specialty,phone,email)
SELECT 'Dr. Silva','General Medicine','0771112222','silva@medicare.lk'
WHERE NOT EXISTS (SELECT 1 FROM doctors WHERE full_name='Dr. Silva');
INSERT INTO doctors(full_name,specialty,phone,email)
SELECT 'Dr. Perera','Paediatrics','0772223333','perera@medicare.lk'
WHERE NOT EXISTS (SELECT 1 FROM doctors WHERE full_name='Dr. Perera');
