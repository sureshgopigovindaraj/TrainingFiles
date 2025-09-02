<?php
// 5) form an array like below?
// EG : ['DEL-LHR'] = [0] Priya Sharma ...


include_once("jsonData.php");


$newArr = [];
foreach($airlinedata as $indexArr){
    $new_key = $indexArr['departure_airport']."-".$indexArr['arrival_airport'];
    foreach($indexArr as $key1 => $values)
    {
        if($key1 == 'passengers'){
            foreach($values as $value){
                $pass_name = $value['first_name']." ".$value['last_name'];
                $newArr[][$new_key] = $pass_name;
            }
        }
    }
}



print_r($newArr);



?>