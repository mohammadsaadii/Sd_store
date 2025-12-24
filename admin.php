<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Log-In | Register</title>
   <link rel="stylesheet" href="admin.css">
  </head>

<body>


<?php
    include 'conn.php';
    session_start();
    $uid = $_SESSION['id'];
    $sql = "SELECT * FROM `user` WHERE `user_id` = '$_SESSION[id]'";
    $res = mysqli_query($conn, $sql);
    
    if(mysqli_num_rows($res) == 0 || $_SESSION['role'] != 2) {
        header("location: logout.php");
    }
?>



<nav>
    <div class="session-info">
        <h1>Welcome <?php echo $_SESSION['f_name']." ".$_SESSION['l_name']; ?></h1>
    </div>
    <div class="icons">
        <ion-icon class="ic" id="person" name="person"></ion-icon>
    </div>
</nav>

    </nav>
    <div class="box">
    <button><a href="Manageadmin.php">Manage Admin</a> <ion-icon class="icon" name="create-outline"></ion-icon></button>
    <button><a href="manageuser.php">Manage user</a><ion-icon class="icon" name="create-outline"></ion-icon></button>
    <button><a href="manageproduct.php">manage product</a><ion-icon class="icon" name="create-outline"></ion-icon></button>
    </div>
    <div class="slider-nav">
            <label><ion-icon class="back-nav" name="chevron-forward-circle-outline"></ion-icon></label>
            <form action=""method="POST">
                <div class="input-group">
                    <input type="text" name="f_name" required placeholder="First Name" value='<?php echo $_SESSION['f_name'];?>'>
                    </div>
                    <div class="input-group">
                        <input type="text" name="L_name" required  placeholder="Last Name" value='<?php echo $_SESSION['l_name'];?>'>
                    </div>
                    <div class="input-group">
                        <input type="text" name="username" id="" required  placeholder="Username" value='<?php echo $_SESSION['username'];?>'>
                    </div>
                    <div class="input-group">
                        <input type="email" name="email" id="" required placeholder="Email" value='<?php echo $_SESSION['email'];?>'>
                    </div>
                    <div class="input-group">
                        <input type="password" name="pass" id="" required placeholder="Password" value='<?php echo $_SESSION['password'];?>'>
                    </div>
                    <input type="submit" name="save" class="btnn" value="save" id="">
                    <a href="logout.php">logout</a>
                    
            </form>
            <?php
require("conn.php");

if(isset($_POST['save'])){
  $name = $_POST['f_name'];
  $lastName = $_POST['L_name'];
  $username = $_POST['username'];
  $email = $_POST['email'];
  $pass = $_POST['pass'];
 
  $q = "UPDATE user set `f_name` = '$name', `l_name` = '$lastName', `username` = '$username', `email` = '$email', `password` = '$pass' where username = '$_SESSION[username]'";
 $r = mysqli_query($conn,$q);
 $_SESSION['f_name'] = $name;
 $_SESSION['l_name'] = $lastName;
 $_SESSION['username']=$username;
 $_SESSION['email'] = $email;
 $_SESSION['password'] = $pass;
 echo"<script> window.location.href='admin.php' </script>";
   
}
?>
        </div>


    <script
      type="module"
      src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"
    ></script>
    <script
      nomodule
      src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"
    ></script>

    <script src="store.js"></script>
</body>
</html>