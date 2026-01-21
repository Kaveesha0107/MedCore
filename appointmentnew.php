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

    $con->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Appointment</title>
    <link rel="stylesheet" href="./Styles/userdash.css">
    <style>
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
    <div class="section3">
        <h2>Available Doctor Sessions</h2>
            <form id="goalForm" method="post">
                <label for="goal">Specialization:</label>
                <input name="spec" type="text" placeholder="Enter specialization">
                <button type="submit" name="searchspec" class="primary-btn btn">Search</button>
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
                                echo "<td><a href='apointmentcreate.php?session_ID=" . $session['session_ID'] . "&action=create' onclick='closeframe()' class='btn primary-btn'>Book</a></td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='5'>No Sessions available</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
    </div>
    <script>
        function closeframe(){
            if (confirm('Are you sure you want to book this appointment?')) {
                parent.closeIframe();  // Close the iframe
            }
        }
    </script>
</body>
</html>