<?php
$results = [];
session_start();
if(!isset($_SESSION['user'])){
  header("Location: ./database/login.php");
  exit();
} else {
  include './database/db_connection.php';
  $stmt = $conn->prepare("SELECT id,email,first_name,last_name FROM login WHERE id <> ?");
  $stmt->bind_param("s", $_SESSION['user']);
  $stmt->execute();
  $result = $stmt->get_result();
  $data = $result->fetch_all(MYSQLI_ASSOC);
  foreach($data as $row){
    $results[] = $row;
  }
}
?>
<!DOCTYPE html>
<!--[if lt IE 7]>      <html class="no-js lt-ie9 lt-ie8 lt-ie7"> <![endif]-->
<!--[if IE 7]>         <html class="no-js lt-ie9 lt-ie8"> <![endif]-->
<!--[if IE 8]>         <html class="no-js lt-ie9"> <![endif]-->
<!--[if gt IE 8]>      <html class="no-js"> <!--<![endif]-->
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Task Tracker</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="./CSS/style.css">
    <script src="./JS/title.js"></script>
  </head>
  <body>
    <!--[if lt IE 7]>
      <p class="browsehappy">You are using an <strong>outdated</strong> browser. Please <a href="#">upgrade your browser</a> to improve your experience.</p>
    <![endif]-->
    <?php
      session_start();
      include 'database/nav.php';
      navigation(isset($_SESSION['user']));
    ?>
      <div class="content">
    <?php
      echo '<table>';
      echo '<thead>';
      echo '<tr>';
      echo '<td>ID</td><td>EMAIL</td><td>FIRST NAME</td><td>LAST NAME</td><td>ACTIONS</td>';
      echo '</tr>';
      echo '</thead>';
      foreach($results as $row){
        echo '<tr>';
        echo '<td>'.$row['id'].'</td>';
        echo '<td>'.$row['email'].'</td>';
        echo '<td>'.$row['first_name'].'</td>';
        echo '<td>'.$row['last_name'].'</td>';
        echo '<td><a href="./database/delete_account.php?id='.$row['id'].'">Delete Account</a></td>';
        echo '</tr>';
      }
      echo '</table>';

      echo '<a href="database/register.php">Register New User</a>';

    ?>
      </div>
    </div>
    <script src="" async defer></script>
    <hr id="foot-rule">
  </body>
</html>
