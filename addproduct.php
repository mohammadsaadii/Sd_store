
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="addproduct.css">
</head>
<body>
<style>
   ion-icon{
    color: black;
    font-size: 3.5em;
    cursor: pointer;
  }
</style>
<a href="manageproduct.php"><ion-icon name="arrow-back-circle"></ion-icon></a>
    <form action="" method = 'POST'  enctype="multipart/form-data">
    <div class="wrapper">
      <div class="form-wrapper sign-up">
        <form action="" method="POST">
          <div class="group">
            <h1>add product</h1>
          <div class="input-group">
            <input type="text" name="name" required />
            <label > Name</label>
          </div>
          <div class="input-group">
            <input type="number" name="price" required />
            <label >Price</label>
          </div>
          <div class="input-group">
            <input type="text" name="desc" required />
            <label >Description</label>
          </div>
          <div>image: <input type="file" name ='img'required> </div>
        <input class="btn" type="submit" name = 'sb' value = add> 
          </div>
        
        </div>
    </form>
    <?php
     include'conn.php';
    if(isset($_POST['sb'])){
     
        $name = $_POST['name'];
        $price = $_POST['price'];
        $desc = $_POST['desc'];

        $img_path = $_FILES['img']['name'];
        $tmp_name = $_FILES['img']['tmp_name'];
        $error = $_FILES['img']['error'];

        if ($error === 0) {
            $img_ex = pathinfo($img_path, PATHINFO_EXTENSION);
            $allowed_exs = array("jpg", 'jpeg', 'png');
    
            if(in_array($img_ex, $allowed_exs)) {
                move_uploaded_file($tmp_name, 'img_product/' . $img_path);
                $query = "INSERT INTO `product`(`name`, `price`, `description`, `image`) 
                VALUES ('$name','$price','$desc','$img_path') ";
                $result = mysqli_query($conn, $query);
                header("location: addproduct.php");
           
            
    
                
                
          }
    }
}


?>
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