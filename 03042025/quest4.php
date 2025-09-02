<?php
// 4) Append the respective airline code before thier ticket number?
require("jsonData.php");

foreach($airlinedata as $key => $indexArr){
    foreach($indexArr as $key1 => $values){
        if($key1 == "passengers"){
            foreach($values as $key2 => $value){
                $temp = $value['ticket_number'];
                $airlinedata[$key][$key1][$key2]['ticket_number'] = $indexArr['airline_code'].$temp;
            }
        }
    }
}


print_r($airlinedata);




?>