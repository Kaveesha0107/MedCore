<?php
  session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link rel="stylesheet" href="./Styles/about-us.css">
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
        <li><a href="./home.php">Home</a></li>
        <li><a href="./Services.php">Services</a></li>
        <li><a href="./jobs.php">Careers</a></li>
        <li><a href="./about-us.php" class="active">About Us</a></li>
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
        <li><a href="./Services.php">Services</a></li>
        <li><a href="./jobs.php">Careers</a></li>
        <li><a href="./about-us.php" class="active">About Us</a></li>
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
<br><br><br><br><br>
<div class="header"> 
  <h1>About Us</h1>
</div>
<br><br>
        
      <section class="about-section">
        <div class="about-item">
          <img src="./Photos/Med1.jpg" alt="Welcome Image" class="about-image" id="image1"> 
            <div class="about-text">
              <h2>Welcome to Med Core</h2> 
                <p> At Med Core, we believe that health is a lifelong journey, and we are here to guide you every step of the way. Our platform brings together the best in <b>customizable diet planning and comprehensive health checkup services,</b> empowering individuals to take control of their health and wellness goals. Whether you're a fitness enthusiast, managing specific health concerns, or simply looking for a healthier lifestyle, Med Core provides the tools, expertise, and support you need to succeed.</p> 
            </div> 
        </div>
        
        <div class="about-item"> 
          <img src="./Photos/Med.jpg" alt="Our Story Image" class="about-image" id="image2">
            <div class="about-text">
              <h2>Our Story</h2>
                <p>Med Core was born out of a vision to make health and wellness accessible to everyone. Our founders, inspired by their own health journeys and the lack of holistic, easy-to-use resources, set out to create a platform that combines <b>nutrition and medical expertise </b>in one place. The goal? To help users navigate the often-complicated world of health by providing clear, reliable, and personalized solutions.
                By bringing together world-class dietitians and doctors, Med Core offers a unique approach that blends<b> nutrition management with health monitoring.</b> Whether you're looking to lose weight, manage a condition, or optimize your overall wellness, our story is centered around providing you the<b> best resources to thrive.</b></p><br>
            </div>
        </div> 

        <div class="about-item"> 
          <img src="./Photos/Med2.jpg" alt="Vision Image" class="about-image" id="image3">
            <div class="about-text"> 
              <h2>Vision</h2>
                <p>"To make health accessible to everyone through personalized nutrition and preventive care, empowering individuals to thrive daily."</p><br>
              <h2>Mission</h2> 
                <p>"We combine technology and expert guidance to offer personalized diet plans, health check-ups, and consultations, making wellness simple and transformative."</p>
            </div> 
        </div> 
                        
        <div class="about-item"> 
          <img src="./Photos/Med3.jpg" alt="Values Image" class="about-image" id="image4">
            <div class="about-text">
              <h2>Our Values</h2>
                <ul>
                  <li>
                    Integrity: We uphold the highest standards of honesty and transparency in our services.
                  </li>
                  <li>
                    Innovation: We embrace technology and continually seek new ways to enhance user experience and health outcomes.
                  </li>
                  <li>
                    Community: We believe in the power of support and connection, fostering a welcoming environment for all users.
                  </li>
                  <li>
                    Excellence: We are committed to providing top-quality services and resources, ensuring that our users receive the best care possible.
                  </li>
                </ul>
            </div>
        </div>
      </section> 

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