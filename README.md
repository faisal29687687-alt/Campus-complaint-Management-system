# Campus Complaint and Maintenance Management System

**COMSATS University Islamabad, Sahiwal Campus**  
**Department of Computer Science**  
**Course:** Software Project Management (`CSE-494`) — Final Term Examination  
**Student Name:** Faisal Islam Liaqat  
**Registration / Roll No:** `FA23-BSE-055`  
**Instructor:** Mr. Bilal Shabbir Qaisar

---

## 1. Project Overview

The **Campus Complaint and Maintenance Management System** is a complete, locally hosted PHP & MySQL web application that enables university students to report campus facility issues (classrooms, laboratories, furniture, electricity, internet connectivity, and other) and allows administrators to review complaints, update their statuses, add official maintenance remarks, and generate printable summary reports.

The application is **100% offline-ready**: it uses local CSS, vanilla JavaScript, inline SVG icons, and pure CSS/SVG charts — with **zero external CDNs, APIs, or cloud services**.

---

## 2. Mandatory Project Restrictions Compliance

| # | Restriction | Status | Implementation |
|---|---|---|---|
| 1 | 3-day completion plan | Compliant | Structured Day 1–3 plan in Section 6 |
| 2 | Maximum 3 main functional modules | Compliant | Student Management, Complaint Management, Reports & Monitoring |
| 3 | Only ONE database technology | Compliant | MySQL (InnoDB, `utf8mb4`) |
| 4 | Maximum 2 user roles | Compliant | `student` and `admin` |
| 5 | Maximum 5 database tables | Compliant | **2 tables only**: `users` and `complaints` |
| 6 | No AI or Machine Learning | Compliant | None |
| 7 | No ChatGPT API | Compliant | None |
| 8 | No third-party automation tools | Compliant | None |
| 9 | No payment gateway | Compliant | None |
| 10 | No external APIs | Compliant | None |
| 11 | No cloud-based services | Compliant | 100% local XAMPP |
| 12 | At least 3 working functionalities | Compliant | Auth, Submit, Track, Search/Filter, Update Status, Reports |
| 13 | At least 3 test cases (incl. 1 negative) | Compliant | 7 documented test cases (incl. 4 negative tests) in Section 8 |
| 14 | Maximum 2 additional features | Compliant | 1 additional feature: CSV Report Export (pure PHP) |

---

## 3. System Modules

### Module 1: Student Management (`auth/`, `student/`)
- Student self-registration (server-enforced `'student'` role, duplicate email check, bcrypt password hashing)
- Secure login & logout using PHP sessions (`session_regenerate_id(true)`)
- Student dashboard with personal KPI cards, resolution progress bar, and recent complaints
- Submit complaint form with 6 required categories, client + server validation, and live character counter
- My Complaints page with search, category/status filters, detail modal, visual status timeline, and admin remarks (strictly scoped to the logged-in student)

### Module 2: Complaint Management — Administrator (`admin/`)
- Protected administrator dashboard with system-wide KPI cards, category bar chart, status SVG donut chart, and priority queue
- Manage All Complaints table with search (by Ref ID, title, student name, or email), category filter, and status filter
- Review modal and fallback server-rendered `?view=ID` panel
- Update complaint status (`Pending`, `In Progress`, `Resolved`, `Rejected`) and add official `admin_remarks`
- Automatic `updated_at` timestamp tracking

### Module 3: Reports & Monitoring (`admin/reports.php`)
- Total, Pending, In Progress, Resolved, and Rejected counts with Resolution Rate %
- Optional filters by Category, Status, and Date Range (`from_date`, `to_date`)
- Print-ready university letterhead, visual charts, category-wise summary table, detailed complaint register, and signature block
- One-click **Print / Save as PDF** (`window.print()` with dedicated `@media print` stylesheet)
- One-click **Export CSV** (pure PHP `fputcsv` with formula-injection protection and UTF-8 BOM for Excel)

---

## 4. Database Design (MySQL — 2 Tables Only)

```mermaid
erDiagram
    USERS ||--o{ COMPLAINTS : submits
    USERS {
        int id PK
        varchar full_name
        varchar email UK
        varchar password
        enum role "student | admin"
        timestamp created_at
    }
    COMPLAINTS {
        int id PK
        int student_id FK
        varchar title
        enum category "Classroom | Laboratory | Furniture | Electricity | Internet Connectivity | Other"
        text description
        enum status "Pending | In Progress | Resolved | Rejected"
        text admin_remarks
        timestamp created_at
        timestamp updated_at
    }
```

