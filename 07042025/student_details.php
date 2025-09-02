<?php
echo"<pre>";

error_reporting(1);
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


$student_data = [
    [
        "first_name" => "arun",
        "last_name" => "krish",
        "email" => "arun.krish@example.com",
        "mobile_number" => "9871010101",
        "date_of_birth" => "11/02/1999",
    ],
    [
        "first_name" => "divya",
        "last_name" => "m",
        "email" => "divya.m@example.com",
        "mobile_number" => "9812233445",
        "date_of_birth" => "08/11/2001",
    ],
    [
        "first_name" => "ravi",
        "last_name" => "raj",
        "email" => "ravi.raj@example.com",
        "mobile_number" => "9988776655",
        "date_of_birth" => "23/05/1998",
    ],
    [
        "first_name" => "lakshmi",
        "last_name" => "v",
        "email" => "lakshmi.v@example.com",
        "mobile_number" => "9900112233",
        "date_of_birth" => "01/01/2000",
    ],
    [
        "first_name" => "john",
        "last_name" => "fernandez",
        "email" => "john.fernandez@example.com",
        "mobile_number" => "9798989898",
        "date_of_birth" => "14/03/1997",
    ],
    [
        "first_name" => "meena",
        "last_name" => "b",
        "email" => "meena.b@example.com",
        "mobile_number" => "9123456789",
        "date_of_birth" => "30/09/2002",
    ],
    [
        "first_name" => "kumar",
        "last_name" => "n",
        "email" => "kumar.n@example.com",
        "mobile_number" => "9988771122",
        "date_of_birth" => "25/12/1995",
    ],
];


// insert the data from array


foreach($student_data as $main_key => $values){
    $query = "insert into student_details values(";
    foreach($values as $key => $row){
        if(array_key_last($values) == $key)
        {
            $query .="'$row'";
            break;    
        }
        $query .="'$row',";
    }
    $query .= ");";
    mysqli_query($conn,$query);
    // echo "\n".mysqli_affected_rows($conn)."\n";
    // echo "row $main_key inserted sucessfully\n";
    $affect = mysqli_affected_rows($conn);
    echo "query $affect affected\n";
}





$result_set = mysqli_query($conn,"select * from student_details;");

// get data from result_set

$students_details = mysqli_fetch_all($result_set,MYSQLI_ASSOC);

echo "first_name\tlast_name \temail_address \t\t\t\tmobile_number \t\tdob \n";
foreach($students_details as $key => $values){
    foreach($values as $col_name => $row_data){
        echo "$row_data","\t\t";
    }
    echo "\n";
}


?>