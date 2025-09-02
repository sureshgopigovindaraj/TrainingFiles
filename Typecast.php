<?php

// 1 int to string
$tempInt = 10;

$inttoStr= (string)$tempInt;
var_dump($inttoStr);


// 2 String to int 

$int = "10";

$strtoint = (int)$int;

echo $strtoint;
var_dump($strtoint);


//String to float
$float = "10.0943";

$strtofloat = (float)$float;

echo $strtofloat;
var_dump($strtofloat);

//Float string to int

$strtoint1 = (int)$float;
var_dump($strtoint1);


//String int with string
$strWithiInt = "0 10 0 0 Data 20";

var_dump((int)$strWithiInt);


//String first int last
$strWithiInt1 = "data 10";
var_dump((int)$strWithiInt1);

//String add using +
$num1 = 10;
$str1 = " values";

// $addStr = $num1 + $str1;
// echo $addStr;

// var_dump($addStr);

// $addStrInt = $str1 + $num1;

// echo $addStrInt;

// var_dump($addStrInt);



$int1 = 5;
$int2 = 5;

echo $int1.$int2;
echo "\n\n\n";

$str2 = "10 hello";
$str3 ="20 world";

// echo $str2 + $str3."\n";

// (boolean)
echo (double)10;


$str2= "10";
$str3 = "20";

echo $str2+$str3;



?>