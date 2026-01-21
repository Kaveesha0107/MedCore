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
    <title>My Profile</title>
    <link rel="icon" type="image/png" href="./Photos/logo.png">
    <link rel="stylesheet" href="./Styles/adminprofile.css">
    <!--Fonts-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@300..700&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Sidebar -->
<div class="sidebar">
    <div class="logo-container">
        <a href="#"><img src="./Photos/logo.png" width="100px"></a>
    </div>
    <h2 style="color:white; text-align:center;font-family: 'Fredoka', sans-serif; font-weight: 400;">ADMIN</h2>
    <ul class="sidebar-menu">
        <li><a href="./admindashboard.php">Dashboard</a></li>
        <li><a href="./Admin profile.php" class="active">Profile</a></li>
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

  <!--Section 1-->
  <div class="main-content">
    <h1>Profile Informations</h1>
    <form id="updateProfile" action="adminprofileupdate.php" method="post">
        <div class="input-group">
            <label for="Firstname">First Name :</label>
            <input
              type="text" id="fname" name="fname" value="<?php echo $admin['fname']?>" />
        </div>
        <div class="input-group">
            <label for="LastName">Last Name :</label>
            <input
              type="text" id="lname" name="lname" value="<?php echo $admin['lastname']?>" />
        </div>
        <div class="input-group">
            <label for="email">Email Address :</label>
            <input
              type="email" id="email" name="email" value="<?php echo $admin['email']?>" />
        </div>
        <div class="input-group">
            <label for="Firstname">Password :</label>
            <input
              type="password" id="pwd" name="pwd"/>
        </div>
        <div class="input-group">
            <label for="Phone No">Phone Number :</label>
            <input
              type="#" id="phone" name="phone" value="<?php echo "0". $admin['phone']?>" />
        </div>
        <button type="submit">Update Profile</button>
    </form>
  </div>
  <!--Section 1 End-->

</body>
</html>