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
$doctorID=$doctor['Doctor_ID'];

$sqlws = "SELECT * FROM workingsessions WHERE Doctor_ID='$doctorID' ORDER BY date ASC";

$resultws=$con->query($sqlws);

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
    <div class="section1">
        <h1>Manage Working Hours</h1>
    </div>
    <div class="section3">
        <a href="./createworkingsession.php">
        <button class="mbtn" style="margin: 15px;">Create a New Session</button></a>
    </div>
    <div class="user-table">
    <table class="user-table-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Date</th>
                <th>Start-Time</th>
                <th>End-Time</th>
                <th>Location</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php
            if ($resultws->num_rows > 0) {
                // Output data of each row
                while($row = $resultws->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row["session_ID"] . "</td>";
                    echo "<td>" . $row["date"] . "</td>";
                    echo "<td>" . $row["startTime"] . "</td>";
                    echo "<td>" . $row["endTime"] . "</td>";
                    echo "<td>" . $row["location"] . "</td>";
                    echo "<td>" . $row["status"] . "</td>";

                    if ($row["status"] == 'booked') {
                        echo '<td><a href="#" class="disabled-link">Booked</a></td>';
                    } else {
                        echo "<td><a id='ebtn' href='editworkingsession.php?sessionID=" . $row['session_ID'] . "' class='edit-button'>Edit</a><a id='dbtn' href='deleteworkingsession.php?session_ID=" . $row['session_ID'] . "'>Delete</a></td>";
                    }
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='7'>No Sessions Available</td></tr>";
            }
        ?>
        </tbody>
    </table>
</div>
</div>

</body>
</html>
