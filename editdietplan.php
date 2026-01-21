<?php
include 'config.php';
session_start();

if (!isset($_SESSION['user_ID']) || ($_SESSION['user_role'] !== 'admin' && $_SESSION['user_role'] !=='dietician')) {
    header("Location: home.php");
    exit();
}

if (isset($_GET['planID'])) {
    $diet_plan_id = $_GET['planID'];
}
$sqldpdetails = "SELECT * FROM dietplan WHERE planID = '$diet_plan_id'";
$result = $con->query($sqldpdetails);
$dpdetails = $result->fetch_assoc();

$sqlmealdetails = "SELECT * FROM meal WHERE planID = '$diet_plan_id' ORDER BY day, type"; // Order by day and type for better readability
$result = $con->query($sqlmealdetails);
    
    if ($result->num_rows > 0) {
        // Array to hold meals organized by day
        $meals = [];
        
        // Fetching and organizing meals by day
        while ($row = $result->fetch_assoc()) {
            $day = $row['day'];
            $meals[$day][] = $row; // Group meals by day
        }
    } else {
        echo "No meals found for this diet plan.";
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Capturing data
        $dpname = $_POST['diet_plan_name'];
        $dpcalorie = $_POST['calories'];
        $dpmnutrients = $_POST['micro_nutrients'];
    
        // Insert diet plan
        $sqldp = "UPDATE dietplan 
                  SET planName = '$dpname', calorieCount = '$dpcalorie', micronutrient = '$dpmnutrients'
                  WHERE planID ='$diet_plan_id'";
        $con->query($sqldp);
         // Days of the week
         $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
            
         // Loop through each day and Update meals
         foreach ($days as $day) {
             for ($i = 1; $i <= 4; $i++) {
                 $type = $_POST["{$day}_type{$i}"];
                 $ingredients = $_POST["{$day}_ingredients{$i}"];
                 $mealID=$meals[$day][$i-1]['mealID'];
                 $sqlMeal = "UPDATE meal 
                             SET type = '$type', ingredients = '$ingredients'
                             WHERE planID ='$diet_plan_id' AND mealID = '$mealID'";
                 $con->query($sqlMeal); // Execute meal update
             }
         }
 
         if($_SESSION['user_role'] == 'admin'){
            header("Location: dietplanmanagement.php");
         }else{
            header("Location: Dieticiandietplans.php");
         }
         
         exit();
    }
    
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
    <?php if($_SESSION['user_role'] == 'admin'){
        echo '<div class="sidebar" id="sidebar">
        <div class="logo-container">
            <a href="#"><img src="./Photos/logo.png" width="100px"></a>
        </div>
        <h2 style="color:white; text-align:center;font-family: \'Fredoka\', sans-serif; font-weight: 400;">ADMIN</h2>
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
    </div>';
    }else if($_SESSION['user_role'] == 'dietician'){
        echo '    <div class="sidebar" id="sidebar">
    <div class="logo-container">
        <a href="#"><img src="./Photos/logo.png" width="100px"></a>
    </div>
    <h2 style="color:white; text-align:center;font-family: \'Fredoka\', sans-serif; font-weight: 400;">DIETICIAN</h2>
    <ul class="sidebar-menu">
        <li><a href="./Dieticiandash.php" >Dashboard</a></li>
        <li><a href="./Dieticianprofile.php">Profile</a></li>
        <li><a href="./Dieticiandietplans.php" class="active">Diet Plans</a></li>
    </ul>
    <div class="profile-section">
        <img class="profile-icon" src="./Photos/user-setting.png" width="40px" alt="admin icon">
        <form action="./logout.php" method="post"><button class="logout">Log Out</button></form>
    </div>
</div> ';
    }
    
    ?>

    <!-- Main Section -->
