<?php
include 'config.php';
session_start();

if (!isset($_SESSION['user_ID']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: home.php");
    exit();
}

$user_email = ''; // Variable to hold the user's email
$query = "SELECT * FROM user u, patient p WHERE u.user_ID = p.user_ID"; // Default query

// Check if the search form has been submitted
if (isset($_GET['useremail']) && !empty($_GET['useremail'])) {
    $user_email = $_GET['useremail'];

    // Modify the query to search for the specific email
    $query .= " AND u.email LIKE '%$user_email%'";
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management</title>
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
            <li><a href="./usermanagement.php" class="active">Patient</a></li>
            <li><a href="./managestaff.php">Staff</a></li>
            <li><a href="./dietplanmanagement.php">Diet Plan</a></li>
            <li><a href="./contactusrequests.php">Contact-us Requests</a></li>
        </ul>
        <div class="profile-section">
            <img class="profile-icon" src="./Photos/user-setting.png" width="40px" alt="admin icon">
            <form action="./logout.php" method="post"><button class="logout">Log Out</button></form>
        </div>
    </div>

    <div class="mainsection">
        <div class="section1">
            <h1>Patient Management</h1>
        </div>
        <div class="section2">
            <h2>Registered Patient Count: 
                <?php
                // Fetch and display the total patient count
                $count_result = $con->query("SELECT COUNT(*) AS total FROM patient");
                $count_row = $count_result->fetch_assoc();
                echo $count_row['total'];
                ?>
            </h2>
        </div>
        <div class="section3">
            <form action="" method="get">
                <input type="email" name="useremail" placeholder="Enter the patient's email" value="<?php echo $user_email; ?>"> 
                <button class="search" type="submit">Search</button>
            </form>
        </div>
        <div class="user-table">
            <table>
                <thead>
                    <tr>
                        <th>Patient ID</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Email</th>
                        <th>Contact Number</th>
                        <th>Age</th>
                        <th>Gender</th>
                        <th>Options</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Fetch users from the database based on the query
                    $result = $con->query($query);

                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $row['patient_ID'] . "</td>";
                        echo "<td>" . $row['firstName'] . "</td>";
                        echo "<td>" . $row['lastName'] . "</td>";
                        echo "<td>" . $row['email'] . "</td>";
                        echo "<td>" . $row['phone'] . "</td>";
                        echo "<td>" . $row['Age'] . "</td>";
                        echo "<td>" . $row['Gender'] . "</td>";
                        echo "<td><a href='deleteuser.php?patient_ID=" . $row['patient_ID'] . "'>Delete</a></td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>
<?php

$con->close();

?>