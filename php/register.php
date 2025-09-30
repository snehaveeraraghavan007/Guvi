<?php
include 'db_connect.php';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $age = $_POST['age'];
    $dob = $_POST['dob'];
    $contact = $_POST['contact'];

    $stmt = $conn->prepare("INSERT INTO users (username, password, age, dob, contact) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssiss", $username, $password, $age, $dob, $contact);

    if($stmt->execute()){
        echo "Registration Successful";
    } else {
        echo "Error: ".$stmt->error;
    }
    $stmt->close();
    $conn->close();
}
?>
