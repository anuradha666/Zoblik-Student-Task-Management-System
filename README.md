# Student Task Management System

Core PHP + MySQL assignment project implementing student and task management with secure PDO prepared statements.

## Features

- Student CRUD: add, edit, delete, list
- Task CRUD: create, edit, delete, list with student name
- Task status update: pending, in progress, completed
- Client-side validation with JavaScript
- Server-side validation with PHP
- Security basics: prepared statements and escaped output
- Bonus features: task search/filter, pagination, Bootstrap UI, delete confirmation popup

## Tech Stack

- PHP (Core PHP)
- MySQL
- PDO
- HTML/CSS/JavaScript
- Bootstrap 5 (CDN)

## Project Structure

- `index.php` - dashboard/home
- `students.php`, `student_form.php`, `student_delete.php` - student module
- `tasks.php`, `task_form.php`, `task_delete.php`, `task_status.php` - task module
- `config.php` - DB credentials
- `db.php` - PDO connection + helpers
- `validation.js` - client-side form validation
- `database.sql` - SQL schema and sample data

## Setup Steps

1. Place project in your PHP server directory (for example XAMPP `htdocs`).
2. Create database/tables by importing `database.sql` in phpMyAdmin or MySQL CLI.
3. Update DB credentials in `config.php`:
   - `DB_HOST`
   - `DB_PORT`
   - `DB_NAME`
   - `DB_USER`
   - `DB_PASS`
4. Run Apache + MySQL.
5. Open project URL in browser:
   - `http://localhost/Zoblik-Student-Task-Management-System/`

## Database Credentials

Default placeholders in `config.php`:

- Host: `127.0.0.1`
- Port: `3306`
- Database: `student_task_management`
- Username: `root`
- Password: (empty)

Change these to match your local setup.

## Validation Implemented

### Client-side (JavaScript)

- Name must not be empty
- Email must be valid
- Task title minimum 5 characters
- Due date cannot be in the past

### Server-side (PHP)

- Required field checks
- Email format validation
- Duplicate email check
- Task title and due date validation
- Student existence check before assigning task

## Security Notes

- PDO prepared statements used for all user-influenced DB queries
- Output escaping via `htmlspecialchars()` helper (`e()`)
- No deprecated `mysql_*` functions used

## Optional Submission Checklist

- Zip project folder
- Include `database.sql`
- Include this `README.md`
- Add screenshots if required by evaluator
