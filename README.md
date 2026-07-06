# CODERUSH

**An Online Coding Test Platform**
Developed by the FIEM CA Department

CODERUSH is a PHP + MySQL web application for conducting online coding tests, quizzes, and MCQ-based exams. It supports three roles — **Admin**, **Teacher**, and **Student** — each with a dedicated dashboard and workflow.

## User Roles & Hierarchy

```
        Students / Teachers
               |
               v
             Admin
```

- **Students** — register, take assigned tests (coding, MCQ, quiz), and view results.
- **Teachers** — register (subject to admin approval), create/manage questions and tests, and track student performance.
- **Admin** — approves teachers, manages test categories, maps questions/students to tests, and oversees the platform.

## Features

- Separate login flows for Admin, Teacher, and Student
- Coding question bank with code editor-based submissions
- MCQ and quiz question banks with category mapping
- Test creation, editing, and scheduling (`admin/exam_set.php`, `admin/adminsetexam.php`)
- Student-to-test and question-to-test mapping tools
- Timed exams with tab-change/activity tracking (`student/tab_change_tracker.php`)
- Result generation and export (PDF/Excel via jsPDF and SimpleXLSXGen)
- Profile management with picture uploads for teachers and students
- Activity/audit logging (`logging.php`, `admin/logtable.php`)

## Tech Stack

- **Backend:** PHP (procedural, PDO for MySQL)
- **Database:** MySQL (schema in [`DB/coderush.sql`](DB/coderush.sql))
- **Frontend:** Bootstrap, jQuery
- **Reporting:** jsPDF, jsPDF-AutoTable, html2canvas, SimpleXLSXGen

## Project Structure

```
CODERUSH-main/
├── admin/                  # Admin panel (question/test/category management, reports)
├── student/                # Student portal (dashboard, exams, results)
├── assets/                 # CSS, JS, fonts, and image assets
├── images/                 # Default/shared images
├── uploads_mcq/            # Uploaded MCQ images
├── teachers_profile_pic/   # Teacher profile pictures
├── DB/                     # Database schema (coderush.sql)
├── ERROR/                  # Error pages
├── connection.php          # Database connection & base URL config
├── index.php               # Teacher/main login entry point
├── register.php            # Teacher registration
└── ...                     # Additional root-level PHP controllers
```

## Getting Started

### Prerequisites

- PHP 7.4+ with PDO MySQL extension (e.g. via XAMPP/LAMPP)
- MySQL/MariaDB
- A web server (Apache recommended)

### Setup

1. Clone the repository into your server's document root, e.g. for XAMPP/LAMPP:
   ```
   git clone https://github.com/Chetansaha47/CODERUSH.git
   ```

2. Create a MySQL database named `coderush` and import the schema:
   ```
   mysql -u root -p coderush < DB/coderush.sql
   ```

3. Update `connection.php` (and `student/connection.php`, `admin/connection.php` if present) with your environment's details:
   ```php
   $_SESSION['base_url'] = 'http://localhost/CODERUSH/';
   $uploadDir = "/opt/lampp/htdocs/CODERUSH/";
   $servername = "localhost";
   $user = "root";
   $password = '';
   $db = "coderush";
   ```

4. Start Apache and MySQL, then visit:
   ```
   http://localhost/CODERUSH/
   ```

## Contributing

Issues and pull requests are welcome. Please open an issue to discuss significant changes before submitting a PR.

## License

This project is licensed under the [Apache License 2.0](LICENSE).
