<?php
echo "<pre>";
// 5. Group Flights by Stops and Count Airlines

$flights = file_get_contents("flights.json");
$flights = json_decode($flights, 1);

// print_r($flights[9]);


$stops_with_airline = [];
foreach($flights as $flight_key => $flight){
    foreach($flight["via_flights"] as $key => $segment){
        $stops_with_airline[$flight["stops"]][] =$segment["airline_name"]; 
   
    }
}
foreach($stops_with_airline as $key => $data){
    $stops_with_unique_airline["stop :". $key] ="Airline: " . count(array_unique($data));
}


print_r($stops_with_unique_airline);





//in below functions we should give atleast one argument
// print_r();
// print();
// echo ;

?>