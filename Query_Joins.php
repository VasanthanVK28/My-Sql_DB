<?php
include 'db-connect.php'; // Connect to database

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
//$conn=null;

// 1. SELECT - Students with COUNT, AVG, SUM
echo "<h2>1. SELECT</h2>";
                //$conn -> mysql connection object
                //query -> built-in MySQLi method that sends an SQL query to the database.
                //$result -> mysqli_result object.

if($conn !==null){
$result = $conns->query("
    SELECT s.id,s.name ,s.age, s.phone_no,
        (SELECT COUNT(*) FROM students) AS total_students,
        (SELECT AVG(age) FROM students) AS avg_age,
        (SELECT SUM(age) FROM students) AS sum_age
    FROM students s
");}else{
    die("Database connection is not established.");
}
                //count of rows returned by the integer
if($result->num_rows > 0){  // returns all the rows from the student tables. 2 > 0
    //echo $result->num_rows; 

    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>ID</th><th>Name</th><th>Age</th><th>Phone No</th><th>Total Students</th><th>Average Age</th><th>Sum of Ages</th></tr>";
    while($row = $result->fetch_assoc()){ // return an array
        //echo $result->fetch_assoc();
         echo "<tr>
                <td>".(isset($row['id']) ? $row['id'] : 'N/A')."</td>
                <td>".(isset($row['name']) ? $row['name'] : 'N/A')."</td>
                <td>".(isset($row['age']) ? $row['age'] : 'N/A')."</td>
                <td>".(isset($row['phone_no']) ? $row['phone_no'] : 'N/A')."</td>
                <td>".(isset($row['total_students']) ? $row['total_students'] : 'N/A')."</td>
                <td>".(isset($row['avg_age']) ? round($row['avg_age'], 2) : 'N/A')."</td>
                <td>".(isset($row['sum_age']) ? $row['sum_age'] : 'N/A')."</td>
              </tr>";
    }
    echo "</table><br>";
}




// 2. INNER JOIN - Enrollments with Student & Course
echo "<h2>2. INNER JOIN </h2>";
if($conn !==null){
$result = $conn->query("
    SELECT e.id AS enrollment_id, s.name AS student_name, c.course_name, e.enrollment_date
    FROM enrollments e
    INNER JOIN students s ON e.student_id = s.id
    INNER JOIN courses c ON e.course_id = c.id
");}
else
{
    die("Database connection is not established.");
}

if($result->num_rows > 0){
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>Enrollment ID</th><th>Student Name</th><th>Course Name</th><th>Enrollment Date</th></tr>";
    while($row = $result->fetch_assoc()){
        echo "<tr>
        <td>".(isset($row['enrollment_id']) ? $row['enrollment_id'] : 'N/A')."</td>
        <td>".(isset($row['student_name']) ? $row['student_name'] : 'N/A')."</td>
        <td>".(isset($row['course_name']) ? $row['course_name'] : 'N/A')."</td>
        <td>".(isset($row['enrollment_date']) ? $row['enrollment_date'] : 'N/A')."</td>
      </tr>";
    }
    echo "</table><br>";
}



// 3. LEFT JOIN - Show all students and their enrollments
echo "<h2>3. LEFT JOIN </h2>";

if($conn!==null){

$result = $conn->query("
    SELECT s.id AS student_id, s.name AS student_name, c.course_name, e.enrollment_date
    FROM students s
    LEFT JOIN enrollments e ON s.id = e.student_id      
    LEFT JOIN courses c ON e.course_id = c.id
");}
else
{
    die("Database connection is not established.");
}
if($result->num_rows > 0){
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>Student ID</th><th>Student Name</th><th>Course Name</th><th>Enrollment Date</th></tr>";
    while($row = $result->fetch_assoc()){
        echo "<tr>
        <td>".(isset($row['student_id']) ? $row['student_id'] : 'N/A')."</td>
        <td>".(isset($row['student_name']) ? $row['student_name'] : 'N/A')."</td>
        <td>".(isset($row['course_name']) ? $row['course_name'] : 'Not Enrolled')."</td>
        <td>".(isset($row['enrollment_date']) ? $row['enrollment_date'] : '-')."</td>
      </tr>";
    }
    echo "</table><br>";
}



// 4. RIGHT JOIN - Show all courses and enrolled students
echo "<h2>4. RIGHT JOIN </h2>";

if($conn !==null){
$result = $conn->query("
    SELECT c.id AS course_id, c.course_name, s.name AS student_name, e.enrollment_date
    FROM courses c
    RIGHT JOIN enrollments e ON c.id = e.course_id
    RIGHT JOIN students s ON e.student_id = s.id
");}
else
{
    die("Database connection is not established.");
}
if($result->num_rows > 0){
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>Course ID</th><th>Course Name</th><th>Student Name</th><th>Enrollment Date</th></tr>";
    while($row = $result->fetch_assoc()){
echo "<tr>
        <td>".(isset($row['course_id']) ? $row['course_id'] : 'N/A')."</td>
        <td>".(isset($row['course_name']) ? $row['course_name'] : 'N/A')."</td>
        <td>".(isset($row['student_name']) ? $row['student_name'] : 'N/A')."</td>
        <td>".(isset($row['enrollment_date']) ? $row['enrollment_date'] : 'N/A')."</td>
      </tr>";
    }
    echo "</table><br>";
}

$conn->close();

?>