- Foreign Key: `complaints.student_id` → `users.id` (`ON DELETE CASCADE ON UPDATE CASCADE`)
- Passwords stored strictly as bcrypt hashes via `password_hash($password, PASSWORD_DEFAULT)` and verified via `password_verify()`
- Schema file: [`database/campus_complaints.sql`](database/campus_complaints.sql)

---

## 5. Folder Structure

```text
campus-complaint-system/
├── index.php                      # Landing page (live stats + module overview)
├── config/
│   └── database.php               # PDO connection, BASE_URL auto-detect & first-run seeder
├── includes/
│   ├── auth.php                   # Session config, login/logout helpers, RBAC guards
│   ├── functions.php              # Escaping, CSRF, flash messages, stats & inline SVG icons
│   ├── header.php                 # Shared sidebar/topbar layout
│   └── footer.php                 # Shared footer + JS include
├── auth/
│   ├── login.php                  # Shared Student/Admin login
│   ├── register.php               # Student registration
│   └── logout.php                 # Secure session destruction
├── student/
│   ├── dashboard.php              # Module 1: Student KPIs & recent complaints
│   ├── submit_complaint.php       # Module 1: Validated complaint submission form
│   └── my_complaints.php          # Module 1: Student complaint list, filters & details
├── admin/
│   ├── dashboard.php              # Module 2: Admin KPIs, SVG charts & priority queue
│   ├── manage_complaints.php      # Module 2: Search, filter, status & remarks management
│   └── reports.php                # Module 3: Filters, printable summary report & CSV export
├── assets/
│   ├── css/style.css              # Complete offline responsive + @media print design system
│   ├── js/app.js                  # Vanilla JS (sidebar, modals, char count, validation)
│   └── images/campus-logo.svg     # Vector university crest
├── database/
│   └── campus_complaints.sql      # MySQL schema (2 tables)
└── README.md                      # Documentation, installation & test plan
```

---

## 6. Three-Day Development Plan

- **Day 1 — Planning, Design & Authentication**
  - Project initiation, requirements analysis, restrictions check
  - Database schema design (`users`, `complaints`)
  - Offline UI/UX design system (`style.css`, `campus-logo.svg`, inline SVG icons)
  - Secure authentication system (`login.php`, `register.php`, `logout.php`, `auth.php`)
- **Day 2 — Core Complaint Workflows**
  - Student dashboard, complaint submission with validation, personal complaint tracker
  - Administrator dashboard, complaint management, search/filter, status & remarks update
- **Day 3 — Reporting, Testing & Documentation**
  - Reports & Monitoring module (KPIs, charts, category summary, printable layout, CSV export)
  - Security review (prepared statements, CSRF tokens, XSS escaping, role guards)
  - Test execution checklist, bug fixing, documentation & demonstration preparation

---

## 7. Installation & Setup Guide (Windows + XAMPP)

1. **Install XAMPP** (if not already installed): download XAMPP for Windows from `https://www.apachefriends.org/` and install with **Apache** and **MySQL** checked.
2. **Copy the Project Folder** into XAMPP's `htdocs` directory:
   ```text
   C:\xampp\htdocs\campus-complaint-system\
   ```
3. **Start Servers:** Open the **XAMPP Control Panel** and click **Start** beside **Apache** and **MySQL** (both should turn green).
4. **Import the Database:**
   - Open your browser and go to `http://localhost/phpmyadmin`
   - Click the **Import** tab at the top.
   - Choose `C:\xampp\htdocs\campus-complaint-system\database\campus_complaints.sql`.
   - Click **Import** (or **Go**).
   - Confirm that the `campus_complaints` database appears with 2 tables: `users` and `complaints`.
5. **Run the Application:**
   - Open `http://localhost/campus-complaint-system/` in your browser.
   - On the very first load, `config/database.php` automatically seeds the default **Administrator account**, **2 sample Student accounts**, and **8 realistic campus complaints** using genuine PHP `password_hash()` hashes!

### Default Login Credentials

| Role | Email | Password |
|---|---|---|
| **Administrator** | `admin@cuisahiwal.edu.pk` | `Admin@123` |
| **Student 1** | `faisal.liaqat@cuisahiwal.edu.pk` | `Student@123` |
| **Student 2** | `ayesha.khan@cuisahiwal.edu.pk` | `Student@123` |

---

## 8. Functional Test Cases (Verification Checklist)

> **Note:** Execute these test cases in your browser after starting XAMPP Apache & MySQL and record your actual screenshots/results for your Final Term Report.

