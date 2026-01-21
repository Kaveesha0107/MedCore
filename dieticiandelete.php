<?php
    include('config.php'); //connect to the database

    session_start();
    
    if(!isset($_SESSION['user_ID']) || $_SESSION['user_role'] !=='admin'){
        header("Location: home.php");
        exit();
    }
    

    //check if the doctor ID is provided in the URL

if (isset($_GET['id']))
{
    $dieticianID = $_GET['id'];
    $sqluid = "SELECT user_ID FROM dietitians WHERE  Dietitian_ID ='$dieticianID'";
    $resultuid=$con->query($sqluid);
    $result=$resultuid->fetch_assoc();
    $uid = $result['user_ID'];

    //Delete the details from the database
    $query = "DELETE FROM user WHERE user_ID = '$uid'";

    if (mysqli_query($con,$query))
    {
        header("Location: ./dieticianmanagement.php?message=details+deleted+successfully!"); //Redirect to the dashboard
        exit();
    }
    else
    {
        echo "Error deleting sdetails: ".mysqli_error($con);
    }  
}
else
{
    header("Location: home.php?error=No+details+ID+provided.");
    exit();
}

//close the database connection
mysqli_close($con);

?>