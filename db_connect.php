<?php

$servername = "localhost";   // 
$username = "root";          // 
$password = "";              // 
$dbname = "first_project";   // 

        //Database Connection 

$conn = mysqli_connect($servername, $username, $password, $dbname); //mysqli_connect => built-in function

// Check connection
if (!$conn) {   // die => stops the script and output the error msg.
    die("Connection failed: " . mysqli_connect_error());    //built-in function
}                               //return the specific error msg fro mysql

echo "Connected successfully!";
?>
