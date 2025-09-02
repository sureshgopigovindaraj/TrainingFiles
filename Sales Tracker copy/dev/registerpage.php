<?php
include_once("connect_mysql.php");
session_start();
ob_start();

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>create account</title>
    <style>
                * {
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(to right, #6dd5fa, #2980b9);
            margin: 0;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }

        form {
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
            width: 350px;
            max-width: 100%;
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
            color: #2c3e50;
        }

        div > label {
            display: block;
            margin: 10px 0 5px;
            font-weight: 500;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="number"],
        input[type="date"],
        select,
        textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            margin-bottom: 15px;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        input:focus,
        select:focus{
            border-color: #2980b9;
            outline: none;
        }

        button{
            width: 100%;
            background-color: #2980b9;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            text-transform: capitalize;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        button[type="submit"]:hover {
            background-color: #1e6fa1;
        }

        a {
            color: #2980b9;
            text-decoration: none;
            font-weight: bold;
            margin: 0 5px;
        }

        a:hover {
            text-decoration: underline;
        }
        .role{
            width: 100%;
            display: flex;
            text-align: center;
        }
        .role a{
            width: auto;
            flex: auto;
        }

        .login{
            margin: 15px 0px 0px;
            text-align: center;

        }


        .signup > b {
            margin-top: 15px;
            color: #2c3e50;
        }
        
        .role{
            text-transform: capitalize;

        }
        .role a:first-child{
            text-decoration: underline;
        }

        <?php
        if(isset($_GET['role']))
            if($_GET['role']==1)
            {
                echo"
                .role a:first-child{
                    text-decoration: none;
                }
                .role a:last-child{
                    text-decoration: underline;
                }
                ";
            }
        ?>
    </style>
</head>
<body>
<div class="registerpage">
        <form action="registerpage.php" method="post" target="_self" enctype="application/x-www-form-urlencoded">
            <h1>Create an account</h1>
            <div class="role">
                <a href="registerpage.php?role=0">salesperson</a>
                <a href="registerpage.php?role=1">admin</a>
            </div>
            <div>
                <div>
                    <label for="">First name</label>
                    <input type="text" name="firstName" id="" required>
                </div>
                <div>
                    <label for="">Last name</label>
                    <input type="text" name="lastName" id="">
                </div>
                <div>
                    <label for="">phone number</label>
                    <input type="number" name="phoneNumber" id="" required>
                </div>
                <div>
                    <label for="">email address</label>
                    <input type="email" name="emailAddress" id="" required>
                </div>
                <div>
                    <label for="">Password</label>
                    <input type="password" name="password" id="" required>
                </div>
                <input type="text" name="role" value="<?php if(isset($_GET['role']))echo ((($_GET['role'])==0) ?'salesperson': "admin")?>" hidden>
                <button type="submit">create</button>
                <div class="login">
                    <b>Already have an account?</b><a href="login.php">login</a>
                </div>
            </div>
        </form>
    </div>
<?php
    echo"<pre>";

    if(empty($_POST)){
        return;
    }
    // print_r($_POST);
    // to get value for verification
    $query = "SELECT * FROM user_details where email_address = '$_POST[emailAddress]'";
    $userData = mysqli_fetch_assoc(mysqli_query($conn,$query));

    // print_r($userData);
    if(!empty($userData)){
        echo "this email is already exists";
        return;
    }

    // insert new user
    $firstName = $_POST["firstName"];
    $lastName = $_POST["lastName"];
    $phoneNumber = $_POST["phoneNumber"];
    $emailAddress = $_POST["emailAddress"];
    $password = $_POST["password"];
    $role = $_POST["role"];

    $insert_query = "INSERT INTO user_details (first_name,last_name,phone_number,email_address,password,role) VALUES(
    '$firstName','$lastName','$phoneNumber','$emailAddress','$password','$role');";
    
    if(mysqli_query($conn,$insert_query)==false){
        echo "Insertion error";
        return;
    }


    // get user id from database
    $user_query = "SELECT user_id FROM user_details WHERE email_address = '$_POST[emailAddress]'";
    $user_data = mysqli_fetch_assoc(mysqli_query($conn, $user_query));
    
    if(!empty($user_data)){
        $_SESSION['user_id'] = $user_data['user_id'];
        $_SESSION['first_name'] = $firstName;
        $_SESSION['last_name'] = $lastName;
        $_SESSION['phone_number'] = $phoneNumber;
        $_SESSION['email_address'] = $emailAddress;
        $_SESSION['role'] = $role;
        if($role=='admin'){
            header("location:track.php");
            return;
        }
        header("location:admin.php");
        return;
    }

ob_flush();

?>


</body>
</html>
