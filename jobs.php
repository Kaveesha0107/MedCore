<?php
  session_start();
?>

<!DOCTYPE html>
<html>
  <head>
    <title>Med Core</title>
    <link rel="stylesheet" href="./Styles/jobs.css" />
    <!--Header & Footer CSS-->
    <link rel="stylesheet" href="./Styles/hedder_footer.css" />
  </head>
  <body>
    <!--Header-->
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
          <li><a href="./Services.php">Services</a></li>
          <li><a href="./jobs.php" class="active">Careers</a></li>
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
          <li><a href="./home.php" >Home</a></li>
          <li><a href="./Services.php">Services</a></li>
          <li><a href="./jobs.php" class="active">Careers</a></li>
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
    <!--Header end-->

    <!--Background image-->
    <div class="career-image">
      <div class="word-content">
        <h1 class="career-h1">Become a Part of Our Medical Family</h1>
        <p class="career-p">
          Join to shape the Future of Healthcare with our MEDCORE team.
        </p>
      </div>
    </div>
    <!--Background image end-->

    <div class="jobs-list">
      <h2>Explore Our Current Job Openings</h2>
      <div id="jobss" class="jobs">
        <!--start doctor container-->
        <div class="job" id="doctor">
          <img src="./Photos/doc.png" alt="" width="200px" height="200px" />
          <h3 class="title">DOCTOR</h3>
          <div class="details">
            <ul type="none">
              <li>
                We're looking for compassionate and skilled doctors to lead in
                providing top-notch healthcare.
              </li>
            </ul>
            <br />
          </div>

          <!--hidden details-->
          <div id="list">
            <h1 class="topic">Qualifications & Expertise</h1>
            <br />
            <ul>
              <li>Must be licensed to practice medicine in the country</li>
              <li>
                Minimum of 3 years of clinical experience as a practicing
                physician
              </li>
              <li>
                Experience with telemedicine platforms and providing virtual
                consultations
              </li>
              <li>
                Board Certification or Eligibility in a relevant specialty
              </li>
              <li>
                Strong communication and interpersonal skills for both in-person
                and virtual consultations
              </li>
              <li>Leadership experience in a hospital or clinical setting</li>
            </ul>
            <br /><br />
            <center>
              <a href="jobs.php"><button class="back">← Back</button></a>
              <br /><br />
              <a href="./apply.php"><button class="sign">Apply Now</button></a>
            </center>
          </div>

          <button class="details-btn" id="doctor-btn" onclick="showlist()">
            More Details
          </button>
        </div>
        <!--end doctor container-->

        <!--start dietitian container-->
        <div class="job" id="dietitian">
          <img src="./Photos/dietitian.png" alt="" / width="200px" height="200px">
          <h3 class="title">DIETITIAN</h3>
          <div class="details">
            <ul type="none">
              <li>
                We're looking for compassionate and knowledgeable dietitians to
                lead in delivering exceptional nutritional care and promoting
                healthy lifestyles
              </li>
            </ul>
          </div>
          <br />

          <!--hidden details-->
          <div id="list1">
            <h1 class="topic">Qualifications & Expertise</h1>
            <br />
            <ul>
              <li>
                Bachelor's Degree in Nutrition, Dietetics, or a related field
                from an accredited institution.
              </li>
              <li>
                Registered Dietitian (RD) certification and relevant state
                licensure.
              </li>
              <li>
                Minimum of 2 years of experience in clinical nutrition or
                counseling.
              </li>
              <li>
                Strong communication and interpersonal skills for both in-person
                and virtual consultations.
              </li>
            </ul>
            <br /><br />
            <center>
              <a href="jobs.php"><button class="back">← Back</button></a>
              <br /><br />
              <a href="./apply.php"><button class="sign">Apply Now</button></a>
            </center>
          </div>

          <!--more details button-->
          <button class="details-btn" id="dietitian-btn" onclick="showlist1()">
            More Details
          </button>
        </div>
        <!--end dietitian container-->
      </div>
    </div>

    <!--Footer-->
    <div class="footercontainer">
      <footer>
        <img src="./Photos/logo.png" width="120px" class="footerlogo" />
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
      <hr class="footerline" />
      <div class="footerend">
        <p class="allrights">© 2024 MED CORE. All rights reserved.</p>
        <div class="footericons">
          <a href="#" class="footericon">Privacy Policy</a>
          <a href="./terms.html" class="footericon">Terms & Conditions</a>
        </div>
      </div>
    </div>
    <!--Footer End-->
    <script src="./Js/jobs.js"></script>
    <script src="./Js/headerjs.js"></script>
  </body>
</html>