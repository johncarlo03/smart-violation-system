# Smart Violation Management System (SVMS) – CTU Danao

## Overview
A web-based administrative platform built for **Cebu Technological University – Danao Campus** to modernize the recording, tracking, and resolution of student disciplinary violations. Engineered for **Organizational Reliability** and **Administrative Process Efficiency**, the system digitizes violation logging, graduated offense escalation, student appeals, email notifications, and full system backup and recovery.

---

## Key Features
- **Multi-Role Access Control:** Dedicated dashboards and permissions for **Admin**, **SAO Staff**, **Campus Safety Officers (CSO)**, **Teaching Staff**, and **Students**.
- **RFID Student Identification:** Rapid student lookup and violation logging via RFID scanning for real-time recording accuracy.
- **Graduated Offense & Penalty Tracking:** Structured violation categorization (*Academic*, *Non-Academic*, *Serious*, *Very Serious*) with automated offense-level escalation.
- **Student Appeals & Evidence Management:** Digital appeal submission and violation evidence uploads backed by cloud object storage.
- **Automated Email Notifications:** Client-safe HTML email templates for account verification, password recovery, and violation reminders.
- **Database & Storage Backup / Recovery:** On-demand full system snapshots bundling PostgreSQL custom dumps (`pg_dump`) and Supabase Storage archives (`appeals/` and `evidences/`) into downloadable `.zip` packages with atomic `pg_restore` recovery.
- **Data Privacy Compliance:** Designed in alignment with the **Data Privacy Act of 2012 (RA 10173)** with role-restricted access, password-verified restoration, and encrypted transport.

---

## Tech Stack
- **Backend Framework:** Laravel 12 (PHP 8.2+)
- **Authentication & Verification:** Laravel Breeze (Signed Email Verification & Password Reset)
- **Frontend & Reactive UI:** Blade, Livewire, Alpine.js, Tailwind CSS
- **Database:** PostgreSQL (Hosted on Supabase)
- **Cloud Object Storage:** Supabase Storage (`appeals` & `evidences` buckets)
- **Email Delivery:** SMTP / Mailtrap Integration
- **Backup & Recovery Engine:** PostgreSQL CLI (`pg_dump` / `pg_restore`) & PHP `ZipArchive`
- **Deployment & Infrastructure:** Docker on Render

---

## Local Setup & Installation

### 1. Prerequisites
- PHP 8.2+ with `pdo_pgsql`, `pgsql`, `zip`, and `mbstring` extensions enabled
- Composer & Node.js / NPM
- PostgreSQL Client Tools (`pg_dump` and `pg_restore` matching your Supabase PostgreSQL major version)

### 2. Clone & Install Dependencies
```bash
git clone <repository-url>
cd ctu-smart-violation-system
composer install
npm install && npm run build