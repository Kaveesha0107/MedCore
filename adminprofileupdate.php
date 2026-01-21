<?php
require 'config.php';

session_start();

if (!isset($_SESSION['user_ID']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: home.php");
    exit();
}

//fetchin information
$userID = $_SESSION['user_ID'];
$afname=$_POST['fname'];
$alname=$_POST['lname'];
$aemail=$_POST['email'];
$apassword=$_POST['pwd'];
$aphone=$_POST['phone'];

if($apassword)
{
    $hashedapwd = password_hash($apassword, PASSWORD_BCRYPT);
    
    $sqluser = "UPDATE user
                SET email='$aemail',password = '$hashedapwd'
                Where user_ID = '$userID'";
}
else
{
    $sqluser = "UPDATE user
                SET email='$aemail'
                Where user_ID = '$userID'";
}

$sqladmin = "UPDATE admin
                SET fname='$afname',lastname='$alname',phone='$aphone'
                Where user_ID = '$userID'";


if($con->query($sqluser)){
   
}else{
    echo "Error: " . $con->error;
}
if($con->query($sqladmin)){
    header("Location: admindashboard.php");
}else{
    echo "Error: " . $con->error;
}

$con->close();
?>