<?php
include 'config.php';
session_start();

if(!isset($_SESSION['user_ID']) || $_SESSION['user_role'] !=='doctor'){
    header("Location: home.php");
    exit();
}else{
$userID=$_SESSION['user_ID'];

$sqlappoint="SELECT * FROM appointments a , workingsessions w , patient p , doctor d
             WHERE w.session_ID = a.session_ID AND w.Doctor_ID = d.Doctor_ID AND p.user_ID =a.user_ID ";
$appointments=$con->query($sqlappoint);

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
        <li><a href="./doctordash.php" >Dashboard</a></li>
        <li><a href="./doctorprofile.php">Profile</a></li>
        <li><a href="./doctorapointments.php" class="active">Current Apointments</a></li>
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
        <h1>Current Appointments</h1>
    </div>
<div class="user-table">
    <table class="user-table-table">
        <thead>
            <tr>
                <th>Appointment ID</th>
                <th>Patient Name</th>
                <th>Patient Phone Number</th>
                <th>Date</th>
                <th>Start-Time</th>
                <th>End-Time</th>
                <th>Location</th>
            </tr>
        </thead>
        <tbody>
        <?php
            if ($appointments->num_rows > 0) {
                // Output data of each row
                while($row = $appointments->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row["session_ID"] . "</td>";
                    echo "<td>" . $row["firstName"] . "</td>";
                    echo "<td>" . $row["phone"] . "</td>";
                    echo "<td>" . $row["date"] . "</td>";
                    echo "<td>" . $row["startTime"] . "</td>";
                    echo "<td>" . $row["endTime"] . "</td>";
                    echo "<td>" . $row["location"] . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5'>No Appointments Available</td></tr>";
            }
        ?>
        </tbody>
    </table>
</div>
</div>

</body>
</html>
