<?php
include 'config.php';
session_start();

if(!isset($_SESSION['user_ID']) || $_SESSION['user_role'] !=='admin'){
    header("Location: home.php");
    exit();
}else{
$userID=$_SESSION['user_ID'];
}

$sqlcvrequests = "SELECT name, phone, email, jobrole, specialization, yearsofexp, cv_name FROM staffrequest";

$resultquery=$con->query($sqlcvrequests);

$con->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Requests</title>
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
        <li><a href="./managestaff.php">Staff</a></li>
        <li><a href="./dietplanmanagement.php">Diet Plan</a></li>
        <li><a href="./contactusrequests.php">Contact-us Requests</a></li>
    </ul>
    <div class="profile-section">
        <img class="profile-icon" src="./Photos/user-setting.png" width="40px" alt="admin icon">
        <form action="./logout.php" method="post"><button class="logout">Log Out</button></form>
    </div>
</div>

<!-- Main Content -->
<div class="mainsection" id="main-content" >
    <h1 style="margin:20px 0;font-family: 'Fredoka', sans-serif; font-weight: 400;">Staff Requests</h1>
    <div class="user-table">
            <table>
                <thead>
                    <tr>
                        <th>Full Name</th>
                        <th>Contact Number</th>
                        <th>Email</th>
                        <th>Requested Job</th>
                        <th>Contact Number</th>
                        <th>Specialization</th>
                        <th>Years Of Experience</th>
                        <th>CV</th>
                    </tr>
                </thead>
                <tbody>
                    <?php

while ($row = $resultquery->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $row['name'] . "</td>";
    echo "<td>" . $row['phone'] . "</td>";
    echo "<td>" . $row['email'] . "</td>";
    echo "<td>" . $row['jobrole'] . "</td>";
    echo "<td>" . $row['phone'] . "</td>";
    echo "<td>" . $row['specialization'] . "</td>";
    echo "<td>" . $row['yearsofexp'] . "</td>";
    // Provide a download link for the CV
    echo "<td><a href='download_cv.php?cv_name=" . urlencode($row['cv_name']) . "'>Download CV</a></td>";
    echo "</tr>";
}
?>
                </tbody>
            </table>
        </div>
</div>

</body>
</html>
