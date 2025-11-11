<?php
session_start();
include 'db_connection.php';

$message = "";
$error = 1;

if($_SERVER["REQUEST_METHOD"] == "POST") {
  $username = $_POST['username'];
  $password = $_POST['password'];
  $first = $_POST['first_name'];
  $last = $_POST['last_name'];
  $password = password_hash($password, PASSWORD_DEFAULT);

  // Check if username already exists
  $checkEmailStmt = $conn->prepare("SELECT email FROM login where email = ?");
  $checkEmailStmt->bind_param("s",$username);
  $checkEmailStmt->execute();
  $checkEmailStmt->store_result();

  if ($checkEmailStmt->num_rows > 0){
    $message = "Username is not available";
  } else {
    $stmt = $conn->prepare("INSERT INTO login (email, password, first_name, last_name) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss",$username,$password,$first,$last);

    if($stmt->execute()){
      $stmt->close();
      $stmt = $conn->prepare("SELECT id FROM login where email = ?");
      $stmt->bind_param("s",$username);
      if($stmt->execute()){
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
          $stmt->bind_result($id);
          $stmt->fetch();
          $message = "Account created successfully. You will be redirected soon.";
          $error = 0;
          session_start();
          if(!isset($_SESSION['user'])){
            header("refresh:5;url=../index.php");
            $_SESSION['user'] = $id;
            $_SESSION['username'] = $username;
          }
        } else {
          $message = "Error: ".$stmt->error;
        }
      } else {
        $message = "Error: ".$stmt->error;
      }
    } else {
      $message = "Error: ".$stmt->error;
    }
    $stmt->close();
  }
  $checkEmailStmt->close();
  $conn->close();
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
    <title>Register</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../CSS/style.css">
    <script src="../JS/title.js"></script>
    <script src="../JS/message.js"></script>
  </head>
  <body>
    <!--[if lt IE 7]>
      <p class="browsehappy">You are using an <strong>outdated</strong> browser. Please <a href="#">upgrade your browser</a> to improve your experience.</p>
    <![endif]-->
    <?php
      include 'nav.php';
      navigation(isset($_SESSION['user']),$to_root="../");
    ?>
    <div class="content">
      <h1>Register</h1>
      <div id="submission-message-holder"><p></p></div>
      <?php

        echo '<form method="post" class="form-control">';
          echo '<div>';
            echo '<label for="username">Email: </label>';
            echo '<input type="text" name="username" id="username" class="text-input-small" required>';
          echo '</div>';
          echo '<div>';
            echo '<label for="password">Password: </label>';
            echo '<input type="password" name="password" id="password" class="text-input-small" required>';
          echo '</div>';
          echo '<div>';
            echo '<label for="first_name">First Name: </label>';
            echo '<input type="text" name="first_name" id="first_name" class="text-input-small" required>';
          echo '</div>';
          echo '<div>';
            echo '<label for="last_name">Last Name: </label>';
            echo '<input type="text" name="last_name" id="last_name" class="text-input-small" required>';
          echo '</div>';
          echo '<div>';
            echo '<button type="submit" name="register" class="submit-button">Submit</button>';
          echo '</div>';
        echo '</form>';
      if(isset($message) && !empty($message)){
        echo '<script>submissionMessage("'.$message.'",'.$error.');</script>';
      }
      ?>
    </div>
    <script src="" async defer></script>
    <hr id="foot-rule">
  </body>
</html>
