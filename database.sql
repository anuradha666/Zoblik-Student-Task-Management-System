CREATE DATABASE IF NOT EXISTS student_task_management;
USE student_task_management;

DROP TABLE IF EXISTS tasks;
DROP TABLE IF EXISTS students;

CREATE TABLE students (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE tasks (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    student_id INT UNSIGNED NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT NULL,
    due_date DATE NOT NULL,
    status ENUM('Pending', 'In Progress', 'Completed') NOT NULL DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_tasks_student FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
);

INSERT INTO students (name, email) VALUES
('Alice Johnson', 'alice@example.com'),
('Bob Smith', 'bob@example.com');

INSERT INTO tasks (student_id, title, description, due_date, status) VALUES
(1, 'Complete PHP Assignment', 'Build modules with validations and security.', DATE_ADD(CURDATE(), INTERVAL 7 DAY), 'Pending'),
(2, 'Prepare SQL Schema', 'Create and test relational schema and constraints.', DATE_ADD(CURDATE(), INTERVAL 4 DAY), 'In Progress');
