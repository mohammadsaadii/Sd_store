<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="likedproduct.css">
    <title>Document</title>
</head>
<body>
<a href="store.php"><div class="she"><ion-icon class="icon12" name="chevron-back-outline"></ion-icon></div></a>
    <?php
include 'conn.php';
session_start();

$uid= $_SESSION['id'];
$query = "SELECT * FROM liked_product WHERE user_id = '$uid'";
$result2 = mysqli_query($conn, $query);
$num = mysqli_num_rows($result2);
if ($num > 0) {
    echo "<h1>List of likedproducts</h1>";
    echo "<div class='grid'>"; 

    while ($row2 = mysqli_fetch_array($result2)) {
        echo "<div class='card'>";
       
        echo "<img src=' $row2[image] '>";
        echo "<p>Product Name: " . $row2["name"] . "</p>";
        echo "<p>Product Price: " . $row2["p_price"] . "</p>";
        echo "<form method='post' action='' onsubmit='return confirmDelete();'>";
        echo "<input type='hidden' name='liked_id' value='" . $row2["liked_id"] . "'>";
        echo "<input type='submit' name='remove_product' value='Remove Product'>";
        echo "</form>";
        echo "</div>";
    }
    
    echo "</div>"; 
    echo "<br>";
} else {
    echo "<h1>You have not liked anyproducts</h1>";
}

if (isset($_POST['remove_product'])) {
    echo "Error deleting product: " ;
    $liked_id = $_POST['liked_id'];
    $delete_query = "DELETE FROM `liked_product` WHERE `liked_id` = '$liked_id'";
    if (mysqli_query($conn, $delete_query)) {
        echo "<script>";
                echo "setTimeout(function() {";
                echo "    alert('Removed Successfully!');";
                echo "    window.location.href = 'likedproduct.php';";
                echo "}, 0);";
                echo "</script>";
    } else {
        echo "Error deleting product: " . mysqli_error($conn);
    }
}

mysqli_close($conn);
?>
    
</body>
<script
            type="module"
            src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"
            ></script>
            <script
            nomodule
            src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"
            ></script>
</html>
