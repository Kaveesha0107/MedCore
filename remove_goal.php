<?php
include 'config.php';
session_start();

if(!isset($_SESSION['user_ID']) || $_SESSION['user_role'] !=='user'){
    header("Location: home.php");
    exit();
}
$user_id = $_SESSION['user_ID']; 

//Delete
$sql = "DELETE FROM user_goal WHERE user_id = $user_id";
if ($con->query($sql) === TRUE) {
    echo "Goal removed successfully!";
} else {
    echo "Error removing goal: " . $conn->error;
}
$con->close();
?>
