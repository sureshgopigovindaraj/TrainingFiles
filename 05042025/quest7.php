<?php
echo "<pre>";
$flights = file_get_contents("flights.json");
$flights = json_decode($flights, 1);

// print_r($flights);

// echo array_search("AI202",$flights[9]);

$flight_time = [];

date_default_timezone_set("UTC");

foreach($flights as $flight_key => $flight){
    $total_stops = array_key_last($flight["via_flights"]);
    // echo $total_stops;
    if($total_stops != 0)
    {
        foreach($flight["via_flights"] as $key => $data){
            // $departure_next = "";
            for($i = 0 ; $i < $total_stops ; $i++){
                $arrival_current = $data["arrival_date"]." ". $data["time_arrival"];
                $departure_next = $flight["via_flights"][$i+1]["departure_date"]." ". $flight["via_flights"][$i+1]["time_departure"];
                
                $arrival_current = strtotime($arrival_current);
                $departure_next = strtotime($departure_next);

                $layover_time = date("H:i",($departure_next - $arrival_current));

                $flight_time[$flight_key]/*[$data["dest_airport_details"]["airport_name"]]*/["layover_time"] = $layover_time;
            
            }
            break;
            
        }
    } 
}


// print_r($flight_time);


?>