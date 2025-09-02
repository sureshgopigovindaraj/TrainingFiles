<?php
echo "<pre>";
// 8. Calculate Layover Time for a Given Connecting Flight
$flights = file_get_contents("flights.json");
$flights = json_decode($flights, 1);

include("quest7.php");

// print_r($flights[9]);

$input = 545;

$basic_data = [];

foreach($flights as $flight_key => $flight){
    foreach($flight["via_flights"] as $key => $flight_details){
        $basic_data[$flight_key]["flight_number"][] =  $flight_details["flight_number"];
        $basic_data[$flight_key]["stop"]=$key;
        $basic_data[$flight_key]["desitionation"] = $flight_details["dest_airport_code"];
        // $destination = ;

    }
}

// print_r($basic_data);

for($i = 0; $i < count($basic_data) ; $i++){
    if(in_array($input,($basic_data[$i]["flight_number"]))){
        // echo "yes";
        if($basic_data[$i]["stop"] == 0)
        {
            echo "No stops";
            break;
        }
        echo "stop ". $basic_data[$i]["stop"]."(".$basic_data[$i]["desitionation"] .") - " . $flight_time[$i]["layover_time"];
        echo "\n";
        // break;
    }
}




?>