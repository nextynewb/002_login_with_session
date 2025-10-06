<?php
require "conn.php";
session_start();

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit;
}

$users = selectAllUsers();

?>
<html>
    <p>Welcome <?php echo $_SESSION['username']; ?></p>
    <a href="logout.php">Logout</a>
    <table>
        <tr>
            <th>Username</th>
            <th>Email</th>
        </tr>
    </table>
    <?php
    foreach($users as $user){
        echo "<tr>";
        echo "<td>" . $user['username'] . "</td>";
        echo "<td>" . $user['email'] . "</td>";
        echo "</tr>";
    }
    ?>
</html>
