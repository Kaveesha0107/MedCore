<?php
session_start();
//connecting the database
require 'config.php';

$enteredemail = $_POST['email'];
$enteredpwd =$_POST['password'];

//getting the user details from the database using the user entered email
$sqlemail ="SELECT * FROM user WHERE email = '$enteredemail'";

$resultemail = $con->query($sqlemail);

//checking whether the email is in the database
if($resultemail->num_rows> 0)
{
    $user = $resultemail->fetch_assoc();

    //check whether the password matches
    if (password_verify($enteredpwd, $user['password']))
    {
        //password is matched

        //store user information ithe session
        $_SESSION['user_ID'] = $user['user_ID'];
        $_SESSION['user_role'] = $user['role'];

        //redirect based on the role
        if($user['role'] == 'admin')
        {
            header("Location: admindashboard.php");
        }
        elseif($user['role']=='user')
        {
            header("Location: userdashboard.php");
        }
        elseif($user['role']=='doctor'){
            header("Location: doctordash.php");
        }
        elseif($user['role']=='dietician')
        {
            header("Location: Dieticiandash.php");
        }else{
            echo "<h1>404 EROR User Role Not Found</h1>";
        }
    }else{
        echo "Incorrect password";
    }
} else {
    echo "404 EROR Email is not found in the database";
}




?>