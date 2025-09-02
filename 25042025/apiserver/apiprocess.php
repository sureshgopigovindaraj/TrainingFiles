<?php

    // Random api keys
    $apiKeys = ["abcd1234","1234abcd","lamda4567","jacksparaw"];
    $userApi = $_SERVER["HTTP_API_KEY"];

    //validate the authendication
    if(!in_array($userApi,$apiKeys)){
        die("API is not matching");
    }

    // To check data is not empty
    if(empty($_POST) | !isset($_POST['data']) | !isset($_POST['action'])| empty($_POST['data']) | empty($_POST['action'])){
        die("There is no data");
    }

    $data = json_decode($_POST['data'],1);
    $action = $_POST['action'];

    if(empty($data['from']) | empty($data['to']) | empty($data['date']) | empty($action)){
        die("Please apply filter");
    }

    if($action != 'filter'){
        die("Wrong form data");
    }

    // Connect db
    $host = "localhost";
    $userName = "root";
    $password = "";
    $dbName = "php_mysql_connection";
    $port = 4306;

    $conn = new mysqli($host, $userName, $password, $dbName,$port);

    if($conn->connect_error){
        die("Connection Error".($conn->connect_error));
    }

    // Store user Values in variable
    $from = $data['from'];
    $to = $data['to'];
    $date = $data['date'];
    if(strtotime("now")> strtotime($date)){
        echo json_encode([]);
        die;
    }


    $query = "SELECT * FROM flight_details WHERE origin_airport_name LIKE '%$from%' AND dest_airport_name LIKE '%$to%' AND  departure_datetime LIKE '%$date%';";
    $result = $conn->query($query);

    $data = $result->fetch_all(MYSQLI_ASSOC);
    echo json_encode($data);
    $conn->close();

?>