<?php

//Arrays

//indexed array
$a= ['a','b','c'];

print_r($a);    //Op

echo $a[0]."<br>";

// print($a); error

var_dump($a);

implode($a);



echo "<br>";


//associate array

echo "associate array";
$b = ["a"=>1 , "b"=> 2];
print_r($b);
echo "<br>";

echo $b['a'];
echo "=========\n";


//print() we should give one argument 

// echo ;

echo "val ",print_r([1,2,3,4]);


$temp = sprintf("Hellow is %s world is %d","world",10);
echo $temp;

// $temp = echo "Something";
?>