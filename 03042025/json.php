<?php


$arr = array(
    "name" => "suresh",
    "ID" => "2ncs",
    "Mark1" =>10,
);
$jsonArr = json_encode($arr);

print_r($jsonArr);

var_dump($jsonArr);


echo $jsonArr[-16];



?>