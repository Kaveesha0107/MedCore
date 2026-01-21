<?php
include 'config.php';
session_start();

if(!isset($_SESSION['user_ID']) || $_SESSION['user_role'] !== 'user'){
    header("Location: home.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="./Photos/logo.png">
    <title>BMI CAL</title>
    <link rel="stylesheet" href="./Styles/bmical.css">
</head>
<body>
<div class="headercontainer">
        <header>
          <div>
            <a href="#">
              <img src="./Photos/logo.png" width="75px">
            </a>
          </div>
    
          <ul class="navbar" id="menu">
            <li><a href="./home.php">Home</a></li>
            <li><a href="./Services.php">Services</a></li>
            <li><a href="./jobs.php">Careers</a></li>
            <li><a href="./about-us.php">About Us</a></li>
            <li><a href="./Contact Us.php">Contact Us</a></li>
            <li><a href="./userdashboard.php" class="active">Dashboard</a></li>
          </ul>
    
          <div class="profile headbtn">
            <a href="./userdashboard.php"><img class="profileicon" src="./Photos/usericon.png" width="40px" alt="admin icon"></a>
          </div>
          <img src="./align-justify-svgrepo-com.svg" height="35px" class="headerdropdown" id="dropdown">
        </header>
</div>

<div class='main-content'>
    <div>
        <h1>Calculate Your BMI Value</h1>
        <div class='bmical'>
            <label for='height'>Enter Your Height :</label>
            <input id='height' placeholder="Enter Your Height in meters" required>
            <label for='weight'>Enter Your Weight :</label>
            <input id='weight' placeholder="Enter Your weight in kilograms" required>
            <button class='btn' onclick="calculate()">Calculate</button>
        </div>
        <h2 id='bmivalue'></h2>
        <p id='bmicat'></p>
    </div>
</div>
<script>
    function calculate(){
      const height = parseFloat(document.getElementById('height').value);
      const weight = parseFloat(document.getElementById('weight').value);
      const bmivalue = weight / (height * height);
      
      const h2 = document.getElementById('bmivalue');
      const p = document.getElementById('bmicat');

      h2.innerHTML = 'Your BMI Value = ' + bmivalue.toFixed(2); // Format to 2 decimal places
      
      if(bmivalue < 18.5){
        p.innerHTML = 'You are in the UNDERWEIGHT category!';
      }
      else if(bmivalue >= 18.5 && bmivalue < 25.0){
        p.innerHTML = 'You are in the NORMAL RANGE category!';
      }
      else if(bmivalue >= 25.0 && bmivalue < 30.0){
        p.innerHTML = 'You are in the OVERWEIGHT category!';
      }
      else{
        p.innerHTML = 'You are in the OBESE category!';
      }
    }
</script>
</body>
</html>
