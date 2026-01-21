<?php
include 'config.php';
session_start();

if(!isset($_SESSION['user_ID']) || $_SESSION['user_role'] !=='dietician'){
    header("Location: home.php");
    exit();
}else{
$userID=$_SESSION['user_ID'];
$sql = "SELECT * 
        FROM dietitians d, user u
        WHERE u.user_ID = d.user_ID && u.user_ID = '$userID'";
$result=$con->query($sql);
$dietician=$result->fetch_assoc();
}
$con->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dietician Dashboard</title>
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
    <h2 style="color:white; text-align:center;font-family: 'Fredoka', sans-serif; font-weight: 400;">DIETICIAN</h2>
    <ul class="sidebar-menu">
        <li><a href="./Dieticiandash.php" class="active">Dashboard</a></li>
        <li><a href="./Dieticianprofile.php">Profile</a></li>
        <li><a href="./Dieticiandietplans.php">Diet Plans</a></li>
    </ul>
    <div class="profile-section">
        <img class="profile-icon" src="./Photos/user-setting.png" width="40px" alt="admin icon">
        <form action="./logout.php" method="post"><button class="logout">Log Out</button></form>
    </div>
</div>

<!-- Main Content -->
<div class="main-content" id="main-content">
    <div class="section1">
        <h1>Welcome Back <?php echo $dietician['Dietitian_Name']?> !</h1>
        <div class="section1a">
            <div class="card">
                <h2>Diet Plans</h2>
                <p>You can view Udatde and delete the diet plans that you created.</p>
                <a href="./Dieticiandietplans.php"><button class="mbtn">Manage Diet Plans</button></a>
            </div>
            <div class="card">
                <h2>Profile Information</h2>
                <p>You can Edit your profile information through here.</p>
                <a href="./Dieticianprofile.php"><button class="mbtn">Manage your Profile</button></a>
            </div>
        </div>
    </div>
</div>

</body>
</html>
