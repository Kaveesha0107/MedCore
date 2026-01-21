<?php
include 'config.php';
session_start();

if(!isset($_SESSION['user_ID']) || $_SESSION['user_role'] !=='admin'){
    header("Location: home.php");
    exit();
}else{
$userID=$_SESSION['user_ID'];
$sql = "SELECT * 
        FROM admin a, user u
        WHERE u.user_ID = a.user_ID && u.user_ID = '$userID'";
$result=$con->query($sql);
$admin=$result->fetch_assoc();
}
$con->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Management</title>
    <link rel="icon" type="image/png" href="./Photos/logo.png">
    <link rel="stylesheet" href="./Styles/admindash.css">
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
        <li><a href="./managestaff.html" class="active">Staff</a></li>
        <li><a href="./dietplanmanagement.php">Diet Plan</a></li>
        <li><a href="./contactusrequests.php">Contact-us Requests</a></li>
    </ul>
    <div class="profile-section">
        <img class="profile-icon" src="./Photos/user-setting.png" width="40px" alt="admin icon">
        <form action="./logout.php" method="post"><button class="logout">Log Out</button></form>
    </div>
</div>

<!-- Main Content -->
<div class="main-content" id="main-content">
    <div class="section1">
        <h1>Welcome Back <?php echo $admin['fname']?>!</h1>
        <div class="section1a">
            <div class="userManagement card">
                <h2>Manage Doctors</h2>
                <p>You can add , view , update and delete any doctor profile using Doctor management system.</p>
                <a href="managedoctors.php"><button class="mbtn">Manage Doctor Accounts</button></a>
            </div>
            <div class="staffManagement card">
                <h2>Manage Dieticians</h2>
                <p>You can add, view, update, and delete any Dietician profile using the dietician management system.</p>
                <a href="./dieticianmanagement.php"><button class="mbtn">Manage Dietician Accounts</button></a>
            </div>
            <div class="staffManagement card">
                <h2>Staff Requests</h2>
                <p>You can view requests that sent by users to get in to the MED CORE staff.</p>
                <a href="./viewstaffrequest.php"><button class="mbtn">Manage Staff Requests</button></a>
            </div>
        </div>
    </div>
</div>

</body>
</html>
