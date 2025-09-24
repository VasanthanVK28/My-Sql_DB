<?php
include 'db-connect.php';

echo "<h2>5. UNION OPERATOR</h2>";

if($conn !== null){     // executes sql query on MYSQL server 
                        //If the query succeeds → $result is a mysqli_result object.
                        //$result is not the data itself, it’s an object that holds the rows returned by the query.
    
                    //Combine unrelated tables
//If two tables don’t have a common column to join, UNION can merge results anyway. Example: emails from customers and suppliers.
    
$result = $conn->query("
        SELECT name AS Names, 'Student' AS type
        FROM students
        UNION
        SELECT course_name AS Names, 'Course' AS type
        FROM courses
        UNION
        SELECT name AS Names, 'Teacher' AS type
        FROM teachers
    ");
} else {
    die('Database connection is not established.');
}

if($result->num_rows > 0){      // return 15 row count (int)
    echo $result->num_rows;
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>Item Name</th><th>Type</th></tr>";
    while($row = $result->fetch_assoc()){
        echo "<tr>
            <td>".(isset($row['Names']) ? $row['Names'] : 'N/A')."</td>
            <td>".(isset($row['type']) ? $row['type'] : 'N/A')."</td>
        </tr>";
    }
    echo "</table><br>";
}
$conn->close();
?>
