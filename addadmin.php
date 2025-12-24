<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="addadmin.css">
</head>
<body><style>
   ion-icon{
    color: black;
    font-size: 3.5em;
    cursor: pointer;
  }
</style><a href="manageadmin.php"><ion-icon name="arrow-back-circle"></ion-icon></a>

<a href="manageadmin.php" class='b'>go back</a>
<div class="wrapper">
      <div class="form-wrapper sign-up">
        <form  method="POST">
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
      <script
type="module"
src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"
></script>
<script
nomodule
src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"
></script>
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
VALUES (' $firstname','$lastname','$username','$pass','$email',2)";
$result = mysqli_query($conn, $query);


}
 