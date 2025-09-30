<?php
include "db_connect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST["action"];
    $email = $_POST["email"];

    if ($action == "fetch") {
        $stmt = $conn->prepare("SELECT age, dob, contact FROM users WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            echo json_encode(["success" => true, "user" => $row]);
        } else {
            echo json_encode(["success" => false]);
        }
    }

    if ($action == "update") {
        $age = $_POST["age"];
        $dob = $_POST["dob"];
        $contact = $_POST["contact"];

        $stmt = $conn->prepare("UPDATE users SET age=?, dob=?, contact=? WHERE email=?");
        $stmt->bind_param("isss", $age, $dob, $contact, $email);

        if ($stmt->execute()) {
            echo json_encode(["success" => true]);
        } else {
            echo json_encode(["success" => false]);
        }
    }
}
?>
