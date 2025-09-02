<?php
    // Task to store the csv file data gathered from the user through form and store in databases
    echo "<pre>";
    // print_r($_FILES);
    if(!isset($_FILES["csvFile"])){
        setcookie("Message","FIle not found!⚠",time()+20,"index.php");
        header("location:index.php");
        die;
    }

    $fileType = $_FILES["csvFile"]["type"];
    $filePath = $_FILES["csvFile"]["tmp_name"];

    if(substr(strchr(strtolower($fileType),"/"),1) != "csv"){
        setcookie("Message","Wrong file format!❌",time()+20,"index.php");
        header("location:index.php");
        die;
    }
    //  
    $openCSV = fopen($filePath,"r");

    // Print the csv file data
    // while ($read_data = fgets($openCSV)) {
    //     print_r($read_data);
    // }
    

    // $read_data = explode(",",fgetcsv($openCSV));
    $read_data = fgetcsv($openCSV);
    $colCount = 5;

    if(count($read_data) != $colCount)
        die("Your csv column count and Database column count is differ!");
    
    // process the data
    // Method 1 
    // $formatData = "(";
    // while ($read_data = fgets($openCSV)) {
    //     $formatData .=$read_data."),(";
    // }
    // $formatData = substr($formatData,0,-2);
    // print_r($formatData);
    // but we want put " " for each data 

    // Method 2
    $formatData = "";
    while ($read_data = fgetcsv($openCSV)) {
        $formatData .= "('{$read_data[0]}','{$read_data[1]}','{$read_data[2]}','{$read_data[3]}','{$read_data[4]}'),";
    }
    $formatData = substr($formatData, 0 ,-1);
    // echo $formatData;
    

    // cURL implementation
    $crl = curl_init();
    $csvData = [
        "data" => $formatData,
    ];
    $curlData = [
        CURLOPT_URL => "http://localhost/php/Infi/05062025/task/server.php",
        CURLOPT_ENCODING => "",
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POSTFIELDS => $csvData,
    ];
    curl_setopt_array($crl, $curlData);
    $resultSet = curl_exec($crl);
    // print_r($resultSet);

    if ($resultSet == "success")
        setcookie("Message","Data stored Successfully!✔",time()+20,"index.php");
    else
        setcookie("Message","Failed to store data!⚠",time()+20,"index.php");

    header("Location:index.php");


?>