| ID | Test Case | Type | Steps | Expected Result | Status |
|---|---|---|---|---|---|
| **TC-01** | **Valid Complaint Submission** | Positive | Log in as Student → Submit Complaint → Enter title `"Broken AC in Room B-201"`, category `Classroom`, description `"The AC unit in Room B-201 is leaking water and not cooling."` → Click **Submit Complaint**. | Success banner shows reference ID (e.g., `CMP-0009`). Complaint appears at top of **My Complaints** and **Student Dashboard** with status `Pending`. | Ready to verify on XAMPP |
| **TC-02** | **Empty Complaint Submission** | **Negative** | Log in as Student → Submit Complaint → Leave Title, Category, and Description blank → Click **Submit Complaint**. | Red validation error banner lists all 3 required fields. Form is NOT submitted and no row is added to `complaints` table. | Ready to verify on XAMPP |
| **TC-03** | **Administrator Updates Complaint** | Positive | Log in as Admin → **Manage Complaints** → Click **Manage** on the complaint from TC-01 → Change status to `Resolved` → Enter remark `"AC serviced and drain pipe fixed."` → Click **Update Complaint**. Log back in as Student. | Admin sees success message and status badge `Resolved`. Student's **My Complaints** shows updated status `Resolved` and remark `"AC serviced and drain pipe fixed."`. | Ready to verify on XAMPP |
| **TC-04** | Duplicate Email Registration | Negative | Open Register page → Submit an already-registered email (`faisal.liaqat@cuisahiwal.edu.pk`). | Error banner: `"An account with this email address already exists."` No duplicate row created. | Ready to verify on XAMPP |
| **TC-05** | Unauthorized Admin Access | Negative | While logged in as Student, manually visit `/admin/dashboard.php` or `/admin/reports.php`. | Access denied flash message; user redirected back to `/student/dashboard.php`. | Ready to verify on XAMPP |
| **TC-06** | Student Data Isolation (IDOR) | Negative | As Student 1, visit `/student/my_complaints.php?view=<Student2_complaint_id>`. | Error banner: `"Complaint not found or you do not have permission to view it."` Redirected back safely. | Ready to verify on XAMPP |
| **TC-07** | Printable Summary Report & CSV | Positive | Log in as Admin → **Reports & Summary** → Filter by Category/Status → Click **Print / Save as PDF** and **Export CSV**. | Print preview renders clean letterhead, KPIs, charts, summary table, register, and signature lines (no sidebar/buttons). CSV downloads with matching rows. | Ready to verify on XAMPP |

---

## 9. Security Controls Implemented

- **Password Hashing:** `password_hash()` (bcrypt) and `password_verify()`
- **SQL Injection Prevention:** PDO prepared statements with `PDO::ATTR_EMULATE_PREPARES => false`
- **XSS Prevention:** All dynamic output escaped with `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`
- **CSRF Protection:** Per-session random token checked on every state-changing `POST` request (`hash_equals`)
- **Session Hardening:** `HttpOnly`, `SameSite=Lax`, `use_strict_mode=1`, `session_regenerate_id(true)` on login
- **Strict RBAC & Ownership Checks:** Students cannot reach `/admin/*` pages and cannot read other students' complaints
- **CSV Formula Injection Protection:** Leading `=`, `+`, `-`, `@` neutralized in CSV exports

---

## 10. Quick Practical Demonstration Flow (For Viva / Exam)

1. Open `http://localhost/campus-complaint-system/` — briefly show the landing page, live stats, and 3 modules.
2. Open **Register** (`auth/register.php`) — register a new student account (or log in with Faisal's seeded account).
3. On **Student Dashboard**, show KPI cards and resolution progress bar.
4. Go to **Submit Complaint** — first click Submit with empty fields to demonstrate **TC-02 (Negative Test)**, then submit a real complaint (**TC-01**).
5. Show the new complaint in **My Complaints** with `Pending` status and click **View** to open the details modal + timeline.
6. Log out and sign in as **Administrator** (`admin@cuisahiwal.edu.pk` / `Admin@123`).
7. Show **Admin Dashboard** KPIs, Category bar chart, and Status SVG donut chart.
8. Go to **Manage Complaints** — search/filter, click **Manage**, change status to `Resolved`, add remarks (**TC-03**).
9. Go to **Reports & Summary** — demonstrate filtering, click **Print / Save as PDF** (show clean print preview), and optionally **Export CSV**.
10. Open `phpMyAdmin` and show the exact **2 MySQL tables** (`users` and `complaints`) with hashed passwords and foreign key relationship.
