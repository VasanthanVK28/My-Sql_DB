<?php
include 'db_connect.php';
                //It combines multiple row values from a column into a single string
$query = "SELECT c.course_name,                                   -- course name
    COUNT(e.student_id) AS total_students,           -- total students in course
    AVG(s.age) AS avg_age,                            -- average age
    SUM(s.age) AS sum_age,                            -- sum of ages
    GROUP_CONCAT(s.name SEPARATOR ', ') AS Student_Names  -- list of student names ensures the names are separated by a comma and a space.
FROM enrollments e
INNER JOIN students s ON e.student_id = s.id       -- join students table
INNER JOIN courses c ON e.course_id = c.id         -- join courses table
GROUP BY c.id, c.course_name    
ORDER BY s.name";       //Ascending Order for Student Name 
//using group by each One row per course

$result = $conn->query($query);

if($result !== FALSE && $result->num_rows > 0){
    echo "<table border='2' cellpadding='5'>";
    echo "<tr>
             <th>Student Names</th>
            <th>Course Name</th>
            <th>Total Students</th>
            <th>Average Age</th>
            <th>Sum of Ages</th>
           
          </tr>";
    while($row = $result->fetch_assoc()){
       echo "<tr>
            <td>".(isset($row['Student_Names']) ? $row['Student_Names'] : 'N/A')."</td>
            <td>".(isset($row['course_name']) ? $row['course_name'] : 'N/A')."</td>
            <td>".(isset($row['total_students']) ? $row['total_students'] : 0)."</td>
            <td>".(isset($row['avg_age']) ? number_format($row['avg_age'], 2) : '0.00')."</td>
            <td>".(isset($row['sum_age']) ? $row['sum_age'] : 0)."</td>
            
         </tr>";
    }
    echo "</table>";
}else{
    echo "No data found or query failed";
}

$conn->close();
?>
