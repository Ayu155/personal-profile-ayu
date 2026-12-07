<?php
$servername="localhost";
$username="root";
$password="";
$dbname="personal_profile";

// Create Connetion
$conn= new mysqli ($servername, $username, $password, $dbname);

// Check Connection
if ($conn->connect_error){
    die("connetion failed:" .$conn->connect_error);
}
// echo "Conneted Succesfully";

