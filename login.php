<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Log-In | Register</title>
   <link rel="stylesheet" href="login-regiser.css">
  </head>
  <body>
    <nav>
      <a class="logo">SD Clothes <ion-icon name="shirt"></ion-icon></a>

      <ul class="side-bar">
        <li onclick="closeside()">
          <a href="" class="icon2"><ion-icon name="close"></ion-icon></a>
        </li>
        <li><a href="about-us.html" class="">AboutUs</a></li>
        <li><a href="index.html" class="">Home</a></li>
      </ul>

      <ul class="nav">
        <li><a href="about-us.html" class="AboutUs" id="hide">AboutUs</a></li>
        <li><a href="index.html" class="home" id="hide">Home</a></li>
        <li onclick="side()">
          <a href="#" class="icon"><ion-icon name="menu-outline"></ion-icon></a>
        </li>
      </ul>
    </nav>
    <div class="wrapper">
      <div class="form-wrapper sign-up">
        <form action="" method="POST">
          <h2>SignIn</h2>
          <div class="input-group">
            <input type="text" name="f_name" id="" required />
            <label for="">Firstname</label>
          </div>
          <div class="input-group">
            <input type="text" name="l_name" id="" required />
            <label for="">lastname</label>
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
          <div class="sign-link">
            <p>
              Already have account?<a href="#" class="signin-link">Sign In</a>
            </p>
          </div>
        </form>
      </div>

      <div class="form-wrapper sign-in">
        <form action="" method="POST">
          <h2>LogIn</h2>
          <div class="input-group">
            <input type="text" name="username" required />
            <label >Username</label>
          </div>
          <div class="input-group">
            <input type="password" name="password" id="passwordField" required />
            <label >Password</label>
            
          </div>
          <div class="forget-password">
       

          </div>
          <input type="submit" name="login" class="btn" value="Login">
          <div class="sign-link">
            <p>
              Don't have account?<a href="#" class="signup-link">Sign up</a>
            </p>
          </div>
        </form>
      </div>
    </div> <?php
include 'conn.php';
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * from user where username = '$username'";
    $result = mysqli_query($conn, $sql);
    $nums = mysqli_num_rows($result);
    $row = mysqli_fetch_array($result);
    if($nums != 0 &&  password_verify($password,$row['password'])){
        session_start();
            $_SESSION['id']=$row['user_id'];
            $_SESSION['username']=$row['username'];
            $_SESSION['email']=$row['email'];
            $_SESSION['role']=$row['role'];
            $_SESSION['f_name']=$row['f_name'];
            $_SESSION['l_name']= $row['l_name'];
            $_SESSION['password'] = $password;
        

     

        if($row['role']==1){
          header("location:store.php");
        }else if($row['role']==2) {
           header("location:admin.php");}
          
        }else{
      header("Location:index.html");
    }

}
?>


    <footer class="footer">
      <div class="container">
        <div class="row">
          <div class="footer-col">
            <h4>Company</h4>
            <ul>
              <li><a href="#"> Our Service</a></li>
              <li><a href="#">Privacy Policy</a></li>
              <li><a href="#">Affiliate Programs</a></li>
            </ul>
          </div>
          <div class="footer-col">
            <h4>Get Help</h4>
            <ul>
              <li><a href="#">FAQ</a></li>
              <li><a href="#">Shipping</a></li>
              <li><a href="#">Returns</a></li>
              <li><a href="#">Order Status</a></li>
              <li><a href="#">Payment Option</a></li>
            </ul>
          </div>
          <div class="footer-col">
            <h4>Online Shop</h4>
            <ul>
              <li><a href="#">Watch</a></li>
              <li><a href="#">Bag</a></li>
              <li><a href="#">Shoes</a></li>
              <li><a href="#">Dress</a></li>
            </ul>
          </div>
          <div class="footer-col">
            <h4>Follow Us</h4>
            <div class="social-links">
              <a href="#" class="face"
                ><ion-icon name="logo-facebook"></ion-icon
              ></a>
              <a href="#" class="twitt"
                ><ion-icon name="logo-twitter"></ion-icon
              ></a>
              <a href="#" class="insta"
                ><ion-icon name="logo-instagram"></ion-icon
              ></a>
              <a href="#" class="call"
                ><ion-icon name="call-outline"></ion-icon
              ></a>
            </div>
          </div>
        </div>
      </div>
    </footer>

    <script>
      function side() {
        const SideBar = document.querySelector(".side-bar");
        SideBar.style.display = "flex";
      }
      function closeside() {
        const SideBar = document.querySelector(".side-bar");
        SideBar.style.display = "none";
      }
    </script>
    <script
      type="module"
      src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"
    ></script>
    <script
      nomodule
      src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"
    ></script>
    <script src="main.js"></script>
  </body>
</html>

<?php

include("conn.php"); 
if (isset($_POST["signup"])) {
  $firstname=$_POST['f_name'];
  $lastname=$_POST['l_name'];
$username=$_POST["username"];
$email = $_POST["email"];
$password = $_POST["pass"];
$confir=$_POST["confirm"];
if($password != $confir){
  echo"<script>alert('The passwords are not matched')</script>";
  
}else{
  $pass = password_hash($password,PASSWORD_DEFAULT);

$query = "INSERT INTO `user`(`f_name`,`l_name`, `username`, `password`, `email`, `role`) 
VALUES ('$firstname','$lastname','$username','$pass','$email',1)";
$result = mysqli_query($conn, $query);
}

}
?>