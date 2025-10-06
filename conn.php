<?php
$servername = "127.0.0.1";
$username = "root";
$password = "";
$dbname = "example2_db";

$conn = new mysqli($servername, $username, $password, $dbname);

function registerUser($username, $email, $password) {
    global $conn;
    $sql = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$password')";
    $conn->query($sql);
}

function loginUser($username, $password) {
    global $conn;
    $sql = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
    $result = $conn->query($sql);
    return $result->fetch_assoc();
}

function selectAllUsers() {
    global $conn;
    $sql = "SELECT * FROM users";
    $result = $conn->query($sql);
    return $result->fetch_all(MYSQLI_ASSOC);
}

print_r(loginUser('rahmanrom', 'abc1223'));


?>