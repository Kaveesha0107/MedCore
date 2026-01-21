<?php
include 'config.php';
session_start();

if(!isset($_SESSION['user_ID']) || $_SESSION['user_role'] !=='user'){
    header("Location: home.php");
    exit();
}else{
$userID=$_SESSION['user_ID'];
$sql = "SELECT * 
        FROM patient d, user u
        WHERE u.user_ID = d.user_ID && u.user_ID = '$userID'";
$result=$con->query($sql);
$patient=$result->fetch_assoc();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Fetching information
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $gender = $_POST['gender'];
    $email = $_POST['email'];
    $age = $_POST['age'];
    $password = $_POST['pwd'];
    $phone = $_POST['phone'];

    // Update logic
    if (isset($_POST['update'])) {
        if ($password) {
            $hashedpwd = password_hash($password, PASSWORD_BCRYPT);
            
            $sqluser = "UPDATE user SET email='$email', password='$hashedpwd' WHERE user_ID = '$userID'";
        } else {
            $sqluser = "UPDATE user SET email='$email' WHERE user_ID = '$userID'";
        }

        $sqlpatient = "UPDATE patient SET firstName='$fname', lastName='$lname', Age='$age', Gender='$gender', phone='$phone' WHERE user_ID = '$userID'";

        if ($con->query($sqluser)) {
            // Successfully updated user info
        } else {
            echo "Error: " . $con->error;
        }

        if ($con->query($sqlpatient)) {
            echo "<script>
                alert('You have successfully updated your profile!');
                window.location.href = 'userdashboard.php';
            </script>";
        } else {
            echo "Error: " . $con->error;
        }
    }

    // Delete logic
    if (isset($_POST['delete'])) {
        // SQL to delete the user profile
        $sqldeluser = "DELETE FROM user WHERE user_ID = '$userID'";
        $sqldelpatient = "DELETE FROM patient WHERE user_ID = '$userID'";

        // Execute the delete queries
        if ($con->query($sqldelpatient) && $con->query($sqldeluser)) {
            echo "<script>
                alert('Your profile has been deleted successfully!');
                window.location.href = 'home.html'; // Redirect to home or login page
            </script>";
        } else {
            echo "Error: " . $con->error;
        }
    }
}

$con->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile</title>
    <link rel="icon" type="image/png" href="./Photos/logo.png">
    <link rel="stylesheet" href="./Styles/userprofile.css">
    <!--Fonts-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@300..700&display=swap" rel="stylesheet">
</head>
<body>

<!--Header-->
<div class="headercontainer">
        <header class="">
          <div class="">
            <a href="#" class="">
              <img src="./Photos/logo.png" width="75px">
            </a>
          </div>
    
          <ul class="navbar" id="menu">
            <li><a href="./home.php" >Home</a></li>
            <li><a href="./Services.php" class="">Services</a></li>
            <li><a href="./jobs.php" class="">Careers</a></li>
            <li><a href="./about-us.php" class="">About Us</a></li>
            <li><a href="./Contact Us.php" class="">Contact Us</a></li>
            <li><a href="./userdashboard.php" class="">Dashboard</a> </li>
          </ul>
    
          <div class="profile headbtn">
            <a href="./userdashboard.php"><img class="profileicon" src="./Photos/usericon.png" width="40px" alt="admin icon"></a>
            <p><?php echo $patient['firstName'] ?></p>
          </div>
          <img src="./align-justify-svgrepo-com.svg" height="35px" class="headerdropdown" id="dropdown">
        </header>
    </div>
  <!--Header END-->

<!-- Main Content -->
<div class="main-content" id="main-content">
    <h1>Profile Informations</h1>
    <form id="updateProfile" action="" method="post">
        <div class="input-group">
            <label for="Firstname">First Name:</label>
            <input
              type="text" name="fname" value="<?php echo $patient['firstName']?>" />
        </div>
        <div class="input-group">
            <label for="Firstname">Last Name :</label>
            <input
              type="text" name="lname" value="<?php echo $patient['lastName']?>" />
        </div>
        <div class="input-group">
            <label for="Firstname"> Age :</label>
            <input
              type="number" name="age" value="<?php echo $patient['Age']?>" />
        </div>
        <div class="input-group">
            <label for="gender">Gender:</label>
            <label>
                Male: <input type="radio" name="gender" value="Male" <?php if ($patient['Gender'] == 'Male') echo 'checked'; ?> />
            </label>
            <label>
                Female: <input type="radio" name="gender" value="Female" <?php if ($patient['Gender'] == 'Female') echo 'checked'; ?> />
            </label>
        </div>

        <div class="input-group">
            <label for="email">Email Address :</label>
            <input
              type="email" id="email" name="email" value="<?php echo $patient['email']?>" />
        </div>
        <div class="input-group">
            <label for="Firstname">Password :</label>
            <input
              type="password" id="pwd" name="pwd" placeholder="Type a password only if you want to update.">
        </div>
        <div class="input-group">
            <label for="Phone No">Phone Number :</label>
            <input
              type="number" id="phone" name="phone" value="<?php echo "0". $patient['phone']?>" />
        </div>
        <button type="submit" name='update'>Update Profile</button>
        <button type="submit" name='delete' style="margin-top:10px; background-color:red;">Delete Profile</button>
    </form>
</div>

</body>
</html>
