-- MediSync Database Schema
-- MySQL 8.0+ / MariaDB 10.4+

CREATE DATABASE IF NOT EXISTS medisync CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE medisync;

-- Users (base authentication for all roles)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('patient', 'doctor', 'admin') NOT NULL DEFAULT 'patient',
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    profile_image VARCHAR(255) DEFAULT NULL,
    reset_token VARCHAR(64) DEFAULT NULL,
    reset_expires DATETIME DEFAULT NULL,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_users_role (role),
    INDEX idx_users_email (email)
) ENGINE=InnoDB;

-- Patients (extends users)
CREATE TABLE patients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL UNIQUE,
    date_of_birth DATE,
    gender ENUM('male', 'female', 'other') DEFAULT 'other',
    blood_group VARCHAR(5),
    address TEXT,
    emergency_contact VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Doctors (extends users)
CREATE TABLE doctors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL UNIQUE,
    specialization VARCHAR(100) NOT NULL,
    qualification VARCHAR(150),
    experience_years INT DEFAULT 0,
    consultation_fee DECIMAL(10,2) DEFAULT 500.00,
    bio TEXT,
    is_available TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_doctors_specialization (specialization)
) ENGINE=InnoDB;

-- Doctor weekly schedules
CREATE TABLE doctor_schedules (
    id INT AUTO_INCREMENT PRIMARY KEY,
    doctor_id INT NOT NULL,
    day_of_week ENUM('monday','tuesday','wednesday','thursday','friday','saturday','sunday') NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE CASCADE,
    UNIQUE KEY unique_doctor_day (doctor_id, day_of_week)
) ENGINE=InnoDB;

-- Appointments
CREATE TABLE appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    doctor_id INT NOT NULL,
    appointment_date DATE NOT NULL,
    appointment_time TIME NOT NULL,
    status ENUM('pending','confirmed','completed','cancelled','rejected') DEFAULT 'pending',
    reason TEXT,
    notes TEXT,
    fee DECIMAL(10,2) DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE CASCADE,
    INDEX idx_appointments_date (appointment_date),
    INDEX idx_appointments_status (status)
) ENGINE=InnoDB;

-- Prescriptions
CREATE TABLE prescriptions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    appointment_id INT,
    doctor_id INT NOT NULL,
    patient_id INT NOT NULL,
    diagnosis TEXT,
    medicines TEXT,
    file_path VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE SET NULL,
    FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE CASCADE,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Medical reports uploaded by patients
CREATE TABLE reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    title VARCHAR(150) NOT NULL,
    description TEXT,
    file_path VARCHAR(255) NOT NULL,
    uploaded_by ENUM('patient','doctor','admin') DEFAULT 'patient',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Payments
CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    appointment_id INT NOT NULL,
    patient_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    payment_method ENUM('cash','card','online','insurance') DEFAULT 'cash',
    status ENUM('pending','paid','refunded','failed') DEFAULT 'pending',
    transaction_id VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE CASCADE,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Notifications
CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    type ENUM('info','success','warning','appointment') DEFAULT 'info',
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_notifications_user (user_id, is_read)
) ENGINE=InnoDB;

