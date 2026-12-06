# Student Information System

PHP + MySQL + Bootstrap web application for managing students, courses, marks and attendance.
Built from the project report. Runs on a local XAMPP server and works offline (Bootstrap and the Inter font are bundled in `assets/vendor`).

## Setup (XAMPP)

1. Copy this folder into `xampp/htdocs/` (any folder name works).
2. Start **Apache** and **MySQL** from the XAMPP Control Panel.
3. Open phpMyAdmin or MySQL Workbench and run `database/schema.sql`.
4. Optional demo data: run `database/sample_data.sql`.
5. If your MySQL root account has a password, set it in `config/db.php`.
6. Open `http://localhost/<folder-name>/`

Default login: **admin / Admin@123**. Change it after first use.

To change the password, generate a new hash and update the `users` table:

```php
<?php echo password_hash('YourNewPassword', PASSWORD_DEFAULT);
```

## Modules

| Module | What it does |
| --- | --- |
| Students | Add, view, search, edit, delete, student profile report |
| Courses | Course CRUD, assign students to courses per academic year |
| Marks | Enter marks with range checks, automatic percentage |
| Attendance | Mark Present/Absent per course and date, no duplicate sessions |
| Reports | Marks and attendance reports filtered by student, course, semester, date range |

## Notes

- Every query that uses user input is a PDO prepared statement.
- All forms that change data carry a CSRF token; output is escaped with `htmlspecialchars()`.
- Students and courses with related records cannot be deleted (foreign keys); a clear message is shown.
- Pass marks and grade boundaries are not built in, because the report says they must follow the institution's official rules.
