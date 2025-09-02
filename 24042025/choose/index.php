<?php

$onword = rand(0,24);
$return = random_int(25,54);

/*
setcookie("onword",$onward,(time()+600),"/php/Infi/24042025/retrieve/");
setcookie("return",$return,(time()+600),"/php/Infi/24042025/retrieve/");

*/

// using session
session_name("cookie");
session_start();
echo session_name();
// echo session_id();


$_SESSION['onword'] = $onword;
$_SESSION['return'] = $return;

echo $_SESSION['onword'];   
echo "<br>";
echo $_SESSION['return'];



?>