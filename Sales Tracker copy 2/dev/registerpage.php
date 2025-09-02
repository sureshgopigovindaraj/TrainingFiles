<?php
include_once("config/connect_mysql.php");
session_start();
ob_start();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>create account</title>
    <link rel="stylesheet" href="assets/styles/login.css">
    <link rel="stylesheet" href="assets/styles/register.css">
    <style>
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
                <input type="text" name="role" value="<?php if(isset($_GET['role']))echo ((($_GET['role'])==0) ?'salesperson': "admin"); else echo "salesperson"?>" hidden>
                <button type="submit">create</button>
                <div class="login">
                    <b>Already have an account?</b><a href="login.php">login</a>
                </div>
            </div>
        </form>
    </div>
<?php
    // echo"<pre>";

    if(empty($_POST)){
        return;
    }
    // to get value for verification
    $userQuery = "SELECT * FROM user_details where email_address = ?;";
    $stmt = $conn->prepare($userQuery);
    $stmt->bindParam(1,$_POST['emailAddress']);
    $stmt->execute();
    
    $userData = $stmt->fetch(PDO::FETCH_ASSOC);

    // $query = "SELECT * FROM user_details where email_address = '$_POST[emailAddress]'";
    // $userData = mysqli_fetch_assoc(mysqli_query($conn,$query));

    print_r($userData);

    if(!empty($userData)){
        echo "This email is already exists";
        return;
    }

    // insert new user
    $firstName = $_POST["firstName"];
    $lastName = $_POST["lastName"];
    $phoneNumber = $_POST["phoneNumber"];
    $emailAddress = $_POST["emailAddress"];
    $password = $_POST["password"];
    $role = $_POST["role"];

    $insertQuery = "INSERT INTO user_details (first_name,last_name,phone_number,email_address,password,role) VALUES(
    ?,?,?,?,?,?);";
    $stmt = $conn->prepare($insertQuery);
    $stmt->bindParam(1,$firstName);
    $stmt->bindParam(2,$lastName);
    $stmt->bindParam(3,$phoneNumber);
    $stmt->bindParam(4,$emailAddress);
    $stmt->bindParam(5,$password);
    $stmt->bindParam(6,$role);

    
    
    if(!$stmt->execute()){
        echo "Insertion error";
        return;
    }


    // get user id from database
    $userQuery = "SELECT user_id FROM user_details WHERE email_address = ?";
    $stmt = $conn->prepare($userQuery);
    $stmt->bindParam(1,$_POST['emailAddress']);
    $stmt->execute();
    $user_data = $stmt->fetch(PDO::FETCH_COLUMN);
    // print_r($user_data);
    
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
        header("location:salesperson.php");
        return;
    }

ob_flush();
?>


</body>
</html>
