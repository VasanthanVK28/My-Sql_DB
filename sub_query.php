<?php
include 'db_connect.php';

// Query: Get course details along with total students using a subquery

//enrollment is the main table in this select query.
$query = "SELECT c.course_name,
    (SELECT COUNT(*) 
     FROM enrollments e 
     WHERE e.course_id = c.id) AS total_students,
    (SELECT GROUP_CONCAT(s.name SEPARATOR ', ')
     FROM students s
     INNER JOIN enrollments e2 ON s.id = e2.student_id
     WHERE e2.course_id = c.id) AS student_names
FROM courses c";    

///11 . inner join -> joins enrollment table into student table .
///filter condition
///using where filter the specific datas 
//without using where clause -->The subquery would pull all students across all courses.

$result = $conn->query($query);

//var_dump($resut)
if($result !== FALSE && $result->num_rows > 0){
    //echo $result->num_rows;
    while($row = $result->fetch_assoc()){
    echo "Course: " . (isset($row['course_name']) ? $row['course_name'] : 'N/A') . "<br>";
    echo "Total Students: " . (isset($row['total_students']) ? $row['total_students'] : 0) . "<br>";
    echo "Students: " . (isset($row['student_names']) ? $row['student_names'] : 'No students') . "<br><br>";

    }
} else {
    echo "No data found";
}

$conn->close();

//$a = 5;       // integer
//$b = "5";     // string

//if ($a !== $b) {
  //  echo "Not equal";
//} else {
  //  echo "Equal";
//}
$arr = ["Apple", "Banana"];
var_dump($arr);

?>

