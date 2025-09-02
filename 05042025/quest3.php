<?php
echo "<pre>";
// 3. Group Flights by Number of Stops

$flights = file_get_contents("flights.json");
$flights = json_decode($flights, 1);

// print_r($flights);

// print_r($flights[10]);
$stops =[];
foreach($flights as $flight_key => $flightArr)
{
    $stops[array_key_last($flightArr["via_flights"])][] = "flight ". $flight_key+1;

}


print_r($stops);



?>