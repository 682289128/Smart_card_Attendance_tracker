<?php


// Step 1: Database connection
$server = "localhost";
$username = "root"; // Default for XAMPP
$password = ""; // Default is empty for XAMPP
$database = "attendance_db"; // Your database name

// Create a connection to the MySQL database
$connection=mysqli_connect($server, $username, $password, $database);

// Check if the connection was successful
if ($connection==false){
    die("Connection error: " . mysqli_connect_error());
}

else{
   echo "";
}