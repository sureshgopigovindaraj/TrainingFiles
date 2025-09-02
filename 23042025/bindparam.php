<?php

echo"<pre>";


$dsn = "mysql:host=localhost;dbname=practice;port=4306";
$userName = "root";
$password = "";

$conn = new PDO($dsn,$userName,$password);

$query = "INSERT INTO user_details VALUES(?,?,?)";


$stmt= $conn->prepare($query);
$id = 1;
$name = "suresh";
$age =20;



$stmt->bindParam(1,$id);
$stmt->bindParam(2,$name);
$stmt->bindParam(3,$age);

if($stmt->execute()){
    echo "inserted";
}

$query = "INSERT INTO user_details VALUES(:id,:name,:age)";
$stmt= $conn->prepare($query);

$id = 3;
$name = "prakash";
$age =21;



$stmt->bindParam("id",$id);
$stmt->bindParam("name",$name);
$stmt->bindParam("age",$age);


if($stmt->execute()){
    echo "inserted";
}

$id =12;
$name = 10;
$age =11;

$stmt->bindColumn(2,$id);
$stmt->bindColumn(3,$name);
$stmt->bindColumn(1,$age);


if($stmt->execute()){
    echo "inserted";
}









?>