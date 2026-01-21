<?php
    require 'config.php';

    session_start();

    if(!isset($_SESSION['user_ID']) || $_SESSION['user_role'] !=='user'){
        header("Location: home.php");
        exit();
    }

    $planID=$_GET['planID'];
    $sql = "SELECT * FROM dietplan d, meal m WHERE d.planID = '$planID' AND m.planID = d.planID";
    $re = $con->query($sql);

    $sqldp="SELECT * FROM dietplan WHERE planID='$planID'";
    $resultdp=$con->query($sqldp);
    
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diet Plan</title>
    <style>
/* General Page Styling */
body {
    font-family: 'Roboto', sans-serif;
    background-color: #f0f4f8;
    margin: 0;
    padding: 0;
    line-height: 1.6;
    color: #333;
}

/* Main Content Styling */
.main-content {
    margin-top: 30px;
    padding: 20px;
    max-width: 1200px;
    margin-left: auto;
    margin-right: auto;
}

/* Diet Plan Container */
.daydiv {
    background-color: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    padding: 20px;
    margin: 20px auto;
    max-width: 1000px;
    border: 1px solid #e0e0e0;
}

/* Styling for each day header */
.day {
    font-size: 26px;
    color: #0056b3;
    border-bottom: 2px solid #00aaff;
    padding-bottom: 10px;
    margin-bottom: 20px;
    text-align: center;
    font-weight: bold;
}

/* Flexbox container for meal types */
.meal-container {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    gap: 20px; /* Adds space between meal items */
}

/* Individual meal boxes */
.daydetails {
    background-color: #f7f9fc;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
    padding: 20px;
    flex: 1 1 calc(48%); /* Two items per row */
    max-width: calc(48%); /* Ensure it doesn't exceed 48% */
    border-left: 5px solid #00aaff;
    transition: background-color 0.3s ease;
    box-sizing: border-box;
    margin-bottom: 20px;
}

/* Meal type heading */
.daydetails h3 {
    font-size: 20px;
    color: #0073e6;
    margin-bottom: 10px;
}

/* Ingredients text */
.daydetails p {
    font-size: 16px;
    color: #555;
}

/* Hover effect on meal boxes */
.daydetails:hover {
    background-color: #e6f7ff;
}

/* Table Container */
.user-table {
    width: 100%;
    overflow-x: auto;
    border-radius: 12px;
    margin-top: 25px;
}

/* Table Styling */
.user-table table {
    width: 100%;
    border-collapse: collapse;
    background-color: white;
    text-align: left;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    border-radius: 8px;
}

/* Table Header Styling */
.user-table th {
    background-color: #0073e6;
    color: white;
    padding: 15px;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    font-size: 16px;
    text-align: left;
}

/* Table Row and Data Cell Styling */
.user-table td {
    padding: 12px 15px;
    border-bottom: 1px solid #ddd;
    font-size: 14px;
}

/* Hover Effect for Table Rows */
.user-table tr:hover {
    background-color: #f1f1f1;
}

/* Media queries for responsive design */
@media (max-width: 768px) {
    .daydetails {
        flex: 1 1 100%; /* Full width for small screens */
        max-width: 100%;
    }

    .day {
        font-size: 22px;
    }

    .meal-container {
        gap: 10px; /* Reduce gap for smaller screens */
    }
}
    </style>
</head>
<body>
    <div class="main-content">
    <div class="user-table">
        <table>
            <thead>
                <tr>
                    <th>Plan Name </th>
                    <th>Calorie Count</th>
                    <th>Micro Nutrients</th>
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
                    }
                } else {
                    echo "<tr><td colspan='3'>No appointments available</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
    <div>
        <?php
        if ($re->num_rows > 0) {
            $dietPlan = [];
            
            // Loop through each row and store data by day and meal type
            while ($result = $re->fetch_assoc()) {
                $day = $result['day'];
                $mealType = $result['type'];
                
                // Organize meals by day and type
                $dietPlan[$day][$mealType] = [
                    'ingredients' => $result['ingredients'],
                    'calorieCount' => $result['calorieCount'],
                    'micronutrient' => $result['micronutrient']
                ];
            }
            
            echo "<div class='daydiv'>";
            foreach ($dietPlan as $day => $meals) {
                echo "<div><h2 class='day'>Day: $day</h2></div>";
                echo "<div class='meal-container'>"; // Start of flex container
                foreach ($meals as $mealType => $details) {
                    echo "<div class='daydetails'>
                            <h3>$mealType</h3>
                            <p>{$details['ingredients']}</p>
                          </div>";
                }
                echo "</div>"; // End of flex container
            }
            echo "</div>";
        } else {
            echo "No results found.";
        }
        ?>
    </div>
    </div>
</body>
</html>