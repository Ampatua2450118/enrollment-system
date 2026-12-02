CREATE DATABASE IF NOT EXISTS enrollment_db;
USE enrollment_db;

CREATE TABLE enrollments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_number VARCHAR(30) NOT NULL,
    student_name VARCHAR(100) NOT NULL,
    course_name VARCHAR(100) NOT NULL,
    semester VARCHAR(50) NOT NULL,
    status VARCHAR(20) NOT NULL
);

INSERT INTO enrollments (student_number, student_name, course_name, semester, status) VALUES
('2026-101', 'Maya Villanueva', 'Computer Programming 1', '1st Semester 2026-2027', 'Enrolled'),
('2026-102', 'Rico Delos Santos', 'Networking Basics', '1st Semester 2026-2027', 'Enrolled'),
('2026-103', 'Sofia Lim', 'Database Fundamentals', '1st Semester 2026-2027', 'Dropped');
