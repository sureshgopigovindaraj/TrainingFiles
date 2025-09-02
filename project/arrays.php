<?php


// get airline data
$airline_query ='SELECT airline_code, airline_name FROM airline_details;';
$airline_result = mysqli_query($conn,$airline_query);
$airline = mysqli_fetch_all($airline_result,MYSQLI_ASSOC);


// get airport data
$airport_query ='SELECT airport_code, city FROM airport_details;';
$airport_result = mysqli_query($conn,$airport_query);
$airport = mysqli_fetch_all($airport_result,MYSQLI_ASSOC);


$flight_query = 'SELECT 
flight_number,
airline_code 
FROM 
flight_details AS fd 
LEFT JOIN 
airline_details as ad 
ON
fd.r_airline_id = ad.airline_id
;';

$flight_result = mysqli_query($conn,$flight_query);
$flight = mysqli_fetch_all($flight_result,MYSQLI_ASSOC);






// List out data
$query = 'SELECT via_flight_id,
airline_name,
airline_code,
flight_number,
s.airport_code AS source_code,
s.city AS source,
d.airport_code AS dest_code,
d.city AS dest,
departure_date,
departure_time,
-- concat(departure_date," ",departure_time) AS dep_time,
arrival_date,
arrival_time,
-- concat(arrival_date," ",arrival_time) AS arr_time,
base_fare,
tax,
base_fare+tax AS price 
FROM via_flights AS vf 
LEFT JOIN 
airline_details AS air_detail 
ON 
vf.r_airline_id = air_detail.airline_id 
LEFT JOIN 
flight_details AS fd 
ON 
vf.r_flight_id = fd.flight_id 
LEFT JOIN airport_details AS s 
ON vf.from_airport = s.airport_id 
LEFT JOIN 
airport_details AS d 
ON 
vf.to_airport = d.airport_id;';
$result_set = mysqli_query($conn,$query);



$data = mysqli_fetch_all($result_set,MYSQLI_ASSOC);
foreach($data as $key => $val){
    $depart = strtotime($val['departure_date']." ".$val['departure_time']);
    $arrival = strtotime($val['arrival_date']." ".$val['arrival_time']);
    
    
    
    $data[$key]['travel_time'] = date("d\d H\h i\m",$arrival-$depart);

}


// print_r($data);







?>