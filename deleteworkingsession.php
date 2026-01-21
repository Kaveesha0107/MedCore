<?php
include 'config.php';
session_start();

if(!isset($_SESSION['user_ID']) || $_SESSION['user_role'] !=='doctor'){
    header("Location: home.php");
    exit();
}

if (isset($_GET['session_ID']))
{
    $sessionID = $_GET['session_ID'];

    $sqlse="SELECT * FROM workingsessions WHERE session_ID = '$sessionID'";
    $resultse=$con->query($sqlse);
    $sessionedit=$resultse->fetch_assoc();
}

$sqlsession = "DELETE FROM workingsessions WHERE session_ID  = '$sessionID'";

$deletesession=$con->query($sqlsession);

if($deletesession){
    echo "<script>
    alert('You have successfully deleted the working session!');
    window.location.href = 'doctorworkiNgtime.php';
</script>";
} else {
    echo "Error: " . $con->error;
}

$con->close();
?>