<div class="mainsection">
    <div class="section1">
        <h1>Diet Plan Management</h1>
    </div>
    <div class="addingdietplans" id="add-diet-plan-form">
        <div class="container">
        <h1>Edit The Diet Plan</h1>
            <form action="" method="POST">
                <label for="diet-plan-name">Diet Plan ID:</label>
                <input type="text"  name="diet_plan_name" value="<?php echo $diet_plan_id ?>">

                <label for="diet-plan-name">Diet Plan Name:</label>
                <input type="text"  name="diet_plan_name" value="<?php echo $dpdetails['planName'] ?>">
        
                <label for="calories">Diet Number of Calories:</label>
                <input type="number" name="calories" value="<?php echo $dpdetails['calorieCount']?>">
    
                <label for="micro-nutrients">Micro Nutrients:</label>
                <input type="text" name="micro_nutrients" value="<?php echo $dpdetails['micronutrient'] ?>">
        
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
                    <input type="text" name="monday_type1" placeholder="Type of meal" value="<?php echo $meals['monday'][0]['type'] ?>">
                    <label for="monday-ingredients">Ingredients:</label>
                    <textarea  name="monday_ingredients1" rows="5" placeholder="Enter ingredients for Monday" ><?php echo $meals['monday'][0]['ingredients'] ?></textarea>
                    <label for="monday-type">Type 2:</label>
                    <input type="text" name="monday_type2" placeholder="Type of meal" value="<?php echo $meals['monday'][1]['type'] ?>">
                    <label for="monday-ingredients">Ingredients:</label>
                    <textarea  name="monday_ingredients2" rows="5" placeholder="Enter ingredients for Monday"><?php echo $meals['monday'][1]['ingredients']?></textarea>
                    <label for="monday-type">Type 3:</label>
                    <input type="text" name="monday_type3" placeholder="Type of meal" value="<?php echo $meals['monday'][2]['type'] ?>">
                    <label for="monday-ingredients">Ingredients:</label>
                    <textarea  name="monday_ingredients3" rows="5" placeholder="Enter ingredients for Monday"><?php echo $meals['monday'][2]['ingredients'] ?></textarea>
                    <label for="monday-type">Type 4:</label>
                    <input type="text" name="monday_type4" placeholder="Type of meal" value="<?php echo $meals['monday'][3]['type'] ?>">
                    <label for="monday-ingredients">Ingredients:</label>
                    <textarea  name="monday_ingredients4" rows="5" placeholder="Enter ingredients for Monday"><?php echo $meals['monday'][3]['ingredients']?></textarea>
                </div>
                <!-- Repeat for other days (hidden initially) -->
                 <!-- Tuesday -->
                <div id="tuesday-details" class="meal-details">
                    <h2>Tuesday</h2>
                    <label for="tuesday-type">Type 1:</label>
                    <input type="text" name="tuesday_type1" placeholder="Type of meal " value="<?php echo $meals['tuesday'][0]['type'] ?>">
                    <label for="tuesday-ingredients">Ingredients:</label>
                    <textarea name="tuesday_ingredients1" rows="5" placeholder="Enter ingredients for Tuesday" ><?php echo $meals['tuesday'][0]['ingredients'] ?></textarea>
                    <label for="tuesday-type">Type 2:</label>
                    <input type="text" name="tuesday_type2" placeholder="Type of meal" value="<?php echo $meals['tuesday'][1]['type'] ?>">
                    <label for="tuesday-ingredients">Ingredients:</label>
                    <textarea name="tuesday_ingredients2" rows="5" placeholder="Enter ingredients for Tuesday" ><?php echo $meals['tuesday'][1]['ingredients'] ?></textarea>
                    <label for="tuesday-type">Type 3:</label>
                    <input type="text" name="tuesday_type3" placeholder="Type of meal" value="<?php echo $meals['tuesday'][2]['type'] ?>">
                    <label for="tuesday-ingredients">Ingredients:</label>
                    <textarea name="tuesday_ingredients3" rows="5" placeholder="Enter ingredients for Tuesday" ><?php echo $meals['tuesday'][2]['ingredients']?></textarea>
                    <label for="tuesday-type">Type 4:</label>
                    <input type="text" name="tuesday_type4" placeholder="Type of meal" value="<?php echo $meals['tuesday'][3]['type'] ?>">
                    <label for="tuesday-ingredients">Ingredients:</label>
                    <textarea name="tuesday_ingredients4" rows="5" placeholder="Enter ingredients for Tuesday" ><?php echo $meals['tuesday'][3]['ingredients'] ?></textarea>
                </div>
        
                    <!-- Wednesday -->
                <div id="wednesday-details" class="meal-details">
                    <h2>Wednesday</h2>
                    <label for="wednesday-type">Type 1:</label>
                    <input type="text" name="wednesday_type1" placeholder="Type of meal" value="<?php echo $meals['wednesday'][0]['type'] ?>">
                    <label for="wednesday-ingredients">Ingredients:</label>
                    <textarea name="wednesday_ingredients1" rows="5" placeholder="Enter ingredients for Wednesday" ><?php echo $meals['wednesday'][0]['ingredients'] ?></textarea>
                    <label for="wednesday-type">Type 2:</label>
                    <input type="text" name="wednesday_type2" placeholder="Type of meal" value="<?php echo $meals['wednesday'][1]['type'] ?>">
                    <label for="wednesday-ingredients">Ingredients:</label>
                    <textarea name="wednesday_ingredients2" rows="5" placeholder="Enter ingredients for Wednesday" ><?php echo $meals['wednesday'][1]['ingredients'] ?></textarea>
                    <label for="wednesday-type">Type 3:</label>
                    <input type="text" name="wednesday_type3" placeholder="Type of meal" value="<?php echo $meals['wednesday'][2]['type'] ?>">
                    <label for="wednesday-ingredients">Ingredients:</label>
                    <textarea name="wednesday_ingredients3" rows="5" placeholder="Enter ingredients for Wednesday" ><?php echo $meals['wednesday'][2]['ingredients'] ?></textarea>
                    <label for="wednesday-type">Type 4:</label>
                    <input type="text" name="wednesday_type4" placeholder="Type of meal" value="<?php echo $meals['wednesday'][3]['type'] ?>">
                    <label for="wednesday-ingredients">Ingredients:</label>
                    <textarea name="wednesday_ingredients4" rows="5" placeholder="Enter ingredients for Wednesday" ><?php echo $meals['wednesday'][3]['ingredients'] ?></textarea>
                </div>
        
                    <!-- Thursday -->
                <div id="thursday-details" class="meal-details">
                    <h2>Thursday</h2>
                    <label for="thursday-type">Type 1:</label>
                    <input type="text" name="thursday_type1" placeholder="Type of meal" value="<?php echo $meals['thursday'][0]['type'] ?>">
                    <label for="thursday-ingredients">Ingredients:</label>
                    <textarea name="thursday_ingredients1" rows="5" placeholder="Enter ingredients for Thursday"><?php echo $meals['thursday'][0]['ingredients'] ?></textarea>
                    <label for="thursday-type">Type 2:</label>
                    <input type="text" name="thursday_type2" placeholder="Type of meal" value="<?php echo $meals['thursday'][1]['type'] ?>">
                    <label for="thursday-ingredients">Ingredients:</label>
                    <textarea name="thursday_ingredients2" rows="5" placeholder="Enter ingredients for Thursday"><?php echo $meals['thursday'][1]['ingredients'] ?></textarea>
                    <label for="thursday-type">Type 3:</label>
                    <input type="text" name="thursday_type3" placeholder="Type of meal" value="<?php echo $meals['thursday'][2]['type'] ?>">
                    <label for="thursday-ingredients">Ingredients:</label>
                    <textarea name="thursday_ingredients3" rows="5" placeholder="Enter ingredients for Thursday"><?php echo $meals['thursday'][2]['ingredients'] ?></textarea>
                    <label for="thursday-type">Type 4:</label>
                    <input type="text" name="thursday_type4" placeholder="Type of meal" value="<?php echo $meals['thursday'][3]['type'] ?>">
                    <label for="thursday-ingredients">Ingredients:</label>
                    <textarea name="thursday_ingredients4" rows="5" placeholder="Enter ingredients for Thursday"><?php echo $meals['thursday'][3]['ingredients'] ?></textarea>
                </div>
        
                    <!-- Friday -->
                <div id="friday-details" class="meal-details">
                    <h2>Friday</h2>
                    <label for="friday-type">Type 1:</label>
                    <input type="text" name="friday_type1" placeholder="Type of meal" value="<?php echo $meals['friday'][0]['type'] ?>">
                    <label for="friday-ingredients">Ingredients:</label>
                    <textarea name="friday_ingredients1" rows="5" placeholder="Enter ingredients for Friday"><?php echo $meals['friday'][0]['ingredients'] ?></textarea>
                    <label for="friday-type">Type 2:</label>
                    <input type="text" name="friday_type2" placeholder="Type of meal" value="<?php echo $meals['friday'][1]['type'] ?>">
                    <label for="friday-ingredients">Ingredients:</label>
                    <textarea name="friday_ingredients2" rows="5" placeholder="Enter ingredients for Friday"><?php echo $meals['friday'][1]['ingredients'] ?></textarea>
                    <label for="friday-type">Type 3:</label>
                    <input type="text" name="friday_type3" placeholder="Type of meal" value="<?php echo $meals['friday'][2]['type'] ?>">
                    <label for="friday-ingredients">Ingredients:</label>
                    <textarea name="friday_ingredients3" rows="5" placeholder="Enter ingredients for Friday"><?php echo $meals['friday'][2]['ingredients'] ?></textarea>
                    <label for="friday-type">Type 4:</label>
                    <input type="text" name="friday_type4" placeholder="Type of meal" value="<?php echo $meals['friday'][3]['type'] ?>">
                    <label for="friday-ingredients">Ingredients:</label>
                    <textarea name="friday_ingredients4" rows="5" placeholder="Enter ingredients for Friday"><?php echo $meals['friday'][3]['ingredients'] ?></textarea>
                </div>
        
                    <!-- Saturday -->
                <div id="saturday-details" class="meal-details">
                    <h2>Saturday</h2>
                    <label for="saturday-type">Type 1:</label>
                    <input type="text" name="saturday_type1" placeholder="Type of meal" value="<?php echo $meals['saturday'][0]['type'] ?>">
                    <label for="saturday-ingredients">Ingredients:</label>
                    <textarea name="saturday_ingredients1" rows="5" placeholder="Enter ingredients for Saturday"><?php echo $meals['saturday'][0]['ingredients'] ?></textarea>
                    <label for="saturday-type">Type 2:</label>
                    <input type="text" name="saturday_type2" placeholder="Type of meal" value="<?php echo $meals['saturday'][1]['type'] ?>">
                    <label for="saturday-ingredients">Ingredients:</label>
                    <textarea name="saturday_ingredients2" rows="5" placeholder="Enter ingredients for Saturday"><?php echo $meals['saturday'][1]['ingredients'] ?></textarea>
                    <label for="saturday-type">Type 3:</label>
                    <input type="text" name="saturday_type3" placeholder="Type of meal" value="<?php echo $meals['saturday'][2]['type'] ?>">
                    <label for="saturday-ingredients">Ingredients:</label>
                    <textarea name="saturday_ingredients3" rows="5" placeholder="Enter ingredients for Saturday"><?php echo $meals['saturday'][2]['ingredients'] ?></textarea>
                    <label for="saturday-type">Type 4:</label>
                    <input type="text" name="saturday_type4" placeholder="Type of meal" value="<?php echo $meals['saturday'][3]['type'] ?>">
                    <label for="saturday-ingredients">Ingredients:</label>
                    <textarea name="saturday_ingredients4" rows="5" placeholder="Enter ingredients for Saturday"><?php echo $meals['saturday'][3]['ingredients'] ?></textarea>
                </div>
        
                    <!-- Sunday -->
                <div id="sunday-details" class="meal-details">
                    <h2>Sunday</h2>
                    <label for="sunday-type">Type 1:</label>
                    <input type="text" name="sunday_type1" placeholder="Type of meal" value="<?php echo $meals['sunday'][0]['type'] ?>">
                    <label for="sunday-ingredients">Ingredients:</label>
                    <textarea name="sunday_ingredients1" rows="5" placeholder="Enter ingredients for Sunday"><?php echo $meals['sunday'][0]['ingredients'] ?></textarea>
                    <label for="sunday-type">Type 2:</label>
                    <input type="text" name="sunday_type2" placeholder="Type of meal" value="<?php echo $meals['sunday'][1]['type'] ?>">
                    <label for="sunday-ingredients">Ingredients:</label>
                    <textarea name="sunday_ingredients2" rows="5" placeholder="Enter ingredients for Sunday"><?php echo $meals['sunday'][1]['ingredients'] ?></textarea>
                    <label for="sunday-type">Type 3:</label>
                    <input type="text" name="sunday_type3" placeholder="Type of meal" value="<?php echo $meals['sunday'][2]['type'] ?>">
                    <label for="sunday-ingredients">Ingredients:</label>
                    <textarea name="sunday_ingredients3" rows="5" placeholder="Enter ingredients for Sunday"><?php echo $meals['sunday'][2]['ingredients'] ?></textarea>
                    <label for="sunday-type">Type 4:</label>
                    <input type="text" name="sunday_type4" placeholder="Type of meal" value="<?php echo $meals['sunday'][3]['type'] ?>">
                    <label for="sunday-ingredients">Ingredients:</label>
                    <textarea name="sunday_ingredients4" rows="5" placeholder="Enter ingredients for Sunday"><?php echo $meals['sunday'][3]['ingredients'] ?></textarea>
                </div>
                <button id="formsubmit" type="submit" class="submitbtn">Edit Diet Plan</button>
            </form>
            <a href="./dietplanmanagement.php"><button id="edit-back"class="submitbtn">Back</button></a>
        </div>
    </div>
</div>

<script src="./Js/dietplan.js"></script>
</body>
</html>