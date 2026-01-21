<?php
  session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MED CORE</title>
    <link rel="icon" type="image/png" href="./Photos/logo.png">
    <!--header and footer styles-->
    <link rel="stylesheet" href="./Styles/hedder_footer.css">
    <!--body styling-->
    <link rel="stylesheet" href="./Styles/home.css">
    <!--Fonts-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@300..700&display=swap" rel="stylesheet">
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
        <li><a href="./home.php" class="active">Home</a></li>
        <li><a href="./Services.php">Services</a></li>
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
        <li><a href="./home.php" class="active">Home</a></li>
        <li><a href="./Services.php">Services</a></li>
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
    <!--Header End-->

    <!--Body-->

    <div class="homebody">
      <div class="hero">
        <h1 class="medcore-h1">MED CORE</h1>
        <p class="medcore-p">Achieve Your Health Goals With Us !</p>
        <div class="slideshow-container">

          <div class="mySlides fade">
            <img src="./Photos/image2.jpg" alt="Image 1" style="width:100%">
          </div>
        
          <div class="mySlides fade">
            <img src="./Photos/image3.jpg" alt="Image 2" style="width:100%">
          </div>
        
          <div class="mySlides fade">
            <img src="./Photos/image4.jpg" alt="Image 3" style="width:100%">
          </div>
        
          <div class="mySlides fade">
            <img src="./Photos/image1.jpg" alt="Image 4" style="width:100%">
          </div>
        
          <div class="mySlides fade">
            <img src="./Photos/image8.png" alt="Image 5" style="width:100%">
          </div>
        </div>

      </div>
        <div class="secondpart">
          <h2>We’re committed to providing compassionate and high-quality medical care</h2>
          
          <div class="third-part">
            <div class="word-content">
              <h3>A Diet Plan For Every One</h3>
              <p>You have the option to choose between our expertly crafted pre-designed diet plans, tailored to suit various health goals and lifestyles, or opt for a fully personalized diet plan created just for you</p>
            </div>
            <div class="image-content img-1">
              <img src="./Photos/pngwing.com.png" alt="Picture of a diet">
            </div>
          </div>
        
          <div class="third-part">
            <div class="word-content img-2">
              <h3>Connect with Best Doctors Effortlessly</h3>
              <p>With us, you can connect with the best and most experienced doctors in seconds. Get quick access to expert care whenever you need it.</p>
            </div>
            <div class="image-content">
              <img src="./Photos/part 3 -2.png" alt="Picture of a doctor">
            </div>
          </div>
        
          <div class="third-part">
            <div class="word-content">
              <h3>Track Your Progress</h3>
              <p>
                Track your progress toward your health goals effortlessly with our integrated chart system, designed to help you visualize and stay on top of your journey.</p>
            </div>
            <div class="image-content img-3">
              <img src="./Photos/part 3-3.png" alt="Picture of a diet">
            </div>
          </div>

        </div>

        <div class="get-started-container">
          <h2>Get Started With MED CORE Today!</h2>
          <a href="./signup.html">
            <button class="get-started-btn btn">Sign Up</button>
          </a>
        </div>
    </div>

    <!--Body End-->

    <!--Footer-->

    <div class="footercontainer">
        <footer>
          <img src="./Photos/logo.png" width="120px" class="footerlogo">
            <div class="footermenu-div">
              <ul class="footermenu">
                <p class="ulmenu">Menu</p>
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

    <!--Footer End-->

    <script src="./Js/headerjs.js"></script>
    <script src="./Js/home.js"></script>
</body>
</html>