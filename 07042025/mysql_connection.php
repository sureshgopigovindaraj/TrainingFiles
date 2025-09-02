<?php
echo "<pre>";

$host ="localhost";
$user_name = "root";
$pass = "";
$db_name = "infi";
// make a connection
$conn = mysqli_connect($host, $user_name, $pass, $db_name,"4306");

if($conn == false){
    echo "db connection error";
    die;
}
print_r($conn);



// execute the query
$result = mysqli_query($conn,"SELECT * FROM BITVAL;");
print_r($result);




$affect = mysqli_affected_rows($conn);
echo "\naffected $affect\n";




// display mysql error
// $error = mysqli_error($conn);
// echo "errors . $error";




// check how many rows in table 
$num_of_rows = mysqli_num_rows($result);

echo "number of rows in bitval : ",$num_of_rows,"\n";








// get table data with associate key

// while($row = mysqli_fetch_assoc($result)){
//     print_r($row);
// }

// get table data with values only
/*
$data = mysqli_fetch_array($result);

print_r($data);
*/




// get all data with associate key in single array
// $total_data = mysqli_fetch_all($result,MYSQLI_ASSOC);
$total_data = mysqli_fetch_all($result,MYSQLI_NUM);

print_r($total_data);





// close the connection

$result = mysqli_close($conn);

if($result){
    echo "closed successfully\n";
}
else{
    echo "Not closed";
}


print_r($conn);


?>