-- Contact messages
CREATE TABLE contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    subject VARCHAR(200),
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Seed data (password: password123)
INSERT INTO users (email, password, role, full_name, phone) VALUES
('admin@medisync.com', '$2y$10$SOAHHc6FZlYVJyHxi6CBxekm0YnElcYjjO4dJ1lUuuKBPqbPAoi1u', 'admin', 'System Administrator', '03001234567'),
('dr.sarah@medisync.com', '$2y$10$SOAHHc6FZlYVJyHxi6CBxekm0YnElcYjjO4dJ1lUuuKBPqbPAoi1u', 'doctor', 'Dr. Sarah Khan', '03001111111'),
('dr.ahmed@medisync.com', '$2y$10$SOAHHc6FZlYVJyHxi6CBxekm0YnElcYjjO4dJ1lUuuKBPqbPAoi1u', 'doctor', 'Dr. Ahmed Ali', '03002222222'),
('dr.fatima@medisync.com', '$2y$10$SOAHHc6FZlYVJyHxi6CBxekm0YnElcYjjO4dJ1lUuuKBPqbPAoi1u', 'doctor', 'Dr. Fatima Noor', '03003333333'),
('patient@medisync.com', '$2y$10$SOAHHc6FZlYVJyHxi6CBxekm0YnElcYjjO4dJ1lUuuKBPqbPAoi1u', 'patient', 'Ali Hassan', '03004444444'),
('john.doe@medisync.com', '$2y$10$SOAHHc6FZlYVJyHxi6CBxekm0YnElcYjjO4dJ1lUuuKBPqbPAoi1u', 'patient', 'John Doe', '03005555555');

INSERT INTO patients (user_id, date_of_birth, gender, blood_group, address, emergency_contact) VALUES
(5, '1995-03-15', 'male', 'B+', 'Mardan, KPK', '03009999999'),
(6, '1990-07-22', 'male', 'O+', 'Peshawar, KPK', '03008888888');

INSERT INTO doctors (user_id, specialization, qualification, experience_years, consultation_fee, bio) VALUES
(2, 'Cardiology', 'MBBS, FCPS Cardiology', 12, 2500.00, 'Expert in heart diseases and preventive cardiology.'),
(3, 'General Medicine', 'MBBS, MD Internal Medicine', 8, 1500.00, 'Comprehensive primary care and chronic disease management.'),
(4, 'Pediatrics', 'MBBS, DCH Pediatrics', 10, 2000.00, 'Specialized care for infants, children, and adolescents.');

INSERT INTO doctor_schedules (doctor_id, day_of_week, start_time, end_time) VALUES
(1, 'monday', '09:00:00', '17:00:00'),
(1, 'wednesday', '09:00:00', '17:00:00'),
(1, 'friday', '09:00:00', '13:00:00'),
(2, 'tuesday', '10:00:00', '18:00:00'),
(2, 'thursday', '10:00:00', '18:00:00'),
(2, 'saturday', '09:00:00', '14:00:00'),
(3, 'monday', '08:00:00', '16:00:00'),
(3, 'wednesday', '08:00:00', '16:00:00'),
(3, 'friday', '08:00:00', '16:00:00');

INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, status, reason, fee) VALUES
(1, 1, CURDATE(), '10:00:00', 'confirmed', 'Chest pain evaluation', 2500.00),
(1, 2, DATE_ADD(CURDATE(), INTERVAL 3 DAY), '11:00:00', 'pending', 'General checkup', 1500.00),
(2, 3, DATE_ADD(CURDATE(), INTERVAL 1 DAY), '09:30:00', 'pending', 'Child vaccination', 2000.00),
(1, 3, DATE_SUB(CURDATE(), INTERVAL 7 DAY), '14:00:00', 'completed', 'Follow-up visit', 2000.00);

INSERT INTO payments (appointment_id, patient_id, amount, payment_method, status, transaction_id) VALUES
(1, 1, 2500.00, 'card', 'paid', 'TXN001234'),
(4, 1, 2000.00, 'cash', 'paid', 'TXN001235');

INSERT INTO prescriptions (appointment_id, doctor_id, patient_id, diagnosis, medicines) VALUES
(4, 3, 1, 'Mild viral infection', 'Paracetamol 500mg - 3x daily for 5 days\nVitamin C supplement - once daily');

INSERT INTO notifications (user_id, title, message, type) VALUES
(5, 'Appointment Confirmed', 'Your appointment with Dr. Sarah Khan has been confirmed.', 'appointment'),
(2, 'New Appointment Request', 'A new appointment request is pending your approval.', 'info'),
(1, 'Welcome to MediSync', 'System initialized successfully. Manage hospital operations from here.', 'success');
