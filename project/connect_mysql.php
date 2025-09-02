<?php


$host ="localhost";
$user_name = "root";
$pass = "";
$db_name = "flights";
$conn = mysqli_connect($host, $user_name, $pass, $db_name,"4306");

if($conn == false){
    die("Database connection error!");
}



?>