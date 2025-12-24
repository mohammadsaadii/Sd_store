<!DOCTYPE html>
<html>
<head>
    <title></title>
    
    
    <?php
    include 'conn.php';
    session_start();
    $sql = "SELECT * FROM `user` where `user_id` =  '$_SESSION[id]' and `role`='$_SESSION[role]'";
    $res = mysqli_query($conn,$sql);
    if(mysqli_num_rows($res) == 0){
        header("location: logout.php");
    }
    ?>

</head>
<body>
<a href="manageproduct.php"><div class="she"><ion-icon class="icon12" name="chevron-back-outline"></ion-icon></div></a>

    <?php
    include 'conn.php';

    if (isset($_POST['select'])) {
        if (!empty($_POST['selectedproduct'])) {
            $selectedproduct= $_POST['selectedproduct'];
            foreach ($selectedproduct as $Id) {
                $query = "DELETE FROM product WHERE product_id  = '$Id'";
                mysqli_query($conn, $query);
            }
        } else {
            echo "<script>alert('You didn\'t select any Admin');</script>";
        }
    }

    $query = "SELECT `product_id`, `price`, `name`, `description` , `image` FROM product ";
    $result = mysqli_query($conn, $query);
    ?>
        <form action="" method="post">
            <nav><h1>Select yhe product you want to delete</h1></nav>
 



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
     echo "<img src='$imgPath' id='slider1'>";
     echo "<label class='price'>$price</label>";
     echo "<div class='flex'><input type='checkbox' name='selectedproduct[]' value='$Id' id='checkbox-$Id' class='checkbox-input'>";
     echo "<label>Name: $name</label></div>";
     echo "</div>";
     }
 ?>
</div>


            <div class="delete">
                <button type="submit" class="button" name="select">Delete product</button>
            </div>
        </form>
    </div>
    <script>
        function confirmDelete() {
            return confirm("Are you sure you want to delete the selected admin?");
        }
    </script>
</body><style>
nav h1{margin-top: 50px;
    text-align:  center;
}

.grid-container {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    grid-template-rows: repeat(2, 1fr);
    gap: 10px;
    margin-top: 10px;
  }

  .grid {
    background-color: #ddd;
    padding: 20px;
    text-align: center;
    width: 250px;
    height: 300px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    align-items: center;
    cursor: pointer;
    transition: transform 0.3s ease;
    border-radius: 10px;
  }

  .grid:hover {
    transform: scale(1.05);
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
  }

  #slider1 {
    width: 90%;
    height: 85%;
    margin-bottom: 15px;
  }

  .price {
    color: black;
    font-weight: bold;
  }

  label {
    color: black;
  }

  .flex {
    display: flex;
    gap: 4px;
    align-items: center;
  }

  .button-container {
    display: flex;
    justify-content: flex-end;
    margin-top: 20px;
  }

.delete {
    background-color: black;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s ease;
    margin-bottom: 10px;
    width: 90px;
    margin-right: 10px;
  }

.delete button:hover {
    background-color:#ddd;
    color: black;
  }

  @keyframes fadeIn {
    from {
      opacity: 0;
    }
    to {
      opacity: 1;
    }
  }

  .grid-container {
    animation: fadeIn 1s;
  }    .she{
        font-size: 3em;
        background-color: #555555;
        width: 70px;
        border-radius: 50%;
        cursor: pointer;
        text-align: center;
        transition:all 0.5 ;
        margin-left: 20px;
    }
    .she:hover{
        transform: scale(1.1);
        background-color: #ffffff;
       
    }






</style><script
type="module"
src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"
></script>
<script
nomodule
src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"
></script>
</html>