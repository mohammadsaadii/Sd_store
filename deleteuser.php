<!DOCTYPE html>
<html>
<head>
    <title></title>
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
    <style>
            .she{
        font-size: 3em;
        background-color: black;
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
</head>
<body>
<a href="manageuser.php"><class="icon" ion-icon class="icon12" name="chevron-back-outline"></class=></a>

    <?php
    include 'conn.php';
    
    if (isset($_POST['select'])) {
        if (!empty($_POST['deleteuser'])) {
            $deleteuser= $_POST['deleteuser'];
            foreach ($deleteuser as $Id) {
                $query = "DELETE FROM user WHERE user_id = '$Id'";
                mysqli_query($conn, $query);
            }
        } else {
            echo "<script>alert('You didn\'t select any user');</script>";
        }
    }
    
    $query = "SELECT `user_id`, `f_name`, `l_name`, `username` , `email` FROM user where `role` = 1";
    $result = mysqli_query($conn, $query);
    ?>

    <div class="container">
        <h1>Select Your Choice</h1>
        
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
                    echo "<div class='card'>";
                    echo " <h3>$username</h3>";
                    echo " <p>ID: $Id</p>";
                    echo " <p>Firstname: $firstname</p>";
                    echo " <p>Lastname: $lastname</p>";
                    echo " <p>Email: $email</p>";
                    echo "<div class='checkbox-container'>";
                    echo " <input type='checkbox' name='deleteuser[]' value='$Id' id='checkbox-$Id' class='checkbox-input'>";
                    echo " <label class='checkbox-label' for='checkbox-$Id'>Delete</label>";
                    echo "</div>";
                    echo "</div>";
                }
                ?>
            </div>
            <div class="delete">
                <button type="submit" class="button" name="select">Delete user</button>
            </div>
        </form>
    </div>
    <script>
        function confirmDelete() {
            return confirm("Are you sure you want to delete the selected user?");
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