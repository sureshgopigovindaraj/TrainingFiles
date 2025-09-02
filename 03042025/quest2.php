<?php
// 2) Based on above data replace the airline_code from second json
require_once("jsonData.php");


foreach($airlinedata as $airKey => $indexArr){
    foreach($indexArr as $key => $data){
        if($key == 'airline_code')
        {
            foreach($airlineCodeData as $codeValue){
                    foreach($codeValue as $codeKey => $value){
                        if($codeKey == $data)
                        {
                            $airlinedata[$airKey][$key] = $value;
                        }
                    }
            }
        }
    }
}

print_r($airlinedata);





?>