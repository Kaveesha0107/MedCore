<?php
    require 'config.php';

    session_start();

    if(!isset($_SESSION['user_ID']) || $_SESSION['user_role'] !=='user'){
        header("Location: home.php");
        exit();
    }
    $userID=$_SESSION['user_ID'];


    if (isset($_GET['session_ID']) && isset($_GET['action']) && $_GET['action'] == 'create'){

        $sessionID=$_GET['session_ID'];
        
        $updatesession = "UPDATE workingsessions SET status='booked' WHERE session_ID ='$sessionID'";

        $createappointment="INSERT INTO appointments (user_ID,session_ID,status) VALUES ('$userID','$sessionID','open')";

        $con->query($updatesession);
        $con->query($createappointment);
    }

    if (isset($_GET['session_ID']) && isset($_GET['action']) && $_GET['action'] == 'edit'){

        $sessionID=$_GET['session_ID'];
        $updateaID=$_GET['appoint_ID'];
        $sqloldsessionid="SELECT * FROM appointments WHERE appoint_ID ='$updateaID'";
        $resultold=$con->query($sqloldsessionid);
        $result=$resultold->fetch_assoc();

        $oldsessionID= $result['session_ID'];

        $updateapoint = "UPDATE appointments SET session_ID='$sessionID' WHERE appoint_ID ='$updateaID'";

        $updateoldsession="UPDATE workingsessions SET status='open' WHERE session_ID='$oldsessionID'";

        $updatesession = "UPDATE workingsessions SET status='booked' WHERE session_ID ='$sessionID'";

        $con->query($updateapoint);
        $con->query($updateoldsession);
        $con->query($updatesession);

        header("Location:userdashboard.php");
    }

    if (isset($_GET['appoint_ID']) && isset($_GET['action']) && $_GET['action'] == 'delete'){

        $sessionID=$_GET['session_ID'];
        $deleteaID=$_GET['appoint_ID'];


        $updatesession="UPDATE workingsessions SET status='open' WHERE session_ID='$sessionID'";

        $deleteapoint = "DELETE FROM appointments WHERE appoint_ID='$deleteaID'";

        $con->query($deleteapoint);
        $con->query($updatesession);

        header("Location:userdashboard.php");
    }

    

    $con->close();
?>