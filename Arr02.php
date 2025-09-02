<?php


echo "<pre>";
$a = [10,20,30];

$a[] = 100; 
print_r($a);


$re = array_push($a,40,50,60);
// array_push($a);
// $a[] = [70,80];


print_r($a);

echo $re;


$a[10] = 500;

echo count($a);

$a[] = 510;

$a[8] = 520;
print_r($a);


// echo $a[7];      Warning

$a[] = "top";

print_r($a);











?>