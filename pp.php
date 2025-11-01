


<?php
include "db.php";


if($_POST['username'] && $_POST['password']) {
    $username = $_POST['username'];
    $password = $_POST['password'];

   
   $sql = "SELECT * FROM user WHERE username = '$username'";
   $result = $conn->query($sql);
   
if( $result->num_rows >0)   {
    $user = $result->fetch_assoc();

}
if(password_verify($password,$user['password'] )){
    echo "login succussflly . $username";
}    
else {
    echo "login failed";
}
}
?>




