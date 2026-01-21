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
    <title>Admin Dashboard</title>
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
        <li><a href="./admindashboard.php" class="active">Dashboard</a></li>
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
<div class="main-content" id="main-content">
    <div class="section1">
        <h1>Welcome Back <?php echo $admin['fname']?>!</h1>
        <div class="section1a">
            <div class="userManagement card">
                <h2>Manage All Registered Users</h2>
                <p>You can view and delete any registered user accounts using the user management system.</p>
                <a href="./usermanagement.php"><button class="mbtn">Manage User Accounts</button></a>
            </div>
            <div class="staffManagement card">
                <h2>Manage All The Staff</h2>
                <p>You can add, view, update, and delete staff accounts using the staff management system.</p>
                <a href="./managestaff.php"><button class="mbtn">Manage Staff Accounts</button></a>
            </div>
        </div>
        <div class="section1b">
            <div class="dietPlanManagement card">
                <h2>Manage Diet Plans</h2>
                <p>You can add, view, update, and delete diet plans using the diet plan management system.</p>
                <a href="./dietplanmanagement.php"><button class="mbtn">Manage Diet Plans</button></a>
            </div>
            <div class="contactUsRequests card">
                <h2>Contact Us Requests</h2>
                <p>You can view all the "Contact Us" requests here.</p>
                <a href="./contactusrequests.php"><button class="mbtn">View Requests</button></a>
            </div>
        </div>
    </div>
</div>

</body>
</html>
