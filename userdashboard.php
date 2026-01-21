<?php
include 'config.php';
session_start();

if(!isset($_SESSION['user_ID']) || $_SESSION['user_role'] !=='user'){
    header("Location: home.php");
    exit();
}

$userid=$_SESSION['user_ID'];

$sqluser = "SELECT * FROM user u , patient p WHERE u.user_ID = '$userid' AND u.user_ID = p.user_ID";
$userresult=$con->query($sqluser);
$userdetails=$userresult->fetch_assoc();

$sqldp="SELECT * FROM dietplan_patient e, dietplan d WHERE d.planID=e.planID AND e.user_ID='$userid'";
$resultdp=$con->query($sqldp);
$sqlappoint="SELECT * FROM doctor d,workingsessions w, appointments a WHERE a.session_ID = w.session_ID AND w.Doctor_ID=d.Doctor_ID";
$result = $con->query($sqlappoint);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="./Photos/logo.png">
    <title>User Dashboard</title>
    <link rel="stylesheet" href="./Styles/userdash.css">
    <!--Fonts-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@300..700&display=swap" rel="stylesheet">

</head>
<body>
    <!--Header-->
    <div class="headercontainer">
        <header class="">
          <div class="">
            <a href="#" class="">
              <img src="./Photos/logo.png" width="75px">
            </a>
          </div>
    
          <ul class="navbar" id="menu">
            <li><a href="./home.php" >Home</a></li>
            <li><a href="./Services.php" class="">Services</a></li>
            <li><a href="./jobs.php" class="">Careers</a></li>
            <li><a href="./about-us.php" class="">About Us</a></li>
            <li><a href="./Contact Us.php" class="">Contact Us</a></li>
            <li><a href="./userdashboard.php" class="active">Dashboard</a> </li>
          </ul>
    
          <div class="profile headbtn">
            <a href="./userdashboard.php"><img class="profileicon" src="./Photos/usericon.png" width="40px" alt="admin icon"></a>
            <p><?php echo $userdetails['firstName'] ?></p>
          </div>
          <img src="./align-justify-svgrepo-com.svg" height="35px" class="headerdropdown" id="dropdown">
        </header>
    </div>
  <!--Header END-->

  <!--goal section -->
  <div class="main-content">
    <div class="section1">
      <h1 id="section1h1">Welcome Back <?php echo $userdetails['firstName'] ?>!</h1>
      <div class="section1a">
        <a href='./userprofile.php'><button class="btn primary-btn sec1">Profile</button></a>
        <a href='./bmical.php'><button class="btn primary-btn sec1">BMI Calculator</button></a>
        <a href='./logout.php'><button class="btn secondary-btn sec1">Log Out</button></a>
      </div>
    </div>
    <div class='section2'>
    <h1 class="goal-heading">My Goal</h1>
    <div class="section-container">
        <div class="weight-progress card">
            <h1 class="heading">Weight Progress</h1>
            <canvas id="weightChart"></canvas>
        </div>

        <div class="weight-management card">
            <h1 class="heading">Manage Your Weight Goal</h1>

            <form id="weightGoalForm" method="POST" action="process.php">
                <div class="form-group">
                    <label for="goal" class="label">Set New Weight Goal</label>
                    <input class="input-field" type="number" id="goal" name="goal" placeholder="Enter goal weight">
                    <input type="hidden" name="user_id" value="1">
                    <div class="btn-group">
                        <button type="submit" class="btn primary-btn" name="setgoal">Set Goal</button>
                        <button class="btn primary-btn" name="updategoal" type="submit">Update Goal</button>
                    </div>
                </div>

                <div class="form-group">
                    <label for="weight" class="label">Update Weight Weekly</label>
                    <input class="input-field" type="number" id="weight" name="weight" placeholder="Enter current weight">
                </div>

                <div class="btn-group">
                    <button type="submit" class="btn primary-btn" name="updateWeight">Update Weight</button>
                    <button id="removeGoalBtn" class="btn secondary-btn" type="button" onclick="removeGoal()">Remove Current Goal</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!--goal section end-->

    <div class="section3">
      <h2>Your Appointments</h2>
      <button id="openModalBtn" class="btn primary-btn" name="newappointment">New Appointment</button>
      <div id="myModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <iframe id="popupIframe" src="" style="width:100%; height:80%; border:none;"></iframe>
        </div>
      </div>
      <div class="user-table">
        <table>
            <thead>
                <tr>
                    <th>Doctor Name</th>
                    <th>Specialization</th>
                    <th>Date</th>
                    <th>Start Time</th>
                    <th>End Time</th>
                    <th>Location</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php
                if ($result->num_rows > 0) {
                    // Output data of each row
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $row["Doctor_Name"] . "</td>";
                        echo "<td>" . $row["Specialization"] . "</td>";
                        echo "<td>" . $row["date"] . "</td>";
                        echo "<td>" . $row["startTime"] . "</td>";
                        echo "<td>" . $row["endTime"] . "</td>";
                        echo "<td>" . $row["location"] . "</td>";
                        echo "<td><a href='appointmentedit.php?appoint_ID=" . $row['appoint_ID'] ."&action=edit' class='btn primary-btn'>Edit</a>
                                <a href='apointmentcreate.php?appoint_ID=" . $row['appoint_ID'] ."&action=delete&session_ID=".$row['session_ID']."' class='btn secondary-btn'>Delete</a></td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='7'>No appointments available</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
    </div>
    <div class="section3" style="margin-top:20px; margin-bottom:20px;">
      <h2>Selected Diet Plans</h2>
      <button id="opendietplan" class="btn primary-btn" name="newappointment">Select Diet Plans</button>
      <div id="myModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <iframe id="popupIframe" src="" style="width:100%; height:80%; border:none;"></iframe>
        </div>
      </div>
      <div class="user-table">
        <table>
            <thead>
                <tr>
                    <th>Plan Name </th>
                    <th>Calorie Count</th>
                    <th>Micro Nutrients</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php
                if ($resultdp->num_rows > 0) {
                    // Output data of each row
                    while($dp = $resultdp->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $dp["planName"] . "</td>";
                        echo "<td>" . $dp["calorieCount"] . "</td>";
                        echo "<td>" . $dp["micronutrient"] . "</td>";
                        echo "<td>
                                <button id'viewdietplan' class='btn primary-btn view-plan' data-plan-id='" . $dp['planID'] . "'>View Plan</button>
                                <button class='btn secondary-btn delete-plan' data-plan-id='" . $dp['planID'] . "'>Delete</button></td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='7'>No Diet Plans available</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
    </div>
  </div>

  <!--Footer-->

  <div class="footercontainer">
        <footer>
          <img src="./Photos/logo.png" width="120px" class="footerlogo">
            <div class="footermenu-div">
              <ul class="footermenu">
                <p class="ulmenu">Menu</p>
                <li class=""><a href="./home.php" class="">Home</a></li>
                <li class=""><a href="./Services.php" class="">Services</a></li>
                <li class=""><a href="./jobs.php" class="">Careers</a></li>
                <li class=""><a href="./about-us.php" class="">About Us</a></li>
                <li class=""><a href="./Contact Us.php" class="">Contact Us</a></li>
              </ul>
            </div>
        </footer>
        <hr class="footerline">
        <div class="footerend">
          <p class="allrights">© 2024 MED CORE. All rights reserved.</p>
          <div class="footericons">
            <a href="#" class="footericon">Privacy Policy</a>
            <a href="./terms.html" class="footericon">Terms & Conditions</a>
          </div>
        </div>
      </div>

    <!--Footer End-->

  <script src='./Js/userdash.js'></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="./Js/chart.js"></script>
  <script src=./Js/headerjs.js></script>
</body>
</html>