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
$doctorID = $doctor['Doctor_ID'];
}

if (isset($_GET['sessionID']))
{
    $sessionID = $_GET['sessionID'];

    $sqlse="SELECT * FROM workingsessions WHERE session_ID = '$sessionID'";
    $resultse=$con->query($sqlse);
    $sessionedit=$resultse->fetch_assoc();
}

if ($_SERVER["REQUEST_METHOD"] == "POST"){
    //fetchin info

    $date=$_POST['work-date'];
    $startTime=$_POST['start-time'];
    $endTime=$_POST['end-time'];
    $location=$_POST['location'];

    $sqlcs="UPDATE workingsessions SET
            date='$date', startTime='$startTime',endTime='$endTime',location='$location' WHERE session_ID ='$sessionID'";
    if($con->query($sqlcs)){
        echo "<script>
        alert('You have successfully Updated the working session!');
        window.location.href = 'doctorworkiNgtime.php';
    </script>";
    } else {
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
    <title>Working Hours</title>
    <link rel="icon" type="image/png" href="./Photos/logo.png">
    <link rel="stylesheet" href="./Styles/doctordash.css">
    <!--Fonts-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@300..700&display=swap" rel="stylesheet">
    <style>
.container-workinghours{
    background-color: #fff;
    padding: 20px;
    border-radius: 10px;
    max-width: 400px;
    width: 100%;
}

h2 {
    text-align: center;
    color: #333;
    margin-bottom: 20px;
}

form {
    display: flex;
    flex-direction: column;
}

label {
    font-size: 16px;
    margin-bottom: 5px;
}

input {
    padding: 10px;
    margin-bottom: 15px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 16px;
}

input:focus {
    border-color: #007bff;
    outline: none;
}

button {
    padding: 10px;
    background-color: #007bff;
    color: white;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

button:hover {
    background-color: #0056b3;
}
    </style>
</head>
<body>

<!--Sidebar -->
<div class="sidebar" id="sidebar">
    <div class="logo-container">
        <a href="#"><img src="./Photos/logo.png" width="100px"></a>
    </div>
    <h2 style="color:white; text-align:center;font-family: 'Fredoka', sans-serif; font-weight: 400;">DOCTOR</h2>
    <ul class="sidebar-menu">
        <li><a href="./doctordash.php">Dashboard</a></li>
        <li><a href="./doctorprofile.php">Profile</a></li>
        <li><a href="./doctorapointments.php">Current Apointments</a></li>
        <li><a href="./doctorworkingtime.php"  class="active">Working Hours</a></li>
    </ul>
    <div class="profile-section">
        <img class="profile-icon" src="./Photos/user-setting.png" width="40px" alt="admin icon">
        <form action="./logout.php" method="post"><button class="logout">Log Out</button></form>
    </div>
</div>  

<!-- Main Content -->
<div class="main-content" id="main-content">
    <div class="container-workinghours">
        <h2>Submit Your Working Hours</h2>
        <form action="" method="post">
    <label for="work-date">Date:</label>
    <input type="date" name="work-date" value="<?php echo $sessionedit['date']; ?>" required>

    <label for="start-time">Start Time:</label>
    <input type="time" id="start-time" name="start-time" value="<?php echo $sessionedit['startTime']; ?>" required>

    <label for="end-time">End Time:</label>
    <input type="time" id="end-time" name="end-time" value="<?php echo $sessionedit['endTime']; ?>" required>

    <label for="location">Location:</label>
    <input type="text" name="location" placeholder="Enter location" value="<?php echo $sessionedit['location']; ?>" required>

    <button type="submit">Update</button>
</form>
        <a href="./doctorworkingtime.php"><button style="margin-top:10px; width:100%;">Back</button></a>
    </div>
    
</div>

</body>
</html>
