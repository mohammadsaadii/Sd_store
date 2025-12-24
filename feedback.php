 

<!DOCTYPE html>
<html>
<head>
  <link rel="stylesheet" href="feedback.css">
  <style>
  
  </style>
</head>
<body><a href="store.php"><div class="she"><ion-icon class="icon12" name="chevron-back-outline"></ion-icon></div></a>
  <h2>Rate Us</h2>

  <form method="POST" action="">
    <div class="rating">
      <input type="radio" id="star5" name="rating" value="5" />
      <label for="star5"></label>

      <input type="radio" id="star4" name="rating" value="4" />
      <label for="star4"></label>

      <input type="radio" id="star3" name="rating" value="3" />
      <label for="star3"></label>

      <input type="radio" id="star2" name="rating" value="2" />
      <label for="star2"></label>

      <input type="radio" id="star1" name="rating" value="1" />
      <label for="star1"></label>
    </div>
    <br>
    <div class="comm">
    <label for="comment">Comment:</label><br>
    <textarea id="comment" name="comment" rows="4" cols="50"></textarea><br><br>
    <input type="submit" value="Add" name="submit">
    </div>
    
    
  </form>
</body>
</html>


<?php
include 'conn.php';
session_start();
$uid = $_SESSION['id'];

if (isset($_POST['submit'])) {
  $rating = $_POST["rating"];
  $comment = $_POST["comment"];
  $q = "INSERT INTO `feedback` (`feedback_id`, `user_id`, `rating`, `comment`)
        VALUES (NULL, $uid, '$rating', '$comment')";
  $result = mysqli_query($conn, $q);
  



if ($result) {
 
  }  else {
    echo "Error: " . mysqli_error($conn);
  }
}
?>
<?php
$query = "SELECT u.f_name, u.l_name, f.rating, f.comment
          FROM feedback f
          JOIN user u ON f.user_id = u.user_id";

$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) > 0) {
  echo "<table>";
  echo "<tr>";
  echo "<th>First Name</th>";
  echo "<th>Last Name</th>";
  echo "<th>Rating</th>";
  echo "<th>Comment</th>";
  echo "</tr>";

  while ($row = mysqli_fetch_assoc($result)) {
    $fname = $row['f_name'];
    $lname = $row['l_name'];
    $rating = $row['rating'];
    $comment = $row['comment'];

    echo "<tr>";
    echo "<td>$fname</td>";
    echo "<td>$lname</td>";
    echo "<td>$rating</td>";
    echo "<td>$comment</td>";
    echo "</tr>";
  }


  echo "</table>";
} else {
  echo "No results found.";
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


