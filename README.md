# MediSync – Smart Hospital & Appointment Management System

A full-stack healthcare management web application built for **Web Design & Development** (UET Mardan Semester Project).

## Features

- **3 User Roles:** Patient, Doctor, Admin
- **Authentication:** Registration, login, password hashing, sessions, forgot/reset password
- **Patient:** Search doctors, book appointments, upload reports, view/download prescriptions
- **Doctor:** Manage schedule, accept/reject appointments, prescriptions, patient history, analytics
- **Admin:** CRUD for doctors/patients/appointments, payments, hospital analytics dashboard
- **Advanced:** Chart.js analytics, file uploads, dark mode (localStorage), Google Maps + Weather API

## Tech Stack

| Layer | Technology |
|-------|------------|
| Frontend | HTML5, CSS3, JavaScript, Bootstrap 5 |
| Backend | Core PHP 8+ |
| Database | MySQL |
| Charts | Chart.js |
| APIs | Google Maps (embed), OpenWeatherMap (optional) |

## Quick Start

1. Copy project to XAMPP: `C:\xampp\htdocs\medisync`
2. Import database: `database/medisync.sql` via phpMyAdmin
3. Edit `config/database.php` if needed (host, user, password)
4. Update `APP_URL` in `config/database.php` to match your path
5. Open: `http://localhost/medisync`

See [docs/SETUP.md](docs/SETUP.md) for detailed instructions.

## Demo Accounts

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@medisync.com | password123 |
| Doctor | dr.sarah@medisync.com | password123 |
| Patient | patient@medisync.com | password123 |

## Folder Structure

```
medisync/
├── admin/          # Admin dashboard & CRUD
├── api/            # AJAX endpoints (analytics, appointments, weather)
├── assets/         # CSS, JS, uploads
├── auth/           # Login, register, forgot password
├── config/         # Database configuration
├── database/       # SQL schema & seed data
├── doctor/         # Doctor module
├── includes/       # Shared PHP (auth, layout, helpers)
├── patient/        # Patient module
├── docs/           # Documentation & ER diagram
├── index.php       # Home page
├── about.php
└── contact.php
```

## Submission Checklist

- [x] Complete source code
- [x] MySQL database file (`database/medisync.sql`)
- [x] Project documentation
- [x] ER Diagram (`docs/ER_DIAGRAM.md`)
- [x] Setup instructions

## Author

Semester 6 — Department of Computer Science, UET Mardan
