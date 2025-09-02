<?php

// int 
$num1 = 10;

var_dump($num1);


$num1 = (int)"   2   0 ";

var_dump($num1);

$num1 = NAN;
var_dump($num1);

// $num1 = Infinity;

var_dump($num1);




// float
$num2 = 10.1;

var_dump($num2);


$num2 = 44;

var_dump($num2);

$num2 = 4.121212122121212121212121212121212121;   //15 digit after decimal

var_dump($num2);


$num2 = (float) 2;

var_dump($num2);

$num2 = (float) "3.67";

var_dump($num2);


var_dump( (double)"10.5");


//double also as a float

$num3 = (double)4.121212122121212121212121212121212121;

var_dump($num3);


//there is no byte,short, long like java datatype in php


//boolean

$num4 = true;

var_dump($num4);

$num4 = false;

var_dump($num4);

$num4 = (bool)"-01";    //0 only false 

var_dump($num4);

$num4 = (bool)5;    //above 0 is always true

var_dump($num4);

//String 

$num5 = "suresh";

var_dump($num5);
var_dump((int)$num5);



$num5 = '10';

var_dump($num5);

// array

$num6 = array(1,2);
var_dump($num6);

$num7 = array(3);
var_dump($num6);

$num8= $num6+$num7;
var_dump($num8);
print_r($num8);


//object



//null
$num9 = null;
var_dump($num9);


//Typecasting
print("Typecasting");

$a= "10.7";
$a1 = (int)$a;
$a2 = (float)$a;
$a3 = (double)$a;
$a4 = (bool)$a;
$a5 = (string)$a;
$a6 = (array)$a;
$a7 = (object)$a;


// $a = (unset)$a;

var_dump((int)$a);
var_dump((float)$a);
var_dump((double)$a);
var_dump((bool)$a);
var_dump((string)$a);
var_dump((array)$a);
var_dump((object)$a);

//operations
// . operator
var_dump($a1.$a2.$a3.$a4.$a5);
// +operator;

$a8 = "hel";
$a9 = "lo";
echo (int)$a8+(int)$a9;
// var_dump($a1+$a2+$a3+$a4+$a5+$a8); Unsupported operand types: float + string 

$a10 = null;

var_dump((int)$a10);
echo (int)$a10;



//Constant

const c1 = 10;
const c2 = 10.5;

var_dump(c1);
var_dump(c2);


$c3 = 10;

echo $c3;

$c4 = 500;

// const c4;

echo $c4;

define("C5",500);

echo C5;


$a;





// $$
$name = "suresh";
$suresh = 10;

// echo $$name;




static $a =1098;


// echo $a;

// final $b = 10;

//global variable

$g1 = 10;
$g2 = 20;

// print_r($GLOBALS);

function summa(){
    global $g1,$g2;
    $g1 = 5;
    $g2 = 3;
    echo $g1+$g2;



    $GLOBALS['g2'] = 800;
}

summa();

echo $g1;
echo $g2;





?>