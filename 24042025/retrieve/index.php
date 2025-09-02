<?php
echo "<pre>";
$flights = file_get_contents("flights.json");

$flight = json_decode($flights,true);

// print_r($flight);
/*
echo "\n<h1>Onward </h1>";
print_r(isset($_COOKIE['onword']) ? $flight[$_COOKIE["onword"]] : "Please set cookie");
echo "\n <h1>Return </h1>";

print_r(isset($_COOKIE['return']) ? $flight[$_COOKIE["return"]] : "Please set cookie");
*/


session_name("cookie");
session_start();
// echo $_SESSION['onword'];
// echo "<br>";
// echo $_SESSION['return'];

echo "\n<h1>Onward </h1>";
print_r(isset($_SESSION['onword']) ? $flight[$_SESSION["onword"]] : "Please set Session ");
echo "\n <h1>Return </h1>";

print_r(isset($_SESSION['return']) ? $flight[$_SESSION["return"]] : "Please set Session");

if(!session_destroy())
{
    echo "Not destroyed";
}
else{ 
    echo "Destroyed";
    // setcookie("cookie","",0,"/");
}



?>