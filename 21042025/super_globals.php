<?php
// 21-04-2025
// $GLOBALS
/*
$airline_code = "GK";
function airline(){
    $airline_code = $GLOBALS['airline_code'];
    $airline_code = "AI";

    echo $airline_code;
}


airline();

echo $airline_code;




// $_SERVER
print_r($_SERVER);
print_r($_SERVER['HTTP_CONNECTION']);


*/



// $_POST
echo "<br>POST<br>";
if(!empty($_POST)){
    print_r($_POST);
}



// $_GET
echo "<br>GET<br>";
if(!empty($_GET)){
    print_r($_GET);
}


// $_REQUEST
echo "<br>REQUEST<br>";
print_r($_REQUEST);



// $_COOKIE

print_r($_COOKIE);


?>