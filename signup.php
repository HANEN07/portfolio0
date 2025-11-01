<?php
include "db.php";
session_start();

if (isset($_POST['username'], $_POST['email'], $_POST['password'])) {

    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

  
    $hashPassword = password_hash($password, PASSWORD_DEFAULT);

    
    $sql = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$hashPassword')";

    
    if($conn->query($sql)){
        echo "Account Created Succussfully ! <a href='/login.html'> Go to login </a>";
    } else{
        echo "Error" . $conn->error;
    }

   }else {
      echo "failed to sign up ";

   }
?>

