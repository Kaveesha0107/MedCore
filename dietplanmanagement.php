<?php
include 'config.php';
session_start();

if (!isset($_SESSION['user_ID']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: home.php");
    exit();
}

if (($_SERVER["REQUEST_METHOD"] == "POST") && (isset($_POST['adddietplan']))) {
    // Capturing data
    $dpname = $_POST['diet_plan_name'];
    $dpcalorie = $_POST['calories'];
    $dpmnutrients = $_POST['micro_nutrients'];

    // Insert diet plan
    $sqldp = "INSERT INTO dietplan (planName, calorieCount, micronutrient) VALUES ('$dpname', '$dpcalorie', '$dpmnutrients')";
    
    if ($con->query($sqldp)) {
        $dietID = $con->insert_id; // Get the last inserted diet plan ID
        
        // Days of the week
        $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
        
        // Loop through each day and insert meals
        foreach ($days as $day) {
            for ($i = 1; $i <= 4; $i++) {
                $type = $_POST["{$day}_type{$i}"];
                $ingredients = $_POST["{$day}_ingredients{$i}"];
                
                $sqlMeal = "INSERT INTO meal (planID, day, type, ingredients) VALUES ('$dietID', '$day', '$type', '$ingredients')";
                $con->query($sqlMeal); // Execute meal insert
            }
        }

        echo "<script>alert('Diet plan added successfully!');</script>";
        header("Location: dietplanmanagement.php");
        exit();
    } else {
        echo "Error: " . $con->error;
    }

}

if (isset($_POST['deletedietplan'])) {
    $diet_plan_id = $_POST['planID'];
    $sqldelete = "DELETE FROM dietplan WHERE planID= '$diet_plan_id'";

    if($con->query($sqldelete))
    {
        echo "<script>alert('Diet plan is Deleted!')</script>";
    }
}


$sql = "SELECT planID, planName, calorieCount, micronutrient FROM dietplan";
$resultdp = $con->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diet Plan</title>
    <link rel="icon" type="image/png" href="./Photos/logo.png">
    <link rel="stylesheet" href="./Styles/dietplanstyle.css">
    <!--Fonts-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@300..700&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="logo-container">
            <a href=""><img src="./Photos/logo.png" width="100px"></a>
        </div>
        <h2 style="color:white; text-align:center;font-family: 'Fredoka', sans-serif; font-weight: 400;">ADMIN</h2>
        <ul class="sidebar-menu">
            <li><a href="./admindashboard.php">Dashboard</a></li>
            <li><a href="./Admin profile.php">Profile</a></li>
            <li><a href="./usermanagement.php">Patient</a></li>
            <li><a href="./managestaff.php">Staff</a></li>
            <li><a href="./dietplanmanagement.php" class="active">Diet Plan</a></li>
            <li><a href="./contactusrequests.php">Contact-us Requests</a></li>
        </ul>
        <div class="profile-section">
            <img class="profile-icon" src="./Photos/user-setting.png" width="40px" alt="admin icon">
            <form action="./logout.php" method="post"><button class="logout">Log Out</button></form>
        </div>
    </div>

    <!-- Main Section -->
    <div class="mainsection">
        <div class="section1">
            <h1>Diet Plan Management</h1>
        </div>
        <div class="section2">
            <h2>Number of available diet plans :
            <?php
                // Fetch and display the total patient count
                $count_result = $con->query("SELECT COUNT(*) AS total FROM dietplan");
                $count_row = $count_result->fetch_assoc();
                echo $count_row['total'];

                $con->close();
                ?>
            </h2>
        </div>
        <div class="section3">
            <button class="search" id="addDietPlanButton" type="button" onclick="showAddDietPlanForm()">Add a new diet Plan</button>
        </div>
        <div class="user-table">
            <table>
                <thead>
                    <tr>
                        <th>Diet Plan ID</th>
                        <th>Diet Plan Name</th>
                        <th>Calorie Count</th>
                        <th>Micro Nutrients</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                    if ($resultdp->num_rows > 0) {
                        // Output data of each row
                        while($row = $resultdp->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . $row["planID"] . "</td>";
                            echo "<td>" . $row["planName"] . "</td>";
                            echo "<td>" . $row["calorieCount"] . "</td>";
                            echo "<td>" . $row["micronutrient"] . "</td>";
                            echo "<td><a id='ebtn' href='editdietplan.php?planID=" . $row['planID'] . "' class='edit-button'>Edit</a>
                                    <form method='post' style='display:inline;'>
                                        <input type='hidden' name='planID' value='" . $row['planID'] . "'>
                                        <button id='dbtn' name='deletedietplan'>Delete</button>
                                    </form></td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5'>No diet plans available</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

<div class="addingdietplans hidden" id="add-diet-plan-form">
    <div class="container">
        <h1>Create Diet Plan</h1>
            <form action="" method="POST">
                <label for="diet-plan-name">Diet Plan Name:</label>
                <input type="text" id="diet-plan-name" name="diet_plan_name" required>
        
                <label for="calories">Diet Number of Calories:</label>
                <input type="number" id="calories" name="calories" required>
    
                <label for="micro-nutrients">Micro Nutrients:</label>
                <input type="text" id="micro-nutrients" name="micro_nutrients" required>
        
                    <!-- Days -->
                <div class="days-container">
                    <label>Days:</label>
                    <div class="days">
                        <button type="button" class="day-button active" onclick="showDayDetails('monday', this)">Monday</button>
                        <button type="button" class="day-button" onclick="showDayDetails('tuesday', this)">Tuesday</button>
                        <button type="button" class="day-button" onclick="showDayDetails('wednesday', this)">Wednesday</button>
                        <button type="button" class="day-button" onclick="showDayDetails('thursday', this)">Thursday</button>
                        <button type="button" class="day-button" onclick="showDayDetails('friday', this)">Friday</button>
                        <button type="button" class="day-button" onclick="showDayDetails('saturday', this)">Saturday</button>
                        <button type="button" class="day-button" onclick="showDayDetails('sunday', this)">Sunday</button>
                    </div>
                </div>
        
                <!-- Monday details (default visible) -->
                <div id="monday-details" class="meal-details">
                    <h2>Monday</h2>
                    <label for="monday-type">Type 1:</label>
                    <input type="text" id="monday-type" name="monday_type1" placeholder="Type of meal" required>
                    <label for="monday-ingredients">Ingredients:</label>
                    <textarea id="monday-ingredients" name="monday_ingredients1" rows="5" placeholder="Enter ingredients for Monday" required></textarea>
                    <label for="monday-type">Type 2:</label>
                    <input type="text" id="monday-type" name="monday_type2" placeholder="Type of meal" required>
                    <label for="monday-ingredients">Ingredients:</label>
                    <textarea id="monday-ingredients" name="monday_ingredients2" rows="5" placeholder="Enter ingredients for Monday" required></textarea>
                    <label for="monday-type">Type 3:</label>
                    <input type="text" id="monday-type" name="monday_type3" placeholder="Type of meal" required>
                    <label for="monday-ingredients">Ingredients:</label>
                    <textarea id="monday-ingredients" name="monday_ingredients3" rows="5" placeholder="Enter ingredients for Monday" required></textarea>
                    <label for="monday-type">Type 4:</label>
                    <input type="text" id="monday-type" name="monday_type4" placeholder="Type of meal" required>
                    <label for="monday-ingredients">Ingredients:</label>
                    <textarea id="monday-ingredients" name="monday_ingredients4" rows="5" placeholder="Enter ingredients for Monday" required></textarea>
                </div>
                <!-- Repeat for other days (hidden initially) -->
                 <!-- Tuesday -->
                <div id="tuesday-details" class="meal-details">
                    <h2>Tuesday</h2>
                    <label for="tuesday-type">Type 1:</label>
                    <input type="text" id="tuesday-type" name="tuesday_type1" placeholder="Type of meal " required>
                    <label for="tuesday-ingredients">Ingredients:</label>
                    <textarea id="tuesday-ingredients" name="tuesday_ingredients1" rows="5" placeholder="Enter ingredients for Tuesday" required></textarea>
                    <label for="tuesday-type">Type 2:</label>
                    <input type="text" id="tuesday-type" name="tuesday_type2" placeholder="Type of meal" required>
                    <label for="tuesday-ingredients">Ingredients:</label>
                    <textarea id="tuesday-ingredients" name="tuesday_ingredients2" rows="5" placeholder="Enter ingredients for Tuesday" required></textarea>
                    <label for="tuesday-type">Type 3:</label>
                    <input type="text" id="tuesday-type" name="tuesday_type3" placeholder="Type of meal" required>
                    <label for="tuesday-ingredients">Ingredients:</label>
                    <textarea id="tuesday-ingredients" name="tuesday_ingredients3" rows="5" placeholder="Enter ingredients for Tuesday" required></textarea>
                    <label for="tuesday-type">Type 4:</label>
                    <input type="text" id="tuesday-type" name="tuesday_type4" placeholder="Type of meal" required>
                    <label for="tuesday-ingredients">Ingredients:</label>
                    <textarea id="tuesday-ingredients" name="tuesday_ingredients4" rows="5" placeholder="Enter ingredients for Tuesday" required></textarea>
                </div>
        
                    <!-- Wednesday -->
                <div id="wednesday-details" class="meal-details">
                    <h2>Wednesday</h2>
                    <label for="wednesday-type">Type 1:</label>
                    <input type="text" id="wednesday-type" name="wednesday_type1" placeholder="Type of meal" required>
                    <label for="wednesday-ingredients">Ingredients:</label>
                    <textarea id="wednesday-ingredients" name="wednesday_ingredients1" rows="5" placeholder="Enter ingredients for Wednesday" required></textarea>
                    <label for="wednesday-type">Type 2:</label>
                    <input type="text" id="wednesday-type" name="wednesday_type2" placeholder="Type of meal" required>
                    <label for="wednesday-ingredients">Ingredients:</label>
                    <textarea id="wednesday-ingredients" name="wednesday_ingredients2" rows="5" placeholder="Enter ingredients for Wednesday" required></textarea>
                    <label for="wednesday-type">Type 3:</label>
                    <input type="text" id="wednesday-type" name="wednesday_type3" placeholder="Type of meal" required>
                    <label for="wednesday-ingredients">Ingredients:</label>
                    <textarea id="wednesday-ingredients" name="wednesday_ingredients3" rows="5" placeholder="Enter ingredients for Wednesday" required></textarea>
                    <label for="wednesday-type">Type 4:</label>
                    <input type="text" id="wednesday-type" name="wednesday_type4" placeholder="Type of meal" required>
                    <label for="wednesday-ingredients">Ingredients:</label>
                    <textarea id="wednesday-ingredients" name="wednesday_ingredients4" rows="5" placeholder="Enter ingredients for Wednesday" required></textarea>
                </div>
        
                    <!-- Thursday -->
                <div id="thursday-details" class="meal-details">
                    <h2>Thursday</h2>
                    <label for="thursday-type">Type 1:</label>
                    <input type="text" id="thursday-type" name="thursday_type1" placeholder="Type of meal">
                    <label for="thursday-ingredients">Ingredients:</label>
                    <textarea id="thursday-ingredients" name="thursday_ingredients1" rows="5" placeholder="Enter ingredients for Thursday"></textarea>
                    <label for="thursday-type">Type 2:</label>
                    <input type="text" id="thursday-type" name="thursday_type2" placeholder="Type of meal">
                    <label for="thursday-ingredients">Ingredients:</label>
                    <textarea id="thursday-ingredients" name="thursday_ingredients2" rows="5" placeholder="Enter ingredients for Thursday"></textarea>
                    <label for="thursday-type">Type 3:</label>
                    <input type="text" id="thursday-type" name="thursday_type3" placeholder="Type of meal">
                    <label for="thursday-ingredients">Ingredients:</label>
                    <textarea id="thursday-ingredients" name="thursday_ingredients3" rows="5" placeholder="Enter ingredients for Thursday"></textarea>
                    <label for="thursday-type">Type 4:</label>
                    <input type="text" id="thursday-type" name="thursday_type4" placeholder="Type of meal">
                    <label for="thursday-ingredients">Ingredients:</label>
                    <textarea id="thursday-ingredients" name="thursday_ingredients4" rows="5" placeholder="Enter ingredients for Thursday"></textarea>
                </div>
        
                    <!-- Friday -->
                <div id="friday-details" class="meal-details">
                    <h2>Friday</h2>
                    <label for="friday-type">Type 1:</label>
                    <input type="text" id="friday-type" name="friday_type1" placeholder="Type of meal">
                    <label for="friday-ingredients">Ingredients:</label>
                    <textarea id="friday-ingredients" name="friday_ingredients1" rows="5" placeholder="Enter ingredients for Friday"></textarea>
                    <label for="friday-type">Type 2:</label>
                    <input type="text" id="friday-type" name="friday_type2" placeholder="Type of meal">
                    <label for="friday-ingredients">Ingredients:</label>
                    <textarea id="friday-ingredients" name="friday_ingredients2" rows="5" placeholder="Enter ingredients for Friday"></textarea>
                    <label for="friday-type">Type 3:</label>
                    <input type="text" id="friday-type" name="friday_type3" placeholder="Type of meal">
                    <label for="friday-ingredients">Ingredients:</label>
                    <textarea id="friday-ingredients" name="friday_ingredients3" rows="5" placeholder="Enter ingredients for Friday"></textarea>
                    <label for="friday-type">Type 4:</label>
                    <input type="text" id="friday-type" name="friday_type4" placeholder="Type of meal">
                    <label for="friday-ingredients">Ingredients:</label>
                    <textarea id="friday-ingredients" name="friday_ingredients4" rows="5" placeholder="Enter ingredients for Friday"></textarea>
                </div>
        
                    <!-- Saturday -->
                <div id="saturday-details" class="meal-details">
                    <h2>Saturday</h2>
                    <label for="saturday-type">Type 1:</label>
                    <input type="text" id="saturday-type" name="saturday_type1" placeholder="Type of meal">
                    <label for="saturday-ingredients">Ingredients:</label>
                    <textarea id="saturday-ingredients" name="saturday_ingredients1" rows="5" placeholder="Enter ingredients for Saturday"></textarea>
                    <label for="saturday-type">Type 2:</label>
                    <input type="text" id="saturday-type" name="saturday_type2" placeholder="Type of meal">
                    <label for="saturday-ingredients">Ingredients:</label>
                    <textarea id="saturday-ingredients" name="saturday_ingredients2" rows="5" placeholder="Enter ingredients for Saturday"></textarea>
                    <label for="saturday-type">Type 3:</label>
                    <input type="text" id="saturday-type" name="saturday_type3" placeholder="Type of meal">
                    <label for="saturday-ingredients">Ingredients:</label>
                    <textarea id="saturday-ingredients" name="saturday_ingredients3" rows="5" placeholder="Enter ingredients for Saturday"></textarea>
                    <label for="saturday-type">Type 4:</label>
                    <input type="text" id="saturday-type" name="saturday_type4" placeholder="Type of meal">
                    <label for="saturday-ingredients">Ingredients:</label>
                    <textarea id="saturday-ingredients" name="saturday_ingredients4" rows="5" placeholder="Enter ingredients for Saturday"></textarea>
                </div>
        
                    <!-- Sunday -->
                <div id="sunday-details" class="meal-details">
                    <h2>Sunday</h2>
                    <label for="sunday-type">Type 1:</label>
                    <input type="text" id="sunday-type" name="sunday_type1" placeholder="Type of meal">
                    <label for="sunday-ingredients">Ingredients:</label>
                    <textarea id="sunday-ingredients" name="sunday_ingredients1" rows="5" placeholder="Enter ingredients for Sunday"></textarea>
                    <label for="sunday-type">Type 2:</label>
                    <input type="text" id="sunday-type" name="sunday_type2" placeholder="Type of meal">
                    <label for="sunday-ingredients">Ingredients:</label>
                    <textarea id="sunday-ingredients" name="sunday_ingredients2" rows="5" placeholder="Enter ingredients for Sunday"></textarea>
                    <label for="sunday-type">Type 3:</label>
                    <input type="text" id="sunday-type" name="sunday_type3" placeholder="Type of meal">
                    <label for="sunday-ingredients">Ingredients:</label>
                    <textarea id="sunday-ingredients" name="sunday_ingredients3" rows="5" placeholder="Enter ingredients for Sunday"></textarea>
                    <label for="sunday-type">Type 4:</label>
                    <input type="text" id="sunday-type" name="sunday_type4" placeholder="Type of meal">
                    <label for="sunday-ingredients">Ingredients:</label>
                    <textarea id="sunday-ingredients" name="sunday_ingredients4" rows="5" placeholder="Enter ingredients for Sunday"></textarea>
                </div>
                <button id="back-button" class="submitbtn">Back</button>
                <button id="formsubmit" type="submit" name='adddietplan' class="submitbtn">Add Diet Plan</button>
            </form>
        </div>
    </div>
</div>

<script src="./Js/dietplan.js"></script>
</body>
</html>
