<?php
  session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Med Core</title>
  <link rel="icon" type="image/png" href="./Photos/logo.png">
  <link rel="stylesheet" href="./Styles/service.css">
</head>
<body>
<?php if (isset($_SESSION['user_ID'])): ?>
  <!-- Header for logged-in users -->
  <div class="headercontainer">
    <header class="">
      <div class="">
        <a href="./home.php" class="">
          <img src="./Photos/logo.png" width="75px">
        </a>
      </div>

      <ul class="navbar" id="menu">
        <li><a href="./home.php" >Home</a></li>
        <li><a href="./Services.php" class="active">Services</a></li>
        <li><a href="./jobs.php">Careers</a></li>
        <li><a href="./about-us.php" >About Us</a></li>
        <li><a href="./Contact Us.php" >Contact Us</a></li>
        <li><a href="./userdashboard.php">Dashboard</a></li>
      </ul>

      <div class="profile headbtn">
        <a href="./userdashboard.php"><img class="profileicon" src="./Photos/usericon.png" width="40px" alt="admin icon"></a>
      </div>
      <img src="./align-justify-svgrepo-com.svg" height="35px" class="headerdropdown" id="dropdown">
    </header>
  </div>

<?php else: ?>
  <!-- Header for guests -->
  <div class="headercontainer">
    <header class="">
      <div class="">
        <a href="./home.php" class="">
          <img src="./Photos/logo.png" width="75px">
        </a>
      </div>

      <ul class="navbar" id="menu">
        <li><a href="./home.php">Home</a></li>
        <li><a href="./Services.php" class="active">Services</a></li>
        <li><a href="./jobs.php">Careers</a></li>
        <li><a href="./about-us.php" >About Us</a></li>
        <li><a href="./Contact Us.php">Contact Us</a></li>
      </ul>

      <div class="headbtn">
            <a href="./login.html"><button type="button" class="btn btnlogin">Login</button></a>
            <a href="./signup.html"><button type="button" class="btn btnsignup">Sign-up</button></a>
          </div>
          <img src="./align-justify-svgrepo-com.svg" height="35px" class="headerdropdown" id="dropdown">
        </header>
  </div>
<?php endif; ?>

   
   <div class="service-image">
    <div class="word-content">
      <h1 class="heading">Serving Your Health Is Our Priority</h1>
      <p class="para">
        Join to shape the Future of Healthcare with our MEDCORE team.
      </p>
    </div>
  </div>
 
  <div class="container">
    <div class="title"> 
      <h1>Our Services</h1>
    </div> 
    <div class="services">
      <div class="card">
        <h2>DIET PLANNING</h2>
        <p>Customized diet planning includes personalized meal planning, considering one's health goals, food variety preferences, and diseases. Professional dietitians consider the client's health, way of life, and nutrition in order to plan a diet regimen that will manage weight loss, medical conditions such as diabetes and hypertension, improve performance in physical fitness, and ultimately contribute to improvement in a person's well-being. This is a continuous service, with follow-through check-ins and corresponding changes in the diet plan when necessary.</p>
        <a href="./signup.html" class="button">Sign-up</a>
      </div>
      <div class="card">
        <h2>CHANNELLING DOCTORS</h2>
        <p>The service enables one to consult specialist doctors for different health needs, such as allergies, chronic ailments, and general problems. It caters to personalized medical advice as per the person's diet and way of life, with the convenience of online appointment booking and a wide choice in the range of medical professionals.</p>
        <a href="./signup.html" class="button">Sign-up</a>
      </div>
    </div>

  </div>

  <div class="footercontainer">
    <footer>
      <img src="./Photos/logo.png" width="120px" class="footerlogo">
        <div class="">
        <ul class="footermenu">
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
  <script src="./Js/headerjs.js"></script>
</body>
</html>