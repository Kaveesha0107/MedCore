<?php
    include('config.php');

    session_start();
    
    if(!isset($_SESSION['user_ID']) || $_SESSION['user_role'] !=='admin'){
        header("Location: home.php");
        exit();
    }

    if ($_SERVER['REQUEST_METHOD']==='POST')
    {
        $Doctor_Name = $_POST['Doctor_Name'];
        $Specialization = $_POST['Specialization'];
        $Email = $_POST['Email'];
        $Phone_No= $_POST['Phone_No'];
        $pwd=$_POST['pwd'];
        
        $hashedpwd = password_hash($pwd, PASSWORD_BCRYPT);

        $sqld2u = "INSERT INTO user (email,password,role) VALUES ('$Email','$hashedpwd','doctor')";
        $con->query($sqld2u);
        $uid = mysqli_insert_id($con);
        //Insert the new details
        $query = "INSERT INTO doctor (user_ID,Doctor_Name,Specialization,Phone_No)
                  VALUES ('$uid','$Doctor_Name','$Specialization','$Phone_No')";
        if (mysqli_query($con,$query))
        {
            header("Location: ./managedoctors.php");  //Redirect to the dashboard after successful insertion
        }
        else
        {
            echo "Error: ".$query."<br>".mysqli_error($con);
        }
    }
?>

<!DOCTYPE html>
<html lang="eng">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width,initial-scale=1.0">
        <title>Create Doctor Details</title>
        <link rel="stylesheet" href="Styles/managedoctors.css.css">
        <style>
.sidebar {
    width: 250px;
    background-color: #001c32;
    height: 100vh;
    position: fixed;
    padding-top: 20px;
    transition: all 0.3s ease;
}
.logo-container {
    text-align: center;
    margin-bottom: 40px;
}
.sidebar-menu {
    list-style: none;
    padding: 0;
}
.sidebar-menu li {
    margin: 15px 0;
}
.sidebar-menu a {
    text-decoration: none;
    font-family: "Fredoka", sans-serif;
    font-weight: 400;
    color: white;
    padding: 10px 20px;
    display: block;
}
.sidebar-menu a:hover,
.sidebar-menu .active {
    background-color: #0d6dfc;
    border-radius: 8px;
}
.profile-section {
    position: absolute;
    bottom: 20px;
    left: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
    color: white;
}
.profile-icon {
    border: 2px solid #0099ff;
    border-radius: 50%;
}
body {
    background-color: #e9edf4;
    color: #333;
    font-family: Arial, sans-serif;
}
/* Title styling */
h2 {
    text-align: center;
    font-size: 28px;
    color: #0b0d24;
    margin-bottom: 20px;
    font-weight: bold;
}

/* Form styling */
form {
    width: 50%;
    margin: 30px auto;
    background-color: #ffffff;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    transition: box-shadow 0.3s ease;
}

/* Form label and input */
form label {
    display: block;
    margin-bottom: 8px;
    font-size: 16px;
    font-weight: 600;
    color: #333;
}

form input[type="text"],
form input[type="email"],
form input[type="tel"],
form input[type="password"] {
    width: 100%;
    padding: 12px;
    margin-bottom: 20px;
    border: 1px solid #dcdde1;
    border-radius: 6px;
    font-size: 15px;
    transition: border-color 0.3s;
}

/* Change border color when input is focused */
form input[type="text"]:focus,
form input[type="email"]:focus,
form input[type="tel"]:focus,
form input[type="password"]:focus {
    border-color: #0d6dfc;
    outline: none;
}

/* Submit button */
form input[type="submit"] {
    width: 100%;
    padding: 12px;
    background-color: #001c32;
    border: none;
    color: white;
    font-size: 18px;
    border-radius: 6px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

/* Submit button hover effect */
form input[type="submit"]:hover {
    background-color: #0d6dfc;
}

/* Media query for responsiveness */
@media (max-width: 768px) {
    form {
        width: 90%;
        padding: 20px;
    }

    h2 {
        font-size: 24px;
    }
}
.main-content {
    margin-left: 250px;
    padding: 30px;
    width: calc(100% - 250px);
    transition: margin-left 0.3s ease, width 0.3s ease;
}
        </style>
    </head>    
    <body style="margin-top: 0px; margin-left: 0px;">

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <div class="logo-container">
        <a href="#"><img src="./Photos/logo.png" width="100px"></a>
    </div>
    <h2 style="color:white; text-align:center;font-family: 'Fredoka', sans-serif; font-weight: 400;">ADMIN</h2>
    <ul class="sidebar-menu">
        <li><a href="./admindashboard.php">Dashboard</a></li>
        <li><a href="./Admin profile.php">Profile</a></li>
        <li><a href="./usermanagement.php">Patient</a></li>
        <li><a href="./managestaff.php">Staff</a></li>
        <li><a href="./dietplanmanagement.php">Diet Plan</a></li>
        <li><a href="./contactusrequests.php">Contact-us Requests</a></li>
    </ul>
    <div class="profile-section">
        <img class="profile-icon" src="./Photos/user-setting.png" width="40px" alt="admin icon">
        <form style=" margin:0; padding:0px;" action="./logout.php" method="post"><button class="logout" style="background-color:red;  margin:0;">Log Out</button></form>
    </div>
</div>
        
<div class="main-content">
        <h2>Update Doctor Details</h2>
        
        <!--Form to create a new details-->
        <form action="" method="POST">
            <label for = "Doctor_Name">Doctor_Name:</label>
            <input type = "text" name = "Doctor_Name" required>
            <br>

            <label for = "Specialization">Specialization:</label>
            <input type = "text" name = "Specialization" required>
            <br>

            <label for = "password">Password:</label>
            <input type = "password" name = "pwd" required>
            <br>
            

            <label for = "Email">Email:</label>
            <input type = "email" name = "Email" required>
            <br>

            <label for = "Phone_No">Phone_No:</label>
            <input type = "tel" name = "Phone_No" required>
            <br>

            

            <input type = "submit" value = "Create Doctor Profile">
            <br>
        </form>

        </div>       
    </body>
</html>