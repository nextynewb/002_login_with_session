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
            <th>Action</th>
        </tr>
    <?php
    foreach($users as $user){
        echo "<tr>";
        echo "<td>" . $user['username'] . "</td>";
        echo "<td>" . $user['email'] . "</td>";
        echo "<td><a href='delete.php?id=" . $user['id'] . "'>Delete</a></td>";
        echo "<td><a href='edit.php?id=" . $user['id'] . "'>Edit</a></td>";
        echo "</tr>";
    }
    ?>
        </table>

</html>
