<?php

$con = new mysqli("localhost","root","","med core");

if($con->connect_error){
    die("Connection Failed " .$con->connect_error);
}
?>