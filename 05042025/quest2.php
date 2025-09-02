<?php
echo "<pre>";
// 2 .Calculate layover time, travel time for each segment and total travel time for given below data: 

$flights = file_get_contents("flights.json");
$flights = json_decode($flights, 1);

// print_r($flights);



// $flightArr = $flights[9];
// print_r($flightArr);




$timeArr = [];


date_default_timezone_set("UTC");



foreach($flights as $flightkey => $flightArr)
{
    $layover_stamp =0;
    $arrival_time = 0;
    $i =0 ;

    foreach($flightArr["via_flights"] as $key => $values){

    //find the travel time
    $depature_details = $values["departure_date"]." ".$values["time_departure"];
    $arrival_details = $values["arrival_date"]." ".$values["time_arrival"];

    $arrival_stamp = strtotime($arrival_details);

    $depature_stamp  = strtotime($depature_details);
    $travel_stamp = $arrival_stamp - $depature_stamp ;


    $timeArr[$flightkey][$key]["travel_time"] = date("H:i",$travel_stamp);


    // find layover time

    if($i >0){
        $layover_stamp += $depature_stamp - $arrival_time;
    }


    $arrival_time = $arrival_stamp;


    $i++;
    }
    $timeArr[$flightkey]["layover_time"] = date("H:i",$layover_stamp);


    // Find total travel_time
    $final_depature_time = $flightArr["via_flights"][array_key_first($flightArr["via_flights"])]["departure_date"]." ".$flightArr["via_flights"][array_key_first($flightArr["via_flights"])]["time_departure"];
    $final_arrival_time = $flightArr["via_flights"][array_key_last($flightArr["via_flights"])]['arrival_date']." ".$flightArr["via_flights"][array_key_last($flightArr["via_flights"])]['time_arrival'];

    $final_depature_obj = date_create($final_depature_time);
    $final_arrival_obj = date_create($final_arrival_time);
    // find difference of an date objects
    $diff_date = date_diff($final_arrival_obj,$final_depature_obj);

    // Stores in array
    $timeArr[$flightkey]["total_travel_time"] = $diff_date->format("%Hh %im");


}



// print_r($timeArr);



?>