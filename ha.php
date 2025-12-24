<?php
require("conn.php");

$s = "SELECT * from user ";
$r = mysqli_query($conn,$s);
while($row = mysqli_fetch_array($r)){
    $username = $row['username'];
    $pass = $row['password'];
    $pass = password_hash($pass,PASSWORD_DEFAULT);

    $u = "UPDATE user set password ='$pass' where username = '$username'";
    $e = mysqli_query($conn,$u);
}


?>