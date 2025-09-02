<?php
echo "<pre>";
$flights = file_get_contents("flights.json");
$flights = json_decode($flights, 1);

// print_r($flights);


// part 01
$airline_group = [];

foreach($flights as $flights_key => $flight){
    foreach($flight["via_flights"] as $key => $values){
        $airline_group[$values["airline_code"]][] = "flight".$flights_key+1;
    //     $airline_group[$values["airline_code"]]['airline_name'] = $values['airline_name'];
    //     $stops_with_airline['airport_code'][] = $values['origin_airport_details']['airport_code'];
    //     $stops_with_airline['airport_name'][] = $values['origin_airport_details']['airport_name'];
    //     $stops_with_airline['city_name'][] = $values['origin_airport_details']['city_name'];
    //     $stops_with_airline['country_name'][] = $values['origin_airport_details']['country_name'];
        
    //     $stops_with_airline['airport_code'][] = $values['dest_airport_details']['airport_code'];
    //     $stops_with_airline['airport_name'][] = $values['dest_airport_details']['airport_name'];
    //     $stops_with_airline['city_name'][] = $values['dest_airport_details']['city_name'];
    //     $stops_with_airline['country_name'][] = $values['dest_airport_details']['country_name'];
        $stops_with_airline['flight_number'][] = $values['flight_number']." ".$values['airline_name'];
        // $stops_with_airline['airline_name'][] = $values['airline_name'];


    }
}

print_r($airline_group);
array_unique($stops_with_airline['flight_number'],SORT_STRING);
sort($stops_with_airline['flight_number']);
print_r($stops_with_airline);



// part 02

$stops_group =[];
foreach($flights as $flights_key => $flight){
    $stops_group[$flight["stops"]][] = "flight". $flights_key;
}

print_r($stops_group);


?>