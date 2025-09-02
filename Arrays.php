<?php

//constant

$constval = "TamilMark";
$data = "TamilMark";

define("TAMILMARK",$constval);
$temparr = [1,2,3,4,"total"=> 4];

// echo $temparr[total];//undefined constant 
// echo $temparr[4];
// define("TAMILMARK","Name");

$studentDetails = [["studentID" => 1, "Name" => "Suresh" , "TamilMark" => 70, "EnglishMark" => 80],
["studentID" => 2, "Name" => "Gopi" , "TamilMark" => 90, "EnglishMark" => 40],
["studentID" => 3, "Name" => "Prakash" , "TamilMark" => 100, "EnglishMark" => 50],
["studentID" => 4, "Name" => "Udhaya" , "TamilMark" => 77, "EnglishMark" => 60],
["studentID" => 5, "Name" => "Nandha" , "TamilMark" => 95, "EnglishMark" => 90]
];


print_r($studentDetails);

echo $studentDetails[0][TAMILMARK];
echo $studentDetails[0][$data];

echo $studentDetails[1][TAMILMARK];





?>



