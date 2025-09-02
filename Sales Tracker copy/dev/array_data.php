<?php

include_once("connect_mysql.php");
session_start();
// echo"<pre>";

$category_query = "SELECT * FROM product_category ORDER BY category;";
$category_data = mysqli_fetch_all(mysqli_query($conn,$category_query),MYSQLI_ASSOC);


// print_r($category_data);
if(isset($_SESSION['role'])){
    if($_SESSION['role'] == 'admin'){
        unset($_SESSION['user_id']);
    }
}
$summary_data['total_sales'] = mysqli_fetch_array(mysqli_query($conn,"SELECT SUM(count) AS total_sales FROM order_details ".(isset($_SESSION['user_id'])?"WHERE r_user_id =  $_SESSION[user_id];":";")))['total_sales'];

$summary_data['total_orders'] = mysqli_fetch_array(mysqli_query($conn,"SELECT COUNT(order_id) AS total_orders FROM order_details  ".(isset($_SESSION['user_id'])?"WHERE r_user_id =  $_SESSION[user_id];":";")))['total_orders'];

$summary_data['customers'] = mysqli_fetch_array(mysqli_query($conn,"SELECT COUNT(DISTINCT(r_customer_id)) AS customers FROM order_details ".(isset($_SESSION['user_id'])?"WHERE r_user_id =  $_SESSION[user_id];":";")))['customers'];

$summary_data['revenue'] = mysqli_fetch_array(mysqli_query($conn,"SELECT SUM(total_price) AS revenue FROM order_details ".(isset($_SESSION['user_id'])?"WHERE r_user_id =  $_SESSION[user_id];":";")))['revenue'];


$profitPercentage=23;

$summary_data['profit'] = $summary_data['revenue']*($profitPercentage/100);

$summary_data['loss'] = mysqli_fetch_array(mysqli_query($conn,"SELECT SUM(total_price) AS loss FROM order_details WHERE status = 'cancelled'".(isset($_SESSION['user_id'])?"AND r_user_id =  $_SESSION[user_id];":";")))['loss'];



// print_r($summary_data);


// list_array

$list_query = "SELECT r_product_id,product_name, pc.category AS product_category,SUM(count) AS sales_count,COUNT(DISTINCT(r_customer_id)) AS customers_count, SUM(total_price) AS revenue, (SUM(total_price)*(23/100)) AS profit FROM order_details AS od LEFT JOIN product_details AS pd ON od.r_product_id = pd.product_id LEFT JOIN product_category AS pc ON pd.r_product_category_id = pc.product_category_id ".(isset($_SESSION['user_id'])?"WHERE r_user_id =  $_SESSION[user_id] ":" ")."GROUP BY product_name ORDER BY sales_count DESC;";

$list_data = mysqli_fetch_all((mysqli_query($conn,$list_query)),MYSQLI_ASSOC);

// print_r($list_data);

// Completed array 
$completed_status_query = "SELECT r_product_id,product_name, pc.category AS product_category,SUM(count) AS sales_count,COUNT(DISTINCT(r_customer_id)) AS customers_count, SUM(total_price) AS revenue, (SUM(total_price)*(23/100)) AS profit FROM order_details AS od LEFT JOIN product_details AS pd ON od.r_product_id = pd.product_id LEFT JOIN product_category AS pc ON pd.r_product_category_id = pc.product_category_id WHERE status  = 'completed' ".(isset($_SESSION['user_id'])?"AND r_user_id =  $_SESSION[user_id] ":" ")."GROUP BY product_name ORDER BY sales_count DESC ;";
$completed_status_array = mysqli_fetch_all(mysqli_query($conn,$completed_status_query),MYSQLI_ASSOC);
// print_r($completed_status_array);

// pending array
$pending_status_query = "SELECT r_product_id,product_name, pc.category AS product_category,SUM(count) AS sales_count,COUNT(DISTINCT(r_customer_id)) AS customers_count, SUM(total_price) AS revenue, (SUM(total_price)*(23/100)) AS profit FROM order_details AS od LEFT JOIN product_details AS pd ON od.r_product_id = pd.product_id LEFT JOIN product_category AS pc ON pd.r_product_category_id = pc.product_category_id WHERE status  = 'pending'".(isset($_SESSION['user_id'])?"AND r_user_id =  $_SESSION[user_id] ":" ")." GROUP BY product_name ORDER BY sales_count DESC ;";
$pending_status_array = mysqli_fetch_all(mysqli_query($conn,$pending_status_query),MYSQLI_ASSOC);
// print_r($pending_status_array);

// cancelled array
$cancelled_status_query = "SELECT r_product_id,product_name, pc.category AS product_category,SUM(count) AS sales_count,COUNT(DISTINCT(r_customer_id)) AS customers_count, SUM(total_price) AS revenue, (SUM(total_price)*(23/100)) AS profit FROM order_details AS od LEFT JOIN product_details AS pd ON od.r_product_id = pd.product_id LEFT JOIN product_category AS pc ON pd.r_product_category_id = pc.product_category_id WHERE status  = 'cancelled' ".(isset($_SESSION['user_id'])?"AND r_user_id =  $_SESSION[user_id] ":" ")." GROUP BY product_name ORDER BY sales_count DESC ;";
$cancelled_status_array = mysqli_fetch_all(mysqli_query($conn,$cancelled_status_query),MYSQLI_ASSOC);
// print_r($cancelled_status_array);


$loss_result = mysqli_query($conn,"SELECT r_product_id,SUM(total_price) AS loss FROM order_details WHERE status = 'cancelled'".(isset($_SESSION['user_id'])?"AND r_user_id =  $_SESSION[user_id] ":" ")." GROUP BY r_product_id;");


$loss_data = mysqli_fetch_all($loss_result,MYSQLI_ASSOC);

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

// print_r($list_data);
//customer array
$customer_data = mysqli_fetch_all(mysqli_query($conn,"SELECT customer_id,phone_number FROM customer_details;"),MYSQLI_ASSOC);


// print_r($customer_data);


$product_data = mysqli_fetch_all(mysqli_query($conn,"SELECT product_id,product_name FROM product_details;"),MYSQLI_ASSOC);

// print_r($product_data);


// mysqli_close($conn);
?>