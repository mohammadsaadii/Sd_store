<a href="manageproduct.php"><div class="she"><ion-icon class="icon12" name="chevron-back-outline"></ion-icon></div></a>
<h1>List of product</h1>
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
        echo "<div class='flex'>";
        echo "<label>Name: $name</label></div>";
        echo "</div>";
        }
    ?>
  </div>
  <style>
    h1{
        margin-top: 50px;
        text-align: center;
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
  .she{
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
</style>
<script
type="module"
src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"
></script>
<script
nomodule
src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"
></script>