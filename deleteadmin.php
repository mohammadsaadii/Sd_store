<!DOCTYPE html>
<html>
<head>
    <title>delete </title>
    <link rel="stylesheet" href="delete.css">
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
<a href="manageadmin.php"><div class="she"><ion-icon class="icon12" name="chevron-back-outline"></ion-icon></div></a>
    <?php
    include 'conn.php';
    
    if (isset($_POST['select'])) {
        if (!empty($_POST['selectedadmin'])) {
            $selectedadmin= $_POST['selectedadmin'];
            foreach ($selectedadmin as $Id) {
                $query = "DELETE FROM user WHERE user_id = '$Id'";
                mysqli_query($conn, $query);
            }
        } else {
            echo "<script>alert('You didn\'t select any Admin');</script>";
        }
    }
    
    $query = "SELECT `user_id`, `f_name`, `l_name`, `username` , `email` FROM user where `role` = 2";
    $result = mysqli_query($conn, $query);
    ?>
    <div class="container">
        <h1>Select your choice </h1>
        
        <form method="POST" action="" onsubmit="return confirmDelete();">
            <div class="grid">
                <?php
                while ($row = mysqli_fetch_assoc($result)) {
                    $Id = $row['user_id'];
                    $firstname = $row['f_name'];
                    $lastname = $row['l_name'];
                    $username = $row['username'];
                    $email=$row['email'];
                    // $password=$row[5];
                    if($Id!=$_SESSION['id']){
                    echo "<div class='card'>";
                    echo " <h3>$username</h3>";
                    echo " <p>ID: $Id</p>";
                    echo " <p>Major: $firstname</p>";
                    echo " <p>Email: $lastname</p>";
                    echo " <p>Email: $email</p>";
                    echo "<div class='checkbox-container'>";
                    echo " <input type='checkbox' name='selectedadmin[]' value='$Id' id='checkbox-$Id' class='checkbox-input'>";
                    echo " <label class='checkbox-label' for='checkbox-$Id'>Delete</label>";
                    echo "</div>";
                    echo "</div>";}
                }
                ?>
            </div>
            <div class="delete">
                <button type="submit" class="button" name="select">Delete admin</button>
            </div>
        </form>
    </div>
    <script>
        function confirmDelete() {
            return confirm("Are you sure you want to delete the selected admin?");
        }
    </script>
</body>
</html>
<script
type="module"
src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"
></script>
<script
nomodule
src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"
></script>