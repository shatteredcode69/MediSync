# MediSync Project Report Outline

**Course:** Web Design & Development  
**Institution:** UET Mardan — Department of Computer Science  
**Project:** MediSync – Smart Hospital & Appointment Management System

---

## 1. Introduction

Healthcare facilities require efficient digital systems for appointment scheduling, patient records, and administrative oversight. MediSync addresses these needs through a responsive web platform with role-based access for patients, doctors, and administrators.

## 2. Problem Statement

Manual appointment booking leads to scheduling conflicts, lost medical records, and limited visibility into hospital operations. A centralized system reduces errors and improves patient experience.

## 3. Objectives

- Design responsive UI for all device sizes
- Implement secure authentication with role-based authorization
- Provide CRUD operations for hospital entities
- Integrate analytics, file uploads, dark mode, and external APIs

## 4. Technology Stack

- **Frontend:** HTML5, CSS3, JavaScript, Bootstrap 5, Chart.js
- **Backend:** Core PHP with PDO
- **Database:** MySQL with normalized schema
- **APIs:** Google Maps embed, OpenWeatherMap

## 5. System Design

### 5.1 User Roles

| Role | Capabilities |
|------|--------------|
| Patient | Register, book appointments, upload reports |
| Doctor | Manage schedule, handle appointments, issue prescriptions |
| Admin | Full CRUD, analytics, payment overview |

### 5.2 Database Design

See `ER_DIAGRAM.md` for complete entity relationships.

### 5.3 Architecture

Three-tier architecture: Presentation (PHP views + Bootstrap), Business Logic (PHP includes), Data Layer (MySQL via PDO).

## 6. Implementation

### 6.1 Authentication
- `password_hash()` / `password_verify()` for bcrypt hashing
- PHP sessions for state management
- Token-based password reset

### 6.2 Advanced Features
1. **Dashboard Analytics** — Chart.js with AJAX data from `/api/analytics.php`
2. **File Upload** — Prescriptions, reports, profile images with validation
3. **Dark Mode** — CSS variables + localStorage persistence
4. **API Integration** — Google Maps iframe + Weather API health alerts

## 7. Screenshots

*(Add screenshots of Home, Login, Patient Dashboard, Doctor Dashboard, Admin Analytics)*

## 8. Testing

| Test Case | Expected Result |
|-----------|-----------------|
| Patient registration | Account created, redirect to login |
| Book appointment | Status = pending, doctor notified |
| Doctor accept | Status = confirmed |
| File upload | File saved, record in database |
| Admin analytics | Charts render with live data |

## 9. Conclusion

MediSync demonstrates full-stack web development competencies including responsive design, secure authentication, database integration, and modern UX features suitable for hospital and clinic environments.

## 10. References

- Bootstrap 5 Documentation
- PHP Manual — PDO, Sessions, Password Hashing
- Chart.js Documentation
- MySQL 8 Reference Manual

---

*Expand each section with screenshots and code snippets for final submission.*
