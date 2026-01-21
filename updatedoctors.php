<?php
    include('config.php');

    session_start();
    
    if(!isset($_SESSION['user_ID']) || $_SESSION['user_role'] !=='admin'){
        header("Location: home.php");
        exit();
    }

    // Check if the doctor ID is provided
    if(isset($_GET['id']))
    {
        $Doctor_ID = $_GET['id'];

        //Fetch existing data from the details
        $query = "SELECT * FROM doctor d, user u WHERE Doctor_ID = '$Doctor_ID' AND u.user_ID = d.user_ID";
        $result = mysqli_query($con, $query);
        $details = mysqli_fetch_assoc($result);

        $uid=$details['user_ID'];

        if ($_SERVER['REQUEST_METHOD'] === 'POST')
        {
            $Doctor_Name = $_POST['Doctor_Name'];
            $Specialization = $_POST['Specialization'];
            $Email = $_POST['Email'];
            $Phone_No = $_POST['Phone_No'];

            $sqluserupdate="UPDATE user SET email='$Email' WHERE user_ID='$uid'";
            $con->query($sqluserupdate);

            //Update the details
            $query = "UPDATE doctor SET 
                    Doctor_Name='$Doctor_Name', 
                    Specialization='$Specialization', 
                    Phone_No='$Phone_No'
                    WHERE Doctor_ID = '$Doctor_ID'";
            

            if(mysqli_query($con, $query))
            {
                header("Location: managedoctors.php"); //Redirect to the dashboard after updates
                exit();
            }
            else
            {
                echo "Error: ".$query."<br>".mysqli_error($con);
            }
        }
    }
    else
    {
        echo "Invalid doctor ID!";
        exit();
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Update Doctor Details</title>
    <style>
        *{
    margin: 0px;
    padding: 0px;
}
body{
    background-color: #f4f4f4;
    color: #333;
}
h2{
    text-align: center;
    margin-bottom: 20px;
}
form{
    width: 50%;
    margin: 20px auto;
    background-color: #f9f9f9;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}
form label{
    display: block;
    margin-bottom: 8px;
    font-weight: bold;
}

form input[type="text"],form input[type="date"],form input[type="time"]{
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 5px;
}

form input[type="submit"]{
    width: 100%;
    background-color: #19163d;
    padding: none;
    color: white;
    font-size: 16px;
    cursor: pointer;
}

form input[type="submit"]:hover{
    background-color: #19163d;
}

@media (max-width: 768px){
    form{
        width: 90%;
    }
}
/* Sidebar Styles */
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

/* Main Content Styles */
.main-content {
    margin-left: 250px;
    padding: 30px;
    width: calc(100% - 250px);
    transition: margin-left 0.3s ease, width 0.3s ease;
}
.logout{
    background-color: #ff3131;
    color: white;
    padding: 0.75rem 1.5rem;
    font-size: 1rem;
    border-radius: 8px;
    border: none;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

    </style>
</head>
<body>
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
            <form action="./logout.php" method="post" style="margin:0px;padding:0px"><button style="margin:0px;" class="logout">Log Out</button></form>
        </div>
    </div>
    <div class="mainsection">
        <h2>Update Doctor Details</h2>

    <!--Form to update Doctor details-->
    <form action="updatedoctors.php?id=<?php echo $details['Doctor_ID']; ?>" method="POST">
        <label for="Doctor_Name">Doctor Name:</label>
        <input type="text" name="Doctor_Name" value="<?php echo $details['Doctor_Name']; ?>" required>
        <br>

        <label for="Specialization">Specialization:</label>
        <input type="text" name="Specialization" value="<?php echo $details['Specialization']; ?>" required>
        <br>

        <label for="Email">Email:</label>
        <input type="email" name="Email" value="<?php echo $details['email']; ?>" required>
        <br>

        <label for="Phone_No">Phone No:</label>
        <input type="tel" name="Phone_No" value="<?php echo $details['Phone_No']; ?>" required>
        <br>

        <input type="submit" value="Update Details">
        <br>
    </form>
    </div>
</body>
</html>
