<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="order.css">
    <title>Document</title>
</head>
<style>
    .table{
        width: 100%;
    }
</style>
<a href="manageadmin.php"><div class="she"><ion-icon class="icon12" name="chevron-back-outline"></ion-icon></div></a>
<body>
    <?php
    require("conn.php");

   
echo "<table class = 'table 'border = 2>";
echo "<th> username </th> ";
echo "<th> first name </th> ";
echo "<th> last name </th> ";
echo "<th> email </th> ";
echo "<th> password </th> ";
echo "<th> role </th> ";



$query = "SELECT * FROM `user` where role = 2 ";





$result = mysqli_query($conn, $query);
   
    while($row = mysqli_fetch_array($result)){
    echo"<tr align = center >";
    
    echo "<td> $row[1]</td>";
    echo "<td> $row[2]</td>";
    echo "<td>$row[3] </td>";
    echo "<td> $row[4]</td>";
    echo "<td> $row[5]</td>";
    echo "<td> $row[6]</td>";
  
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