<?php
include 'conn.php';

$searchValue = $_POST['search'];

// Perform your database query here
$query = "SELECT * FROM `product` WHERE lower(`name`) LIKE '%$searchValue%'";
$result = mysqli_query($conn, $query);

echo"<div class='grid-container'>";
while ($row = mysqli_fetch_array($result)) {
    $Id = $row['product_id'];
    $imgPath = "img_product/" . $row['image'];
    $price = $row['price'];
    $name = $row['name'];

    echo "<div class='grid'>";
    echo "<img src='$imgPath' id='slider1'>";
    echo "<label>Name: $name</label>";
    echo "<label class='price'>Price: $price</label>";
    echo "</div>";
}
echo "</div>";
?>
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