<?php

// this is the file to insert update and delete data from databases and this relocate to previous page using header
// echo "<pre>";
include_once("connect_mysql.php");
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



        $product_query = "INSERT INTO  product_details(product_name,description,price,last_updates,r_product_category_id,stock_count". $val =  isset($_SESSION['admin_id'])?", r_admin_id ":" ".") VALUES('$product_name','$description',$price,NOW(),
        (select product_category_id from product_category where category = '$category'),
        $stock_count) ". $val =  isset($_SESSION['admin_id'])?", $_SESSION[admin_id] ":" ".";";
        mysqli_query($conn,$product_query);
        // echo "product added  successfully";
       header("location:admin.php?option1=product&option2=create_product");

    }

// update product details
if(isset($_POST['update_product']))
    if($_POST['update_product'] ==1 ){
        $product_id = $_POST['choose_product'];
        $product_name = $_POST['product_name'];
        $description = $_POST['description'];
        $price = $_POST['price'];
        $category = $_POST['category']; 

        $update_product_query = "UPDATE product_details SET product_name = '$product_name' , description = '$description', price = '$price', last_updates = NOW(),r_product_category_id = $category WHERE product_id = $product_id;";
        mysqli_query($conn,$update_product_query);
        // echo "updated successfully";
        header("location:admin.php?option1=product&option2=update_product");
    }

// update stock count
if(isset($_POST['add_stock']))
    if($_POST['add_stock'] ==1 ){
        $product_id = $_POST['choose_product'];
        $stock_count = $_POST['stock_count'];
        $add_stock_query = "UPDATE product_details SET stock_count = (stock_count+$stock_count), last_updates = NOW() WHERE product_id = $product_id";
        
        mysqli_query($conn, $add_stock_query);
        // echo "Stock added successfully";
        header("location:admin.php?option1=product&option2=add_stocks");
    }
    
    // delete product
if(isset($_POST['delete_product']))
    if($_POST['delete_product']==1){
        $delete_id = $_POST['delete_id'];
        $delete_query = "DELETE FROM product_details where product_id = $delete_id;";
        mysqli_query($conn, $delete_query);
        // echo "product deleted successfully";
        header("location:admin.php?option1=product&option2=delete_product");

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
        
        
        $customer_query = "INSERT INTO customer_details(first_name,last_name, phone_number, email_address,date_of_birth,gender,address,city,state,postel_number, country)VALUES('$first_name','$last_name',$phone_number,'$email_address','$date_of_birth','$gender','$address','$city','$state',$postel_number,'$country');";
        mysqli_query($conn,$customer_query);
        // echo "customer added succesfully";
        header("location:admin.php?option1=customer&option2=create_customer");
    }

// delete customer
if(isset($_POST['delete_customer']))
    if($_POST['delete_customer']==1){
        $phone_number = $_POST['phone_number'];
        $delete_query = "DELETE FROM customer_details where phone_number = $phone_number;";
        mysqli_query($conn, $delete_query);
        // echo "product deleted successfully";
        header("Location:admin.php?option1=customer&option2=delete_customer");

    }
    


// Add new Order

if(isset($_POST['add_order']))
    if($_POST['add_order'] ==1){
    $customer_number = $_POST['customer_number'];
    $product_name = $_POST['product_name'];
    $count = $_POST['count'];
    $discount = $_POST['discount'];


    $insert_query = "INSERT INTO order_details(r_customer_id,r_product_id,count,total_price,order_date,status,updated_date".($val =  isset($_SESSION['admin_id'])?", r_admin_id )":" )")." VALUES
    ((SELECT customer_id FROM customer_details WHERE phone_number = $customer_number),
    (SELECT product_id FROM product_details WHERE product_name = '$product_name'),
    $count,
    (SELECT ($count*(price-((price)*$discount/100))) FROM product_details WHERE product_name = '$product_name'),
    NOW(),
    'pending',
    NOW()
    ". ($val =  isset($_SESSION['admin_id'])?", $_SESSION[admin_id] ":" ").");";

    mysqli_query($conn,$insert_query);
    // echo "new Order added successfully";
    
    // reduce the stock count
    mysqli_query($conn,"UPDATE product_details SET stock_count = (stock_count - $count) where  product_name = '$product_name';");

    header("location:admin.php?option1=order&option2=add_order");

    }

// Update orders status
if(isset($_POST['update_status']))
    if($_POST['update_status'] == 1)
    {   
    $order_id = $_POST['customer_order_id'];
    $status = $_POST['status'];
    $update_order_query = "UPDATE order_details SET status = '$status', updated_date = NOW() where order_id = $order_id;";
    mysqli_query($conn,$update_order_query);
    // echo "Order status updated successfully";
    header("location:admin.php?option1=order&option2=update_order");
    }



?>