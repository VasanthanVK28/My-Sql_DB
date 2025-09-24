<?php
include 'data_connect.php';  // include the connection

// 1. Create students table with extra index
$create_students = "CREATE TABLE IF NOT EXISTS students (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    age TINYINT UNSIGNED,              
    phone_no VARCHAR(15),
    INDEX idx_name (name)              
)";
$conn->query($create_students);
                                        ///integer cannot be -ive
                                        ///NOT NULL -> You must always provide a name
// 2. Create courses table with ENUM and index
$create_courses = "CREATE TABLE IF NOT EXISTS courses (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    course_name VARCHAR(50) NOT NULL,
    duration ENUM('1 Month','2 Months','3 Months','6 Months'),  --ENUM means the value must be one of the listed options only.
    INDEX idx_course_name (course_name) -- Makes searching/filtering by course name much faster.
)";
$conn->query($create_courses);

// 3. Create teachers table with index
$create_teachers = "CREATE TABLE IF NOT EXISTS teachers (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, 
    name VARCHAR(50) NOT NULL,
    subject VARCHAR(50),
    INDEX idx_teacher_name (name)       -- index for searching teachers
)";
$conn->query($create_teachers);

// 4. Create enrollments table with composite index
$create_enrollments = "CREATE TABLE IF NOT EXISTS enrollments (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,     --INT UNSIGNED → integer, no negative values.
    student_id INT UNSIGNED,    --PRIMARY KEY → ensures each enrollment row is unique.
    course_id INT UNSIGNED,
    enrollment_date DATE,   --Links student_id in enrollments → id in students.
    FOREIGN KEY (student_id) REFERENCES students(id),
    FOREIGN KEY (course_id) REFERENCES courses(id),--Links course_id in enrollments → id in courses.
    INDEX idx_student_course (student_id, course_id) -- composite index
)";
$conn->query($create_enrollments);

echo "Tables created successfully<br>";

// ---- Insert sample data ----

// Students
$conn->query("INSERT INTO students (name, age, phone_no) VALUES 
('Alice', 20, '9876543210'),
('Bob', 22, '9876501234')");

// Courses
$conn->query("INSERT INTO courses (course_name, duration) VALUES 
('PHP Basics', '3 Months'),
('MySQL Advanced', '2 Months')");

// Teachers
$conn->query("INSERT INTO teachers (name, subject) VALUES 
('Mr. Smith', 'PHP'),
('Ms. Johnson', 'MySQL')");

// Enrollments
$conn->query("INSERT INTO enrollments (student_id, course_id, enrollment_date) VALUES 
(1, 1, '2025-09-23'),
(2, 2, '2025-09-23')");

echo "Data inserted successfully";

$conn->close();
?>
