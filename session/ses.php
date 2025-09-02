<?php

echo "<pre>";
// session_name("suresh");
session_start();

// echo session_id();

$_SESSION["name"]="suresh";

print_r($_SESSION);

setcookie("name","suresj",strtotime("now +1 minutes"));
print_r($_COOKIE);
print_r($_SERVER);
// echo date("d",strtotime("now +1 minutes"));
// session_unset();
// print_r($_SESSION);

// session_destroy();
// print_r($_SESSION);

?>