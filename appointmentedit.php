<?php
    require 'config.php';

    session_start();

    if(!isset($_SESSION['user_ID']) || $_SESSION['user_role'] !=='user'){
        header("Location: home.php");
        exit();
    }
    
    $sqlsessions = "SELECT * FROM workingsessions w, doctor d WHERE d.Doctor_ID = w.Doctor_ID AND w.status = 'open'";
    
    // Check if the form is submitted and if the spec field is not empty
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['searchspec']) && !empty($_POST['spec'])) {
            $spec = $_POST['spec'];
        
            // Modify the query to search for the specialization
            $sqlsessions .= " AND d.Specialization LIKE '%$spec%'";
        }
    }

    $sqlresult = $con->query($sqlsessions);

    $apointID = $_GET['appoint_ID'];
    $sqlappoint="SELECT * FROM doctor d,workingsessions w, appointments a WHERE a.session_ID = w.session_ID AND w.Doctor_ID=d.Doctor_ID AND a.appoint_ID = '$apointID'";
    $result = $con->query($sqlappoint);

    $con->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modal Form Example</title>
    <link rel="stylesheet" href="./Styles/userdash.css">
    <style>
        .section3{
            margin-top:130px;
            width:90%;
        }
        .nomargin{
            margin-top:15px;
        }
        /* Style for the search section */
.section3 form {
    display: flex;
    align-items: center; /* Center aligns items vertically */
    margin: 20px 0; /* Add margin to the top and bottom */
    background-color: #fff; /* Background color for the form */
    padding: 15px; /* Padding for the form */
    border-radius: 5px; /* Rounded corners */
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1); /* Shadow effect */
}

/* Style for the label */
.section3 form label {
    font-size: 16px; /* Font size for the label */
    margin-right: 10px; /* Space between the label and input */
    color: #333; /* Label text color */
}

/* Style for the input field */
.section3 form input[type="text"] {
    flex: 1; /* Allow the input to take available space */
    padding: 10px; /* Padding inside the input */
    border: 1px solid #ddd; /* Light gray border */
    border-radius: 4px; /* Rounded corners */
    font-size: 16px; /* Font size */
    transition: border-color 0.3s; /* Smooth transition for border color */
}

/* Focus state for the input field */
.section3 form input[type="text"]:focus {
    border-color: #00aaff; /* Change border color on focus */
    outline: none; /* Remove default outline */
}

/* Style for the button */
.section3 form button {
    background-color: #00aaff;
    color: white;
    padding: 10px 15px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 16px;
    transition: background-color 0.3s;
    margin-top:15px;
    margin-left:10px;
}

/* Hover effect for the button */
.section3 form button:hover {
    background-color: #0088cc; /* Darker blue on hover */
}
    </style>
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
            <li><a href="./userdashboard.php">Dashboard</a> </li>
          </ul>
    
          <div class="profile headbtn">
            <a href=""><img class="profileicon" src="./Photos/usericon.png" width="40px" alt="user icon"></a>
            <p></p>
          </div>
          <img src="./align-justify-svgrepo-com.svg" height="35px" class="headerdropdown" id="dropdown">
        </header>
    </div>
    <div class="section3">
        <h2>Available Doctor Sessions</h2>
            <form id="goalForm" method="post">
                <label for="goal">Specialization:</label>
                <input name="spec" type="text" placeholder="Enter specialization">
                <button type="submit" name="searchspec">Search</button>
            </form>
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
                        if ($sqlresult->num_rows > 0) {
                            // Output data of each session
                            while ($session = $sqlresult->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td>" . $session["Doctor_Name"] . "</td>";
                                echo "<td>" . $session["Specialization"] . "</td>";
                                echo "<td>" . $session["date"] . "</td>";
                                echo "<td>" . $session["startTime"] . "</td>";
                                echo "<td>" . $session["endTime"] . "</td>";
                                echo "<td>" . $session["location"] . "</td>";
                                echo "<td><a href='apointmentcreate.php?session_ID=" . $session['session_ID'] . "&action=edit&appoint_ID=".$apointID."' class='btn primary-btn'>Book</a></td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='7'>Nothing available</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
    </div>
    <div class="section3 nomargin">
      <h2>The Appointment You selected to edit :</h2>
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
                    }
                } else {
                    echo "<tr><td colspan='5'>Nothing available</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
    <a href='./userdashboard.php'><button class='btn primary-btn' style="margin-top:10px;">Back</button></a>
    </div>
</body>
</html>