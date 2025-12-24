<?php
$host="localhost";
$user="root";
$pass="";
$db="clothes store";
$conn =  mysqli_connect($host,$user,$pass,$db);

if (mysqli_connect_errno()) {
    echo "Failed to connect!" . mysqli_connect_error();
}


?>