<?php
$servername = "localhost"; 
$username = "root";        
$password = "";            
$dbname = "manula_driving_school"; 


$link = new mysqli($servername, $username, $password, $dbname);


if ($link->connect_error) {
   
    die("Database connection failed: " . $link->connect_error);
}


?>