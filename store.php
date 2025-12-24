<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="store.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="script.js"></script>
</head>
<body>
<?php
    include 'conn.php';
    session_start();
    $uid = $_SESSION['id'];
    $sql = "SELECT * FROM `user` WHERE `user_id` = '$_SESSION[id]'";
    $res = mysqli_query($conn, $sql);
    
    if(mysqli_num_rows($res) == 0 || $_SESSION['role'] != 1) {
        header("location: logout.php");
    }
?>

   <nav> <div class="nav">
        <a class="logo">SD Fashion <ion-icon name="shirt"></ion-icon></a>
    <div class="side-nav">
            <div class="search">
                <input type="search" placeholder="search" id="searchInput">
                <a href=""><ion-icon class="ICO" name="search"></ion-icon></a>
            </div>
            <div class="icons">
                <ion-icon class="ic" id="person" name="person"></ion-icon>
                <a href="likedproduct.php"><ion-icon class="ic" id="heart" name="heart"></ion-icon></a>
                <a href='orders.php'><ion-icon class="ic" id="bag" name="bag-handle"></ion-icon></a>
            </div>
    </div>
    </div>
    </nav>
    '<ion-icon name='heart-empty' class="heart"></ion-icon>

    <div>
        <div id="searchResults"></div>
    </div>
    <form action="" method="post">
    

    <div class="grid-container">
    <?php 
    include 'conn.php';
    $query = "SELECT * FROM product";
    $result = mysqli_query($conn, $query);
        while($row = mysqli_fetch_array($result)){
        $Id = $row['product_id'];
        $imgPath = "img_product/" . $row['image'];
        $price = $row['price'];
        $name = $row['name'];
        echo "<div class='grid'>";
        echo "<img src='$imgPath' id='slider1' >";
        echo "<label>Name: $name</label>";
        echo"<div class='flex'>";
        echo "<div class='flex'><input type='checkbox' name='selectedproduct[]' value='$Id' id='checkbox-$Id' class='checkbox-input'>";
        echo "<label class='price'>Price: $price</label> ";
        echo"</div>";
        $likedQuery = "SELECT * FROM liked_product WHERE `user_id` = '$uid' AND `product_id` = '$Id'";
        $likedResult = mysqli_query($conn, $likedQuery);
        $num = mysqli_num_rows($likedResult);
      
       
      
        echo"</div>";
        echo "<div class='b'>";
        if ($num != 0) {
            echo "<b><p>You have already liked this Product.</p></b>";
        } else {
            echo "<input type='submit' name='like[$Id]' value='Like'>";
        }
        echo "</div>";
        echo "</div>";
        }
    ?>
  </div>

  <div class="button-container">
    <!-- <button name="like">like</button> -->
    <button name="add">Buy</button>
  </div>

        <?php
            include 'conn.php';
            if(isset($_POST['add'])){
                if (!empty($_POST['selectedproduct'])) {
                $selectedproductt= $_POST['selectedproduct'];
                foreach($selectedproductt as $Id){
                $query = "Select * From product where `product_id` = '$Id'";
                $res = mysqli_query($conn,$query);
                while($row = mysqli_fetch_assoc($res)){
                    $price = $row['price'];
                    $pid = $row['product_id'];
                    $name = $row['name'];
                    $description = $row['description'];
                    $qq = "INSERT INTO `order`(`user_id`, `order_id`, `product_id`, `p_price`,`name`,`description`) VALUES
                     ('$uid',Null,'$pid','$price','$name','$description')";
                    $ress = mysqli_query($conn,$qq);
                    if($ress){
                    }else{
                        echo "<script>alert('You didn\'t select any prodeuct');</script>";

                    }
                    }
                }
            }else{
                echo "<script>alert('You didn\'t select any product');</script>";
            }
            }
            
            ?>
            <?php
            include 'conn.php';
            if(isset($_POST['like'])) {
                foreach ($_POST['like'] as $Id => $likeButton) {
                        $query = "SELECT * FROM product WHERE `product_id` = '$Id'";
                        $res = mysqli_query($conn, $query);
                        
                        while($row = mysqli_fetch_assoc($res)) {
                            $price = $row['price'];
                            $pid = $row['product_id'];
                            $name = $row['name'];
                            $img = 'img_product/' . $row['image'];
                            
                            $qq = "INSERT INTO `liked_product`(`liked_id`, `user_id`, `product_id`, `p_price`, `name`, `image`)
                                    VALUES (Null, '$uid', '$pid', '$price', '$name', '$img')";
                            $ress = mysqli_query($conn, $qq);
                            
                            if($ress) {
                                echo "<script>";
                                echo "setTimeout(function() {";
                                echo "    alert('Liked Successfully!');";
                                echo "    window.location.href = 'store.php';";
                                echo "}, 0);";;
                                echo "</script>";;
                            } else {
                                echo "<script>alert('error');</script>";
                            }
                        }
                    }
                } 
            
            
            ?>
                
                

                </div>
         
            </div>
            </div>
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
        </div>

        
        <?php
require("conn.php");

if(isset($_POST['save'])){
  $name = $_POST['f_name'];
  $lastName = $_POST['L_name'];
  $username = $_POST['username'];
  $email = $_POST['email'];
  $pass = $_POST['pass'];
  $pass2=password_hash($pass,PASSWORD_DEFAULT);
 
  $q = "UPDATE user set `f_name` = '$name', `l_name` = '$lastName', `username` = '$username', `email` = '$email', `password` = '$pass2' where username = '$_SESSION[username]'";
 $r = mysqli_query($conn,$q);
 $_SESSION['f_name'] = $name;
 $_SESSION['l_name'] = $lastName;
 $_SESSION['username']=$username;
 $_SESSION['email'] = $email;
 $_SESSION['password'] = $pass;
 echo"<script> window.location.href='store.php' </script>";
   
}
?>

        <div class="slider-navtop">
            <label class="icon"><ion-icon class="back-navtop" name="chevron-forward-circle-outline"></ion-icon></label>
            <div class="pic">
                <img src="images/1.1.jpg" id="slider1" />
                <label class="p">price:40$</label>
                <label class="p" for="">jacket</label>
            </div>
        </div>
                <footer class="footer">
                <div class="container">
                <div class="row">
                    <div class="footer-col">
                        <h2><a href="feedback.php">any feedback?</a></h2>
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
 



