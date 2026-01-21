<?php
 include 'config.php';

session_start();

if(!isset($_SESSION['user_ID']) || $_SESSION['user_role'] !=='user'){
    header("Location: home.php");
    exit();
}

$user_id = $_SESSION['user_ID'];

//Read
$sql = "SELECT goal FROM user_goal WHERE user_ID = $user_id";
$result = $con->query($sql);
$row = $result->fetch_assoc();
$goal = $row['goal'];

$sql = "SELECT weight, week FROM weightupdate WHERE user_ID = $user_id ORDER BY week ASC";
$result = $con->query($sql);

$weights = [];
$weeks = [];
while ($row = $result->fetch_assoc()) {
    $weights[] = $row['weight'];
    // Use the full date as the label
    $weeks[] = $row['week'];
}

echo json_encode([
    'goal' => $goal,
    'weights' => $weights,
    'weeks' => $weeks
]);

$con->close();
?>
