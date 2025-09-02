<?php
echo "<pre>";
// 9. Sort Flights by Fastest Travel Time
include("quest2.php");

$flights = file_get_contents("flights.json");
$flights = json_decode($flights, 1);

// print_r($flights);



$total_travel_time =[];

for($i =0 ; $i < count($timeArr) ; $i++){
    $total_travel_time[] = $timeArr[$i]["total_travel_time"];
}

// print_r($total_travel_time);

sort($total_travel_time);

echo "\nSorted array\n";

print_r($total_travel_time);

$total_travel_time = array_unique($total_travel_time);

echo "\nSorted Unique time array\n";

print_r($total_travel_time);


print("\nFastest Travel Time:".$total_travel_time[0]);



?>