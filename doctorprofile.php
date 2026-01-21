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

if ($_SERVER["REQUEST_METHOD"] == "POST") {

//fetchin information
$fname=$_POST['fname'];
$email=$_POST['email'];
$password=$_POST['pwd'];
$phone=$_POST['phone'];

if($password)
{
    $hashedpwd = password_hash($password, PASSWORD_BCRYPT);
    
    $sqluser = "UPDATE user
                SET email='$email',password = '$hashedpwd'
                Where user_ID = '$userID'";
}
else
{
    $sqluser = "UPDATE user
                SET email='$email'
                Where user_ID = '$userID'";
}

$sqldoctor = "UPDATE doctor
                SET Doctor_Name='$fname',Phone_No='$phone'
                Where user_ID = '$userID'";


if($con->query($sqluser)){
   
}else{
    echo "Error: " . $con->error;
}

if($con->query($sqldoctor)){
    echo "<script>
        alert('You have successfully updated your profile!');
        window.location.href = 'doctordash.php';
    </script>";
}else{
    echo "Error: " . $con->error;
}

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
        <li><a href="./doctordash.php">Dashboard</a></li>
        <li><a href="./doctorprofile.php" class="active">Profile</a></li>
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
    <h1>Profile Informations</h1>
    <form id="updateProfile" action="" method="post">
        <div class="input-group">
            <label for="Firstname">Full Name :</label>
            <input
              type="text" id="fname" name="fname" value="<?php echo $doctor['Doctor_Name']?>" />
        </div>
        <div class="input-group">
            <label for="email">Email Address :</label>
            <input
              type="email" id="email" name="email" value="<?php echo $doctor['email']?>" />
        </div>
        <div class="input-group">
            <label for="Firstname">Password :</label>
            <input
              type="password" id="pwd" name="pwd" placeholder="Type a password only if you want to update.">
        </div>
        <div class="input-group">
            <label for="Phone No">Phone Number :</label>
            <input
              type="#" id="phone" name="phone" value="<?php echo "0". $doctor['Phone_No']?>" />
        </div>
        <button type="submit">Update Profile</button>
    </form>
</div>

</body>
</html>
