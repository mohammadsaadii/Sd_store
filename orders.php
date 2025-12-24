<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">\
    <link rel="stylesheet" href="order.css">
    <title>Document</title>
</head>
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
<body> <a href="store.php"><div class="she"><ion-icon class="icon12" name="chevron-back-outline"></ion-icon></div></a>
<!-- <?php
    include "conn.php";
    
    $uid = $_SESSION['id'];
    $sqll = "SELECT * FROM `order` WHERE `user_id` = '$uid'";
    $ressss = mysqli_query($conn, $sqll);
    $nums = mysqli_num_rows($ressss);
    
    if ($nums != 0) {
        while ($row = mysqli_fetch_assoc($ressss)) {
            echo '<div class="n">
                    <ion-icon name="journal-outline"></ion-icon>
                    <p>name: ' . $row['name'] . '</p>
                  </div>
                  <div class="p">
                    <ion-icon name="logo-usd"></ion-icon>
                    <p>price: ' . $row['p_price'] . '</p>
                  </div>
                  <div class="d">
                    <ion-icon name="albums-outline"></ion-icon>
                    <p>description: ' . $row['description'] . '</p>
                  </div>
                  </div>
                  </div>';
                  
        }
    } else {
        echo "<script>alert('You don't have any order');</script>";
    }
?>
     -->
</body>

<?php
    include "conn.php";
   
    $uid = $_SESSION['id'];
    $sqll = "SELECT * FROM `order` WHERE `user_id` = '$uid'";
    $ressss = mysqli_query($conn, $sqll);
    $nums = mysqli_num_rows($ressss);
    
    if ($nums != 0) {
        echo '<table border="1" >';
        echo '<tr><th>name</th><th>price</th><th>description</th><th>loc</th></tr>';
        
        while ($row = mysqli_fetch_assoc($ressss)) {
            echo '<tr>';
            echo '<td>' . $row['name'] . '</td>';
            echo '<td>' . $row['p_price'] . '</td>';
            echo '<td>' . $row['description'] . '</td>';
            echo '<td>' . $row['description'] . '</td>';
            echo '</tr>';
        }
        
        echo '</table>';
    } else {
        echo "<script>alert('You don\'t have any orders');</script>";
    }
?> <script
type="module"
src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"
></script>
<script
nomodule
src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"
></script>