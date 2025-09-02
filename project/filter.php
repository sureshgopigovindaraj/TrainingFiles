<?php


if(empty($_POST['source']) and empty($_POST['destination'])){
    return;
}
$source= $_POST['source'];
$destination = $_POST['destination'];
$date = $_POST['date'];

// print($date);

$search_query = "SELECT via_flight_id,
airline_name,
airline_code,
flight_number,
s.airport_code AS source_code,
s.city AS source,
d.airport_code AS dest_code,
d.city AS dest,
departure_date,
departure_time,
arrival_date,arrival_time,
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
vf.to_airport = d.airport_id 
WHERE 
LCASE(s.city) 
LIKE '%$source%' 
AND
LCASE(d.city) LIKE '%$destination%'
AND
departure_date > '$date';";


$result_set = mysqli_query($conn,$search_query);

$data = mysqli_fetch_all($result_set,MYSQLI_ASSOC);


?>