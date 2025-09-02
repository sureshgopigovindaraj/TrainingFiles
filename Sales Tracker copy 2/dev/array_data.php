<?php
include_once("config/connect_mysql.php");
session_start();

// echo"<pre>";


// category product array 
$category_query = "SELECT * FROM product_category ORDER BY category;";
$resultSet = $conn->query($category_query);

$category_data = $resultSet->fetchAll(PDO::FETCH_ASSOC);



if(isset($_SESSION['role'])){
    if($_SESSION['role'] == 'admin'){
        unset($_SESSION['user_id']);
    }
}

$userId = isset($_SESSION['user_id'])? $_SESSION['user_id']:null;
$profitPercentage=23;

// $userId = 3;
// Array data for salesperson
if($userId!=null){
    // total sales count for 
    $totalSalesQuery = "SELECT SUM(count) AS total_sales FROM order_details WHERE r_user_id = ?;";
    $stmt = $conn->prepare($totalSalesQuery);
    $stmt->bindParam(1,$userId);
    $stmt->execute();
    $summary_data['total_sales'] = $stmt->fetch(PDO::FETCH_COLUMN);
    
    // Total orders
    
    $totaOrderQuery = "SELECT COUNT(order_id) AS total_orders FROM order_details WHERE r_user_id = ?;";
    $stmt = $conn->prepare($totaOrderQuery);
    $stmt->bindParam(1,$userId);
    $stmt->execute();
    $summary_data['total_orders'] = $stmt->fetch(PDO::FETCH_COLUMN);
    
    // Total customers
    
    
    $customersQuery = "SELECT COUNT(DISTINCT(r_customer_id)) AS customers FROM order_details WHERE r_user_id = ?;";
    $stmt = $conn->prepare($customersQuery);
    $stmt->bindParam(1,$userId);
    $stmt->execute();
    $summary_data['customers'] = $stmt->fetch(PDO::FETCH_COLUMN);

    
    // Total revenue


    $revenueQuery = "SELECT SUM(total_price) AS revenue FROM order_details WHERE r_user_id = ?;";
    $stmt = $conn->prepare($revenueQuery);
    $stmt->bindParam(1,$userId);
    $stmt->execute();
    $summary_data['revenue'] = $stmt->fetch(PDO::FETCH_COLUMN);

    
    // Total loss data
    $lossQuery = "SELECT SUM(total_price) AS loss FROM order_details WHERE status = 'cancelled' AND r_user_id = ?;";
    $stmt = $conn->prepare($lossQuery);
    $stmt->bindParam(1,$userId);
    $stmt->execute();
    $summary_data['loss'] = $stmt->fetch(PDO::FETCH_COLUMN);

    // list all array
    
    $listQuery = "SELECT r_product_id,product_name, pc.category AS product_category,SUM(count) AS sales_count,COUNT(DISTINCT(r_customer_id)) AS customers_count, SUM(total_price) AS revenue, (SUM(total_price)*(?/100)) AS profit FROM order_details AS od LEFT JOIN product_details AS pd ON od.r_product_id = pd.product_id LEFT JOIN product_category AS pc ON pd.r_product_category_id = pc.product_category_id WHERE r_user_id = ? GROUP BY product_name ORDER BY sales_count DESC;";
    
    $stmt = $conn->prepare($listQuery);
    $stmt->bindParam(1,$profitPercentage);
    $stmt->bindParam(2,$userId);
    $stmt->execute();
    $list_data = $stmt->fetchALl(PDO::FETCH_ASSOC);
    
    // Completed array 
    
    $completedStatusQuery = "SELECT r_product_id,product_name, pc.category AS product_category,SUM(count) AS sales_count,COUNT(DISTINCT(r_customer_id)) AS customers_count, SUM(total_price) AS revenue, (SUM(total_price)*(?/100)) AS profit FROM order_details AS od LEFT JOIN product_details AS pd ON od.r_product_id = pd.product_id LEFT JOIN product_category AS pc ON pd.r_product_category_id = pc.product_category_id WHERE status  = 'completed' AND r_user_id = ? GROUP BY product_name ORDER BY sales_count DESC ;";
    
    $stmt = $conn->prepare($completedStatusQuery);
    $stmt->bindParam(1,$profitPercentage);
    $stmt->bindParam(2,$userId);
    $stmt->execute();
    $completed_status_array = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // pending array
    
    
    $pendingStatusQuery = "SELECT r_product_id,product_name, pc.category AS product_category,SUM(count) AS sales_count,COUNT(DISTINCT(r_customer_id)) AS customers_count, SUM(total_price) AS revenue, (SUM(total_price)*(?/100)) AS profit FROM order_details AS od LEFT JOIN product_details AS pd ON od.r_product_id = pd.product_id LEFT JOIN product_category AS pc ON pd.r_product_category_id = pc.product_category_id WHERE status  = 'pending'AND r_user_id = ? GROUP BY product_name ORDER BY sales_count DESC ;";
    
    $stmt = $conn->prepare($pendingStatusQuery);
    $stmt->bindParam(1,$profitPercentage);
    $stmt->bindParam(2,$userId);
    $stmt->execute();
    $pending_status_array = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // cancelled array
    
    $cancelledStatusQuery = "SELECT r_product_id,product_name, pc.category AS product_category,SUM(count) AS sales_count,COUNT(DISTINCT(r_customer_id)) AS customers_count, SUM(total_price) AS revenue, SUM(total_price) AS loss FROM order_details AS od LEFT JOIN product_details AS pd ON od.r_product_id = pd.product_id LEFT JOIN product_category AS pc ON pd.r_product_category_id = pc.product_category_id WHERE status  = 'cancelled' AND r_user_id = ? GROUP BY product_name ORDER BY sales_count DESC ;";
    
    $stmt = $conn->prepare($cancelledStatusQuery);
    $stmt->bindParam(1,$userId);
    $stmt->execute();
    $cancelled_status_array = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // loss data;
    
    $lossResultQuery = "SELECT r_product_id,SUM(total_price) AS loss FROM order_details WHERE status = 'cancelled' AND r_user_id = ? GROUP BY r_product_id;";
    $stmt = $conn->prepare($lossResultQuery);
    $stmt->bindParam(1,$userId);
    $stmt->execute();
    $loss_data = $stmt->fetchAll(PDO::FETCH_ASSOC);




}else{
    
    // total sales
    $totalSalesQuery = "SELECT SUM(count) AS total_sales FROM order_details;";
    $resultSet = $conn->query($totalSalesQuery);
    $summary_data['total_sales'] = $resultSet->fetch(PDO::FETCH_COLUMN);
    
    // Total orders
    
    
    $totaOrderQuery = "SELECT COUNT(order_id) AS total_orders FROM order_details;";
    $resultSet = $conn->query($totaOrderQuery);
    $summary_data['total_orders'] = $resultSet->fetch(PDO::FETCH_COLUMN);
    
    
    // Total customers
    
    $customersQuery = "SELECT COUNT(DISTINCT(r_customer_id)) AS customers FROM order_details;";
    $resultSet = $conn->query($customersQuery);
    $summary_data['customers'] = $resultSet->fetch(PDO::FETCH_COLUMN);

    // Total revenue
    
    $revenueQuery = "SELECT SUM(total_price) AS revenue FROM order_details;";
    $resultSet = $conn->query($revenueQuery);
    $summary_data['revenue'] = $resultSet->fetch(PDO::FETCH_COLUMN);
    
    // Total loss data
    
    $lossQuery = "SELECT SUM(total_price) AS loss FROM order_details WHERE status = 'cancelled';";
    $resultSet = $conn->query($lossQuery);
    $summary_data['loss'] = $resultSet->fetch(PDO::FETCH_COLUMN);
    
    // list all array
    
    $listQuery = "SELECT r_product_id,product_name, pc.category AS product_category,SUM(count) AS sales_count,COUNT(DISTINCT(r_customer_id)) AS customers_count, SUM(total_price) AS revenue, (SUM(total_price)*(23/100)) AS profit FROM order_details AS od LEFT JOIN product_details AS pd ON od.r_product_id = pd.product_id LEFT JOIN product_category AS pc ON pd.r_product_category_id = pc.product_category_id GROUP BY product_name ORDER BY sales_count DESC;";
    
    $resultSet = $conn->query($listQuery);
    $list_data = $resultSet->fetchAll(PDO::FETCH_ASSOC);
    
    // Completed array 
    
    $completedStatusQuery = "SELECT r_product_id,product_name, pc.category AS product_category,SUM(count) AS sales_count,COUNT(DISTINCT(r_customer_id)) AS customers_count, SUM(total_price) AS revenue, (SUM(total_price)*(23/100)) AS profit FROM order_details AS od LEFT JOIN product_details AS pd ON od.r_product_id = pd.product_id LEFT JOIN product_category AS pc ON pd.r_product_category_id = pc.product_category_id WHERE status  = 'completed' GROUP BY product_name ORDER BY sales_count DESC ;";
    
    $resultSet = $conn->query($completedStatusQuery);
    $completed_status_array = $resultSet->fetchAll(PDO::FETCH_ASSOC);
    
    // pending array
    
    
    $pendingStatusQuery = "SELECT r_product_id,product_name, pc.category AS product_category,SUM(count) AS sales_count,COUNT(DISTINCT(r_customer_id)) AS customers_count, SUM(total_price) AS revenue, (SUM(total_price)*(?/100)) AS profit FROM order_details AS od LEFT JOIN product_details AS pd ON od.r_product_id = pd.product_id LEFT JOIN product_category AS pc ON pd.r_product_category_id = pc.product_category_id WHERE status  = 'pending' GROUP BY product_name ORDER BY sales_count DESC ;";
    $stmt = $conn->prepare($pendingStatusQuery);
    $stmt->bindParam(1,$profitPercentage);
    $stmt->execute();
    
    $pending_status_array = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // cancelled array
    
    
    $cancelledStatusQuery = "SELECT r_product_id,product_name, pc.category AS product_category,SUM(count) AS sales_count,COUNT(DISTINCT(r_customer_id)) AS customers_count, SUM(total_price) AS revenue, SUM(total_price) AS loss FROM order_details AS od LEFT JOIN product_details AS pd ON od.r_product_id = pd.product_id LEFT JOIN product_category AS pc ON pd.r_product_category_id = pc.product_category_id WHERE status  = 'cancelled' GROUP BY product_name ORDER BY sales_count DESC ;";
    
    $resultSet = $conn->query($cancelledStatusQuery);
    $cancelled_status_array = $resultSet->fetchAll(PDO::FETCH_ASSOC);

    // loss data;
    
    
    $lossResultQuery = "SELECT r_product_id,SUM(total_price) AS loss FROM order_details WHERE status = 'cancelled' GROUP BY r_product_id;";
    $resultSet = $conn->query($lossResultQuery);
    
    $loss_data = $resultSet->fetchAll(PDO::FETCH_ASSOC);




}                                    


// Profits both admin and salesperson
$summary_data['profit'] = $summary_data['revenue']*($profitPercentage/100);



// print_r($loss_data);
foreach($loss_data as $loss){
    foreach($list_data as $key => $list){
        if($loss['r_product_id'] == $list['r_product_id']){
            $list_data[$key]["loss"] = $loss["loss"];
            continue;
        }
        !isset($list_data[$key]["loss"])?$list_data[$key]["loss"] ="-":'';
    }
}


//customer array for update data for select option
$customerQuery = "SELECT customer_id,phone_number FROM customer_details;";

$resultSet = $conn->query($customerQuery);
$customer_data = $resultSet->fetchAll(PDO::FETCH_ASSOC);



// product array for update data for select option
$productQuery = "SELECT product_id,product_name FROM product_details;";

$resultSet = $conn->query($productQuery);
$product_data = $resultSet->fetchAll(PDO::FETCH_ASSOC);




?>