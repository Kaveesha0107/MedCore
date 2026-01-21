<?php
include 'config.php';

session_start();

if(!isset($_SESSION['user_ID']) || $_SESSION['user_role'] !=='user'){
    header("Location: home.php");
    exit();
}

$userID=$_SESSION['user_ID'];

//Create
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['setgoal'])) {
        $goal = $_POST['goal'];
        $sql = "INSERT INTO user_goal (user_ID, goal) VALUES ('$userID', '$goal')";
        
        if ($con->query($sql) === TRUE) {
            echo "Goal updated successfully.";
        } else {
            echo "Error updating goal: " . $con->error;
        }
        header("Location:userdashboard.php");
    }
    //Update
    if(isset($_POST['updategoal'])){
        $goal = $_POST['goal'];
        $sql = "UPDATE user_goal SET goal = '$goal' WHERE user_ID= '$userID'";
        
        if ($con->query($sql) === TRUE) {
            echo "Goal updated successfully.";
        } else {
            echo "Error updating goal: " . $con->error;
        }
        header("Location:userdashboard.php");
    }

    if (isset($_POST['updateWeight'])) {
        $weight = $_POST['weight'];
        $sql = "INSERT INTO weightupdate (user_ID, weight, week) VALUES ('$userID', $weight, NOW())";
        
        if ($con->query($sql) === TRUE) {
            echo "Weight updated successfully.";
        } else {
            echo "Error updating weight: " . $con->error;
        }
        header("Location:userdashboard.php");
    }

}


$con->close();
?>