<?php 
session_start();
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Fetching data
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    $sqlcontactus = "INSERT INTO contactus (email, name, message) VALUES ('$email', '$name', '$message')";

    $con->query($sqlcontactus);

}

$con->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Med Core</title>
  <link rel="icon" type="image/png" href="./Photos/logo.png">
  <link rel="stylesheet" href="./Styles/contact.css">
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
        <li><a href="./about-us.php">About Us</a></li>
        <li><a href="./Contact Us.php" class="active">Contact Us</a></li>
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
        <li><a href="./about-us.php">About Us</a></li>
        <li><a href="./Contact Us.php" class="active">Contact Us</a></li>
      </ul>

      <div class="headbtn">
            <a href="./login.html"><button type="button" class="btn btnlogin">Login</button></a>
            <a href="./signup.html"><button type="button" class="btn btnsignup">Sign-up</button></a>
          </div>
          <img src="./align-justify-svgrepo-com.svg" height="35px" class="headerdropdown" id="dropdown">
        </header>
  </div>
<?php endif; ?>
    <div class="contact-image">
        <div class="word-content">
          <h1 class="heading">Let's Get In Touch</h1>
          <p class="para">
            Join to shape the Future of Healthcare with our MEDCORE team.
          </p>
        </div>
      </div>

    <div class="contact-container">
        <h1>Contact Us</h1>
        <p>Have any questions or concerns about your health? Just write us a message!</p>

        <form class="contact-form" action="" method="post">
            <input type="email" name='email' placeholder="Enter a valid email address" required>
            <input type="text" name='name' placeholder="Enter your Name" required>
            <textarea name='message' placeholder="Your Message" required></textarea>
            <button type="submit">Submit</button>
        </form>
    </div>

    <div class="info-section">
        <div class="info-card">
            <img src="./Photos/email.png" alt="About Club">
            <h3>Email</h3>
            <p>medcore@gmail.com</p>
        </div>

        <div class="info-card">
            <img src="./Photos/call.png" alt="Phone">
            <h3>Phone</h3>
            <p>+44 7911 654391<br> +44 8011 694587</p>
        </div>

        <div class="info-card">
            <img src="./Photos/location.png" alt="Office Location">
            <h3>Our Center Location</h3>
            <p> New Radnor,<br> United Kingdom</p>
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