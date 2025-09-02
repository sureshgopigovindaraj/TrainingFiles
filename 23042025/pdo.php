<?php
echo"<pre>";


$dsn = "mysql:host=localhost;dbname=practice;port=4306";
$userName = "root";
$password = "";

$conn = new PDO($dsn,$userName,$password);
$conn->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);

print_r($conn);


$query = "SELECT * FROM register_data;";

// $stmt = $conn->prepare($query);

// $table = "register_data";

// $stmt->bindParam(1,$table);

// if($stmt->execute()){
//     echo "success";
// }

$stmt = $conn->query($query);

$data = $stmt->fetch(PDO::FETCH_ASSOC)["user_id"];
print_r($data);



include("C:\\xampp\htdocs\php\Infi\Sales Tracker\dev\config\connect_mysql.php");
$totalSalesQuery = "SELECT SUM(count) AS total_sales, COUNT(order_id) AS total_orders, COUNT(DISTINCT(r_customer_id)) AS customers, SUM(total_price) AS revenue  FROM order_details;";
$resultSet = $conn->query($totalSalesQuery);
$data = $resultSet->fetch(PDO::FETCH_ASSOC);
print_r($data);

/*


$dataObj = $conn->query($query);
print_r($dataObj);

$data = $dataObj->fetchAll(PDO::FETCH_ASSOC);
print_r($data);



$query = "SELECT * FROM user_details;";


$conn->query($query);

print_r($dataObj);

// $data = $dataObj->fetch()


*/

?>