<?php

require 'config.php';

    session_start();

    if(!isset($_SESSION['user_ID']) || $_SESSION['user_role'] !=='user'){
        header("Location: home.php");
        exit();
    }
$userID = $_SESSION['user_ID'];

if (isset($_GET['planID']) && isset($_GET['action']) && $_GET['action'] == 'select'){
$planID=$_GET['planID'];
$selectplan = "INSERT INTO dietplan_patient (user_ID,planID) VALUES ('$userID','$planID')";

$con->query($selectplan);
}

if (isset($_GET['planID']) && isset($_GET['action']) && $_GET['action'] == 'delete'){
    $planID=$_GET['planID'];
    $selectplan = "DELETE FROM dietplan_patient WHERE planID='$planID'";
    
    $con->query($selectplan);

    header("Location:userdashboard.php");
}
?>