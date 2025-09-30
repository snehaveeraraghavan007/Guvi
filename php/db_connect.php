<?php
$servername = "localhost";
$username = "root";    // your MySQL username
$password = "Sneha@123";        // your MySQL password
$dbname = "guvi_internship";

$conn = new mysqli($servername, $username, $password, $dbname);

if($conn->connect_error){
    die("Connection failed: " . $conn->connect_error);
}
?>
