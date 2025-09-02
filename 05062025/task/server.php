<?php
    if(!isset($_POST["data"]))
        die("Server Error");

    $data = $_POST["data"];
    
    $host = "localhost";
    $port = 4306;
    $dbname = "practice";
    $userName = "root";
    $password = "";
    $dsn = "mysql:host=$host;port=$port;dbname=$dbname;";
    
    $conn = new PDO($dsn, $userName, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
    
    $query = "INSERT INTO employee values ".$data.";";
    // print_r($query);
    if(!$conn -> query($query))
        echo "Mysql insertion error";
    echo "success";
?>