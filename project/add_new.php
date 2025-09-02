<?php
// echo"<pre>";
include("connect_mysql.php");
// print_r($_POST);

if(empty($_POST) or count($_POST)<4){
    // echo ("No data");
    return;
}


$airline_code = $_POST["airline_code"];
$flight_number = $_POST["flight_number"];
$from_airport = $_POST["from_airport"];
$to_airport = $_POST["to_airport"];
$base_fare = $_POST["base_fare"];
$tax = $_POST["tax"];
$depart_date = $_POST["depart_date"];
$depart_time = $_POST["depart_time"];
$arrival_date = $_POST["arrival_date"];
$arrival_time = $_POST["arrival_time"];






// update data from exists row of data
if(isset($_POST['via_flight_id'])){
    $via_flight_id = $_POST['via_flight_id'];
    $update_query = "UPDATE via_flights 
    SET 
    r_airline_id = (SELECT airline_id FROM airline_details WHERE airline_code ='$airline_code'),
    r_flight_id = (SELECT flight_id FROM flight_details WHERE flight_number = '$flight_number'), 
    from_airport = (SELECT airport_id FROM airport_details WHERE airport_code = '$from_airport'), 
    to_airport = (SELECT airport_id FROM airport_details WHERE airport_code = '$to_airport'),
    departure_date = '$depart_date', 
    departure_time =  '$depart_time',
    arrival_date = '$arrival_date',
    arrival_time = '$arrival_time', 
    base_fare ='$base_fare', 
    tax = '$tax'  
    WHERE 
    via_flight_id =$via_flight_id";


    // echo "<br><br>",$update_query;
    mysqli_query($conn,$update_query);
    goto homepage;

}



$add_query = "INSERT INTO via_flights(r_airline_id,r_flight_id,from_airport,to_airport,departure_date,departure_time,arrival_date,arrival_time,base_fare,tax)VALUES((SELECT airline_id FROM airline_details WHERE airline_code ='$airline_code'),(SELECT flight_id FROM flight_details WHERE flight_number = '$flight_number'),(SELECT airport_id FROM airport_details WHERE airport_code = '$from_airport'),(SELECT airport_id FROM airport_details WHERE airport_code = '$to_airport'),'$depart_date','$depart_time','$arrival_date','$arrival_time','$base_fare','$tax');";

// $add_query = mysqli_real_escape_string($conn,$add_query);

$resutl_set = mysqli_query($conn,$add_query);










echo $add_query;

homepage:
header("Location:http://localhost/php/Infi/project/admin_page.php");


?>