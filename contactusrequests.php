<?php
include 'config.php';
session_start();

if(!isset($_SESSION['user_ID']) || $_SESSION['user_role'] !=='admin'){
    header("Location: home.php");
    exit();
}else{
$userID=$_SESSION['user_ID'];
}

$sqlcvrequests = "SELECT * FROM contactus";

$resultquery=$con->query($sqlcvrequests);

$con->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us Requests</title>
    <link rel="icon" type="image/png" href="./Photos/logo.png">
    <link rel="stylesheet" href="./Styles/usermanagement.css">
    <!--Fonts-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@300..700&display=swap" rel="stylesheet">
</head>
<body>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <div class="logo-container">
        <a href="#"><img src="./Photos/logo.png" width="100px"></a>
    </div>
    <h2 style="color:white; text-align:center;font-family: 'Fredoka', sans-serif; font-weight: 400;">ADMIN</h2>
    <ul class="sidebar-menu">
        <li><a href="./admindashboard.php">Dashboard</a></li>
        <li><a href="./Admin profile.php">Profile</a></li>
        <li><a href="./usermanagement.php">Patient</a></li>
        <li><a href="./managestaff.php" >Staff</a></li>
        <li><a href="./dietplanmanagement.php">Diet Plan</a></li>
        <li><a href="./contactusrequests.php" class="active">Contact-us Requests</a></li>
    </ul>
    <div class="profile-section">
        <img class="profile-icon" src="./Photos/user-setting.png" width="40px" alt="admin icon">
        <form action="./logout.php" method="post"><button class="logout">Log Out</button></form>
    </div>
</div>

<!-- Main Content -->
<div class="mainsection" id="main-content" >
<h1 style="margin:20px 0;font-family: 'Fredoka', sans-serif; font-weight: 400;">Contact Us Requests</h1>
    <div class="user-table">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Message</th>
                    </tr>
                </thead>
                <tbody>
                    <?php

while ($row = $resultquery->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $row['name'] . "</td>";
    echo "<td>" . $row['email'] . "</td>";
    echo "<td>" . $row['message'] . "</td>";
    echo "</tr>";
}
?>
                </tbody>
            </table>
        </div>
</div>

</body>
</html>
