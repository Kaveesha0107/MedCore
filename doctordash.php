<?php
include 'config.php';
session_start();

if(!isset($_SESSION['user_ID']) || $_SESSION['user_role'] !=='doctor'){
    header("Location: home.php");
    exit();
}else{
$userID=$_SESSION['user_ID'];
$sql = "SELECT * 
        FROM doctor d, user u
        WHERE u.user_ID = d.user_ID && u.user_ID = '$userID'";
$result=$con->query($sql);
$doctor=$result->fetch_assoc();
}
$con->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Dashboard</title>
    <link rel="icon" type="image/png" href="./Photos/logo.png">
    <link rel="stylesheet" href="./Styles/doctordash.css">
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
    <h2 style="color:white; text-align:center;font-family: 'Fredoka', sans-serif; font-weight: 400;">DOCTOR</h2>
    <ul class="sidebar-menu">
        <li><a href="./doctordash.php" class="active">Dashboard</a></li>
        <li><a href="./doctorprofile.php">Profile</a></li>
        <li><a href="./doctorapointments.php">Current Apointments</a></li>
        <li><a href="./doctorworkingtime.php">Working Hours</a></li>
    </ul>
    <div class="profile-section">
        <img class="profile-icon" src="./Photos/user-setting.png" width="40px" alt="admin icon">
        <form action="./logout.php" method="post"><button class="logout">Log Out</button></form>
    </div>
</div>

<!-- Main Content -->
<div class="main-content" id="main-content">
    <div class="section1">
        <h1>Welcome Back Dr. <?php echo $doctor['Doctor_Name']?> !</h1>
        <div class="section1a">
            <div class="card">
                <h2>View Current Appointments</h2>
                <p>You can view and Udatde the status of your current appointments .</p>
                <a href="./doctorapointments.php"><button class="mbtn">Manage Current Appointments</button></a>
            </div>
            <div class="card">
                <h2>Profile Information</h2>
                <p>You can Edit your profile information through here.</p>
                <a href="./doctorprofile.php"><button class="mbtn">Manage your Profile</button></a>
            </div>
        </div>
        <div class="section1b">
            <div class=" card">
                <h2>Working Hours</h2>
                <p>You can manage all the working hours as you need.</p>
                <a href="./doctorworkingtime.php"><button class="mbtn">Manage Working Hours</button></a>
            </div>
        </div>
    </div>
</div>

</body>
</html>
