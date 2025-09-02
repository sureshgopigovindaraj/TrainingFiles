<?php

// this is the file to insert update and delete data from databases and this relocate to previous page using header
// echo "<pre>";
include_once("../config/connect_mysql.php");
session_start();

if(!isset($_POST))
{
    return;
}

// add new product
if(isset($_POST['add_product']))
    if($_POST['add_product'] ==1){
        $product_name = $_POST['product_name'];
        $description = $_POST['description'];
        $price = $_POST['price'];
        $category = $_POST['category'];
        $stock_count = $_POST['stock_count'];


        $productQuery ="INSERT INTO  product_details(product_name,description,price,last_updates,r_product_category_id, stock_count ) VALUES(?,?,?,NOW(),
        (select product_category_id from product_category where category = ?),?);";

        $stmt = $conn->prepare($productQuery);
        $stmt->bindParam(1,$product_name);
        $stmt->bindParam(2,$description);
        $stmt->bindParam(3,$price);
        $stmt->bindParam(4,$category);
        $stmt->bindParam(5,$stock_count);
        $stmt->execute();

        

       header("location:../salesperson.php?option1=product&option2=create_product");

    }

// update product details
if(isset($_POST['update_product']))
    if($_POST['update_product'] ==1 ){
        $product_id = $_POST['choose_product'];
        $product_name = $_POST['product_name'];
        $description = $_POST['description'];
        $price = $_POST['price'];
        $category = $_POST['category']; 

        $updateProductQuery = "UPDATE product_details SET product_name = ? , description = ?, price = ?, last_updates = NOW(),r_product_category_id = ? WHERE product_id = ?";

        $stmt = $conn->prepare($updateProductQuery);
        $stmt->bindParam(1,$product_name);
        $stmt->bindParam(2,$description);
        $stmt->bindParam(3,$price);
        $stmt->bindParam(4,$category);
        $stmt->bindParam(5,$product_id);
        $stmt->execute();

        header("location:../salesperson.php?option1=product&option2=update_product");
    }

// update stock count
if(isset($_POST['add_stock']))
    if($_POST['add_stock'] ==1 ){
        $product_id = $_POST['choose_product'];
        $stock_count = $_POST['stock_count'];

        $addStockQuery = "UPDATE product_details SET stock_count = (stock_count+?), last_updates = NOW() WHERE product_id = ?";

        $stmt = $conn->prepare($addStockQuery);
        $stmt->bindParam(1,$stock_count);
        $stmt->bindParam(2,$product_id);
        $stmt->execute();

        header("location:../salesperson.php?option1=product&option2=add_stocks");
    }
    
    // delete product
if(isset($_POST['delete_product']))
    if($_POST['delete_product']==1){
        $delete_id = $_POST['delete_id'];

        $deleteQuery = "DELETE FROM product_details where product_id = ?;";
        $stmt = $conn->prepare($deleteQuery);
        $stmt->execute();

        header("location:../salesperson.php?option1=product&option2=delete_product");

    }
    
    
// Add new customer
if(isset($_POST['add_customer']))
    if($_POST['add_customer'] ==1){
        print_r($_POST);
        $first_name = $_POST['first_name'];
        $last_name = $_POST['last_name'];
        $phone_number = $_POST['phone_number'];
        $email_address = $_POST['email_address'];
        $date_of_birth = $_POST['date_of_birth'];
        $gender = $_POST['gender'];
        $address = $_POST['address'];
        $city = $_POST['city'];
        $state = $_POST['state'];
        $postel_number = $_POST['postel_number'];
        $country = $_POST['country'];
        
        
        $customerQuery = "INSERT INTO customer_details(first_name,last_name, phone_number, email_address,date_of_birth,gender,address,city,state,postel_number, country)VALUES(?,?,?,?,?,?,?,?,?,?,?);";

        $stmt = $conn->prepare($customerQuery);
        $stmt->bindParam(1,$first_name);
        $stmt->bindParam(2,$last_name);
        $stmt->bindParam(3,$phone_number);
        $stmt->bindParam(4,$email_address);
        $stmt->bindParam(5,$date_of_birth);
        $stmt->bindParam(6,$gender);
        $stmt->bindParam(7,$address);
        $stmt->bindParam(8,$city);
        $stmt->bindParam(9,$state);
        $stmt->bindParam(10,$postel_number);
        $stmt->bindParam(11,$country);

        $stmt->execute();

        header("location:../salesperson.php?option1=customer&option2=create_customer");
    }

// delete customer
if(isset($_POST['delete_customer']))
    if($_POST['delete_customer']==1){
        $phone_number = $_POST['phone_number'];

        $deleteQuery = "DELETE FROM customer_details where phone_number = ?;";

        $stmt = $conn->prepare($deleteQuery);
        $stmt->bindParam(1,$phone_number);

        $stmt -> execute();

        header("Location:../salesperson.php?option1=customer&option2=delete_customer");

    }
    


// Add new Order

if(isset($_POST['add_order']))
    if($_POST['add_order'] ==1){
    $customer_number = $_POST['customer_number'];
    $product_name = $_POST['product_name'];
    $count = $_POST['count'];
    $discount = $_POST['discount'];
    $userId = $_SESSION["user_id"];


    $insertQuery = "INSERT INTO order_details(r_customer_id,r_product_id,count,total_price,order_date,status,updated_date, r_user_id ) VALUES
    ((SELECT customer_id FROM customer_details WHERE phone_number = ?),
    (SELECT product_id FROM product_details WHERE product_name = ?),
    ?,
    (SELECT (?*(price-((price)*?/100))) FROM product_details WHERE product_name = ?),
    NOW(),
    'pending',
    NOW(),
    ?);";

    $stmt = $conn->prepare($insertQuery);

    $stmt->bindParam(1,$customer_number);
    $stmt->bindParam(2,$product_name);
    $stmt->bindParam(3,$count);
    $stmt->bindParam(4,$count);
    $stmt->bindParam(5,$discount);
    $stmt->bindParam(6,$product_name);
    $stmt->bindParam(7,$userId);

    $stmt->execute();

    
    // reduce the stock count
    $reduceStockQuery = "UPDATE product_details SET stock_count = (stock_count - ?) where  product_name = ?;";

    $stmt = $conn->prepare($reduceStockQuery);

    $stmt -> bindParam(1,$count);
    $stmt -> bindParam(2,$product_name);
    $stmt -> execute();

    header("location:../salesperson.php?option1=order&option2=add_order");

    }

// Update orders status
if(isset($_POST['update_status']))
    if($_POST['update_status'] == 1)
    {   
    $order_id = $_POST['customer_order_id'];
    $status = $_POST['status'];


    $updateOrderQuery = "UPDATE order_details SET status = ?, updated_date = NOW() where order_id = ?;";
    $stmt = $conn->prepare($updateOrderQuery);
    $stmt->bindParam(1,$status);
    $stmt->bindParam(2,$order_id);
    $stmt->execute();

    // $update_order_query = "UPDATE order_details SET status = '$status', updated_date = NOW() where order_id = $order_id;";
    // mysqli_query($conn,$update_order_query);
    // echo "Order status updated successfully";
    header("location:../salesperson.php?option1=order&option2=update_order");
    }



?>