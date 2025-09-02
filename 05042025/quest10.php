<?php
echo "<pre>";
// 10 .Sort Flights by Cheapest Fare


$flights = file_get_contents("flights.json");
$flights = json_decode($flights, 1);

// print_r($flights);


// function my_sort($a, $b) {
//     echo "a : $a <br>B : $b <br>";
//     if ($a == $b) return 0;
//     return ($a < $b) ? -1 : 1;
// }
  
// $a = array(4, 2, 8, 6);

// print_r($a);

// usort($a, "my_sort");
  
// foreach($a as $key => $value) {
//     echo "[" . $key . "] => " . $value;
//     echo "<br>";
// }


$flight_fare = [];
foreach($flights as $flight_key => $flight){
    $flight_fare[$flight_key] = $flight["base_fare"]+$flight["tax"];
}

// print_r($flight_fare);


function sort_fare($a,$b){
    if($a == $b) return 0;
    return ($a < $b) ? -1 : 1;
}

usort($flight_fare,"sort_fare");


// print_r($flight_fare);
echo "\ncheapest flight fare : ",$flight_fare[0];



?>