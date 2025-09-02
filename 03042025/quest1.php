<?php
// 1) Assign and Print all the passenger alone on sperate variable?

require_once("jsonData.php");

// print_r($airlinedata);

$passengers = [];
foreach($airlinedata as $indexdata){
    if(array_key_exists("passengers",$indexdata)){
        foreach($indexdata as $key => $passengerDatas){
            if(strcmp($key,"passengers") == 0){
                foreach($passengerDatas as $passengerData)
                    array_push($passengers,($passengerData["first_name"]." ".$passengerData["last_name"]));
            
            } 
        }
    }

}

print_r($passengers);



?>