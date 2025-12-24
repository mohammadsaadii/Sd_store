<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Document</title>
	<link rel="stylesheet" href="admin.css">
</head>
<body><a href="admin.php"><div class="she"><ion-icon class="icon12" name="chevron-back-outline"></ion-icon></div></a>

	<div class="box">
	<button><a href="adduser.php">Add User</a><ion-icon  class="icon" name="person-add-outline"></ion-icon></button>
	<button><a href="deleteuser.php">delete User</a><ion-icon  class="icon" name="person-remove-outline"></ion-icon></button>
	<button><a href="#">List</a><ion-icon class="icon" name="list-outline"></ion-icon></button>
	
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
if (isset($_POST["add"])) {
  $firstname=$_POST["f_name"];
  $lastname=$_POST["l_name"];  
$username=$_POST["username"];

 $email = $_POST["email"];
 $password = $_POST["password"];


 $query = "INSERT INTO `user`(`username`, `password`, `email`, `role`) 
VALUES ('$username','$password','$email',1)";
$result = mysqli_query($conn, $query);


}
 ?>