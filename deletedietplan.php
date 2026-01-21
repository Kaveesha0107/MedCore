<?php
include 'config.php';
session_start();

if (!isset($_SESSION['user_ID']) || ($_SESSION['user_role'] !== 'admin' && $_SESSION['user_role'] !=='dietician')) {
    header("Location: home.php");
    exit();
}

if (isset($_GET['planID'])) {
    $diet_plan_id = $_GET['planID'];

    $sqldelete = "DELETE FROM dietplan WHERE planID= '$diet_plan_id'";

if($con->query($sqldelete))
{
    echo "<script>alert('Diet plan is Deleted!')</script>";
    header("Location: Dieticiandietplans.php");
}
}

?>