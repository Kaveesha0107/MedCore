<?php
    require 'config.php';

    session_start();

    if(!isset($_SESSION['user_ID']) || $_SESSION['user_role'] !=='user'){
        header("Location: home.php");
        exit();
    }
    
    $sqldietplans = "SELECT * FROM dietplan";

    $sqlresult = $con->query($sqldietplans);

    $con->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diet Plan</title>
    <link rel="stylesheet" href="./Styles/userdash.css">

</head>
<body>
    <div class="section3">
        <h2>Diet Plan</h2>
            <div class="user-table">
                <table>
                    <thead>
                        <tr>
                            <th>Plan Name</th>
                            <th>Calorie Count</th>
                            <th>Micro Nutrients</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                        if ($sqlresult->num_rows > 0) {
                            // Output data of each dp
                            while ($dp = $sqlresult->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td>" . $dp["planName"] . "</td>";
                                echo "<td>" . $dp["calorieCount"] . "</td>";
                                echo "<td>" . $dp["micronutrient"] . "</td>";
                                echo "<td><a href='userdietplan.php?planID=" . $dp['planID'] . "&action=select' onclick='closeframe()' class='btn primary-btn'>Select</a></td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='5'>No diet plans available</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
    </div>
    <script>
        function closeframe(){
            if (confirm('Are you sure you want to select this diet plan?')) {
                parent.closeIframe();
            }
        }
    </script>
</body>
</html>