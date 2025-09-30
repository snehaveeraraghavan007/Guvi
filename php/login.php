<?php
include 'db_connect.php';
include 'redis.php'; // Redis connection
error_reporting(E_ALL);
ini_set('display_errors', 1);

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $username = $_POST['username'];
    $password = $_POST['password'];

    // check if user exists
    $stmt = $conn->prepare("SELECT id, password FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($id, $hash);

    if($stmt->num_rows > 0){
        $stmt->fetch();
        if(password_verify($password, $hash)){
            // create Redis session
            $redis->set("session_$id", "active", 3600); // session expires in 1 hour
            echo json_encode(["status"=>"success", "user_id"=>$id]);
        } else {
            echo json_encode(["status"=>"error", "message"=>"Incorrect password"]);
        }
    } else {
        echo json_encode(["status"=>"error", "message"=>"User not found"]);
    }

    $stmt->close();
    $conn->close();
}
?>
