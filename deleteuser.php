<?php
include 'config.php';


if (isset($_GET['patient_ID'])) {
    $patient_ID = $_GET['patient_ID'];
    $sqluidquery = "SELECT * FROM patient WHERE patient_ID=$patient_ID";
    $queryresult=$con->query($sqluidquery);
    $result=$queryresult->fetch_assoc();
    $uid=$result['user_ID'];

    $deleteuser = "DELETE FROM user WHERE user_ID='$uid'";
    $con->query($deleteuser);
    header("Location:usermanagement.php");
}

?>