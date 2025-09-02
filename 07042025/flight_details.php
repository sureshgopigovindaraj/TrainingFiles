<?php
echo "<pre>";
$flights = file_get_contents("flights.json");
$flights = json_decode($flights,true);


// print_r($flights);

// establish connection
$host ="localhost";
$user_name = "root";
$pass = "";
$db_name = "php_mysql_connection";

$conn = mysqli_connect($host, $user_name, $pass, $db_name,"4306");

if($conn == false){
    echo "\nconnection error\n";
    return;

}
echo "\nconnected successfully\n";



$flight_details = [];


$i = 0;
foreach($flights as $flights_key => $flight){
    foreach($flight["via_flights"] as $key => $value){
        $flight_details[$i]["origin_airport_name"] = $value["origin_airport_name"];
        $flight_details[$i]["dest_airport_name"] = $value["dest_airport_name"];
        $flight_details[$i]["departure_datetime"] = $value["departure_date"]." ".$value["time_departure"];
        $flight_details[$i]["arrival_datetime"] = $value["arrival_date"]." ".$value["time_arrival"];
        $flight_details[$i]["airline_code"] = $value["airline_code"];
        $flight_details[$i]["layover_time"] = $value["layover_time"];
        $flight_details[$i]["travel_time"] = $value["travel_time"];
        $flight_details[$i]["flight_number"] = $value["flight_number"];
        $i++;
    }
}

// print_r($flight_details);


/*

// built  the query
$query = "insert into flight_details(origin_airport_name,dest_airport_name,departure_datetime,arrival_datetime,airline_code,layover_time,travel_time,flight_number) values";

foreach($flight_details as $main_key => $values){
    $query .="(";
    foreach($values as $key => $data){
        if(array_key_last($values) == $key){
            $query .= "'$data'";
            break;
        }
        $query .= "'$data',";
    }
    if(array_key_last($flight_details) == $main_key){
        $query .=");";
        break;
    }
    $query .="),";


}

// echo $query;


// query 
// $query = mysqli_real_escape_string($conn,$query);

// echo $query;

print_r($conn);


// script execution time
$start_time = strtotime("now");

// make the query insertion/
$result = mysqli_query($conn,$query);

$end_time = strtotime("now");

// query execution time
$exe_time= $end_time - $start_time;


$affects = mysqli_affected_rows($conn);

echo "\nrows $affects affected successfully\n";

// echo "$exe_time ";
echo "\nInsertion time",date("i\m : s : u \s",$exe_time);





// update the data on table
$name = mysqli_real_escape_string($conn,"N'orway");
$update_query = "update flight_details set origin_airport_name = '$name', dest_airport_name = 'Delhi', departure_datetime = '2025-08-25 00:00:00', arrival_datetime = '2025-08-25 12:00:00', airline_code = 'SG', layover_time = '1h 25min', travel_time = '12h 08min' ,flight_number = '1025' where flight_number = 1025;";


$update_result = mysqli_query($conn,$update_query);
if($update_result == false){
    echo "\nFailed to update row";

}else
echo "\nUpdated successfully";

$updated_affect = mysqli_affected_rows($conn);

echo "\nrow $updated_affect ok affected\n";
*/


// delete the record 

$delete_query = "delete from flight_details where origin_airport_name = 'New Delhi'";
$deleted_result = mysqli_query($conn,$delete_query);

$deleted_affect = mysqli_affected_rows($conn);
if($deleted_result == false){
    echo "Failed to delete row";
}else
echo "\nDeleted successfully";
echo "\n$deleted_affect ok row affected\n";

/*


// Select data using fetch_assoc

// $result_set = mysqli_query($conn, "SELECT * FROM flight_details;");


// $i= 0;
while($data = mysqli_fetch_assoc($result_set)){
    foreach($data as $key => $values){
        // if($i==0){
        //     echo $key."\t";     
        // }
        echo "$values\t";
    }
    echo "\n";
}



// Select data using fetch_all
$data = mysqli_fetch_all($result_set,MYSQLI_NUM);


foreach($data as $data_key => $values){
    foreach($values as $value){
        echo "$value\t";
    }
    echo "\n";
}










mysqli_close($conn);
*/







?>