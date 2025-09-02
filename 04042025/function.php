<?php

echo "<pre>";



$a =10;

function add()
{
    // global $a;
    $a = $GLOBALS['a'];
    $b= 20;
    $c = $a+ $b;

    echo $c;

    echo $GLOBALS['a'];

}

// echo $GLOBALS['b'];

add();


ad11d();



function ad11d()
{
    // echo 10+20;
    global $b;
    $b =50;
}

echo $b;

echo $GLOBALS['b'];

//function with return type

function sub(){
    return ("\n". 10);
}

echo sub();



function mul($a , $b ){
    return "\n". $a * $b;
}


echo mul(10,5);





//static variable  - is same as global but used in class like oops concept
static $f = 10;

function div(){
    static $e =10;
    echo $e;
    // echo $f;
}


div();


// echo $e;

foreach($GLOBALS as $var => $value){
    echo "$var = $value \n";
}



// date_default_timezone_set("Asia/kolkata");

// $date = date("Y-m-D H:i :s");

// $date = date_create("10/03/205 10:00:00");
// strtotime("+5 hours 30 minutes",$date);

// echo $date;

echo date_default_timezone_get();



?>