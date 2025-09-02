<?php

// 4. Create a Simplified Array from Flight Data
echo "<pre>";

// include quest2.php file for get total_travel_time
include_once("quest2.php");

$flights = file_get_contents("flights.json");
$flights = json_decode($flights, 1);

// print_r($flights);

$simple_flight_data = [];

foreach($flights as $flight_key => $flight)
{
    $simple_flight_data[$flight_key]["airline"] = $flight["via_flights"][0]["airline_code"];
    $simple_flight_data[$flight_key]["flight_number"] = $flight["via_flights"][0]["flight_number"];
    $simple_flight_data[$flight_key]["source"] = $flight["origin_airport_code"];
    $simple_flight_data[$flight_key]["destionation"] = $flight["dest_airport_code"];
    $simple_flight_data[$flight_key]["departure_time"] = $flight["time_departure"];
    $simple_flight_data[$flight_key]["arrival_time"] = $flight["time_arrival"];
    $simple_flight_data[$flight_key]["total_arrival_time"] = $timeArr[$flight_key]["total_travel_time"];
    if($flight["stops"] == 0){
        $simple_flight_data[$flight_key]["stops"] = "Non-stop";
    }
    elseif($flight["stops"] == 1){
        $simple_flight_data[$flight_key]["stops"] = "1 Stop";
    }
    elseif($flight["stops"] == 2){
        $simple_flight_data[$flight_key]["stops"] = "2 Stops";
    }
    $simple_flight_data[$flight_key]["number_of_stops"] = (array_key_last($flight["via_flights"])+1);
    $simple_flight_data[$flight_key]["total_fare"] = $flight["passenger_fare"][0]["base_fare"] + $flight["passenger_fare"][0]["tax"];
    $simple_flight_data[$flight_key]["base_fare"] = $flight["passenger_fare"][0]["base_fare"];
    $simple_flight_data[$flight_key]["tax"] = $flight["passenger_fare"][0]["tax"];
}


print_r($simple_flight_data);


?>