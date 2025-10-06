<?php
session_start();
require "conn.php";

if($_POST){
    $username = $_POST['username'];
    $password = $_POST['password'];
    $user = loginUser($username, $password);
    if($user){
        $_SESSION['username'] = $user['username'];
        header("Location: index.php");
        exit;
    }else{

        echo "<script>alert('Invalid username or password');</script>";
    }

}
?>
<html>
    <form method="post">
        <input type="text" name="username" placeholder="Username"> <br>
        <input type="password" name="password" placeholder="Password"> <br>
        <button type="submit">Login</button>
    </form>
</html>