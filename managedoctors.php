<?php

    include('config.php'); //connect to the data base

    session_start();
    
    if(!isset($_SESSION['user_ID']) || $_SESSION['user_role'] !=='admin'){
        header("Location: home.php");
        exit();
    }

    //fetch Doctor details to display in the table
    $query = "SELECT * FROM doctor d , user u WHERE d.user_ID=u.user_ID";
    $result = mysqli_query($con,$query);
?>

<!DOCTYPE html>
<html lang="eng">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width,initial-scale=1.0">
        <title>Doctor Details</title>
        <link rel="stylesheet" href="./Styles/managedoctors.css.css">
        <style>
            *{
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            body {
                background-color: #f4f4f4;
                font-family: Arial, sans-serif;
            }

            h1 {
                text-align: center;
                margin-bottom: 20px;
                font-size: 2em;
                color: #001c32;
            }

            table {
                width: 100%;
                border-collapse: collapse;
                margin: 20px auto;
                max-width: 90%;
                background-color: #fff;
                box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
                border-radius: 10px;
                overflow: hidden;
            }

            table th, table td {
                padding: 15px;
                border: 1px solid #ccc;
                text-align: center;
                font-size: 16px;
            }

            table th {
                background-color: #001c32;
                color: white;
                font-weight: bold;
            }

            table tr:nth-child(even) {
                background-color: #f9f9f9;
            }

            table tr:hover {
                background-color: #f1f1f1;
                cursor: pointer;
            }

            button {
                padding: 10px 15px;
                background-color: #001c32;
                border: none;
                color: white;
                cursor: pointer;
                border-radius: 5px;
                transition: background-color 0.3s ease;
            }

            button:hover {
                background-color: #355679;
            }

            .delete-button {
                background-color: #dc3545;
            }

            .delete-button:hover {
                background-color: #c82333;
            }

            .create-button {
                background-color: #28a745;
                margin: 20px 0;
                display: inline-block;
                padding: 15px 30px;
                border-radius: 8px;
                font-size: 18px;
            }

            .create-button:hover {
                background-color: #218838;
            }

            .actions {
                display: flex;
                justify-content: center;
                gap: 10px;
            }

            /* Sidebar */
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

            .main-content {
                margin-left: 250px;
                padding: 30px;
                width: calc(100% - 250px);
                transition: margin-left 0.3s ease, width 0.3s ease;
            }

        </style>
        <script>
            function delete_details(Doctor_ID)
            {
                if(confirm('Are you sure you want to delete this details?'))
                {
                    window.location.href = 'deletedoctors.php?id='+ Doctor_ID;
                }
            }
        </script>
    </head>

    <body style="
    margin-top: 0px;
    margin-left: 0px;
">
        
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
        <form action="./logout.php" method="post"><button class="logout">Log Out</button></form>
    </div>
</div>
        
<div class="main-content">        
        <h1>Doctor Details</h1>

        <!--Table to display doctor details-->
        <table border="1" cellpadding="10" cellspacing="0">
            <thead>
                <tr>
                    <th>Doctor_ID</th>
                    <th>Doctor_Name</th>
                    <th>Specialization</th>
                    <th>Email</th>
                    <th>Phone_No</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)){ ?>
                        <tr>
                            <td> <?php echo $row['Doctor_ID'];?> </td>
                            <td> <?php echo $row['Doctor_Name'];?> </td>
                            <td> <?php echo $row['Specialization'];?> </td>
                            <td> <?php echo $row['email'];?> </td>
                            <td> <?php echo $row['Phone_No'];?> </td>
                            <td>
                                
                                <!-- Update button -->
                                <button onclick="window.location.href = 'updatedoctors.php?id=<?php echo $row['Doctor_ID']; ?>'">
                                    Update
                                </button>
                                
                                <!-- Delete button with JavaScript confirmation -->
                                <button onclick = "delete_details('<?php echo $row['Doctor_ID'];?>')">
                                    Delete
                                </button>
                            </td>
                        </tr>

                    <?php } ?>
            </tbody>
        </table>

        <!--Create button below the table-->
        <br>
        <a href="createdoctor.php">
            <center><button type="button">Create New doctor details</button></center>
        </a>
        <br>
        
</div>
    </body>
</html>