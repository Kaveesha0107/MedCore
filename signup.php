<?php

require 'config.php';

// Fetching user inputs
$ufname = $_POST["fname"];
$ulname = $_POST["lname"];
$uphone = $_POST["phone"];
$uemail = $_POST["email"];
$upwd = $_POST["pwd"];
$default_role = "user";

// Hashing the password
$hashedupwd = password_hash($upwd, PASSWORD_BCRYPT);

// Inserting user into the user table
$sqluser = "INSERT INTO user (email, password, role) VALUES ('$uemail', '$hashedupwd', '$default_role')";

if ($con->query($sqluser)) {
    echo "<script>alert('Form submitted successfully!');</script>";
} else {
    echo "Error: " . $con->error;
}

// Reading the user ID
$sqluseridread = "SELECT user_ID FROM user WHERE email = '$uemail'";
$resultid = $con->query($sqluseridread);

if ($resultid) {
    $result = $resultid->fetch_assoc();
    $userID = $result['user_ID'];

    // Inserting into the patient table
    $sqlpatient = "INSERT INTO patient (user_ID, firstName, lastName,phone) VALUES ('$userID', '$ufname', '$ulname','$uphone')";

    if ($con->query($sqlpatient)) {
        header("Location: home.php");
        exit(); // Ensure to exit after the redirect
    } else {
        echo "Error inserting patient: " . $con->error;
    }
} else {
    echo "Error fetching user ID: " . $con->error;
}

$con->close();

?>
