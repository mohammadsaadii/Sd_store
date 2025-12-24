<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="addadmin.css">
</head>
<body>
<div class="wrapper">
      <div class="form-wrapper sign-up">
        <form action="" method="POST">
          <h2>Add Admin</h2>
          <div class="group">
          <div class="input-group">
            <input type="text" class="t" name="F_Name" required />
            <label >First Name</label>
          </div>
          <div class="input-group">
            <input type="text" class="t2" name="L_Name" required />
            <label >Last Name</label>
          </div>
          </div>
            <div class="input-group">
            <input type="text" name="username" id="" required />
            <label for="">Username</label>
          </div>
          <div class="input-group">
            <input type="email" name="email" id="" required />
            <label for="">Email</label>
          </div>
          <div class="input-group">
            <input type="password" name="pass" id="" required />
            <label for="">Password</label>
          </div>
          <div class="input-group">
            <input type="password" name="confirm" id="" required />
            <label for=""> confirm Password</label>
          </div>
          <input type="submit"class="btn" value= "Signup" name="signup">

        </form>
      </div>
</body>
</html>
<?php

include("conn.php"); 
if (isset($_POST["signup"])) {
  $firstname=$_POST['F_Name'];
  $lastname=$_POST['L_Name'];

$username=$_POST["username"];
$email = $_POST["email"];
$password = $_POST["pass"];
$pass = password_hash($password,PASSWORD_DEFAULT);


$query = "INSERT INTO `user`(`f_name`,`l_name`,`username`, `password`, `email`, `role`) 
VALUES (' $firstname','$lastname','$username','$pass','$email',1)";
$result = mysqli_query($conn, $query);


}