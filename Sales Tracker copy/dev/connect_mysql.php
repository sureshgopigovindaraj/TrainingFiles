<?php

$host ="localhost";
$user_name = "root";
$pass = "";
$db_name = "sales_tracker";
$port = 4306;
$conn = mysqli_connect($host, $user_name, $pass, $db_name,$port);

if($conn == false){
    die("Database connection error!");
}



?>