<?php
    // ob_start();
    include_once("connect_mysql.php");



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales tracker Login</title>
    <style>
        h2{
            display: none;
        }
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

        form div:nth-of-type(2){
            margin-top: 15px;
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
            /* margin-bottom: 15px; */
            font-size: 14px;
            transition: all 0.3s ease;
        }

        input:focus,
        select:focus{
            border-color: #2980b9;
            outline: none;
        }
        
        button{
            margin-top: 15px;
            width: 100%;
            background-color: #2980b9;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        button:hover {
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

        .signup{
            margin: 15px 0px 0px;
            text-align: center;

        }

        .signup > b {
            margin-top: 15px;
            color: #2c3e50;
        }


        h4 {
            font-family:'Lucida Sans', 'Lucida Sans Regular', 'Lucida Grande', 'Lucida Sans Unicode', Geneva, Verdana, sans-serif;
            display: inline;
            color: red;
            font-weight: 500;
            font-size: 14px;
            padding-left: 5px;
            letter-spacing: 0.3ch;
        } 

    </style>
</head>
<body>
    <div class="loginpage">
        <form action="login.php" method="post" target="_self">
            <h1>login</h1>
            <div>
                <label for="email_address">Email address</label>
                <input type="email" name="emailAddress" id="email_address" value="<?= isset($_COOKIE['emailAddress'])? $_COOKIE['emailAddress'] : ''?>" required>
                <h4><?= (isset($_GET['mailError']) ? $_GET['mailError']:"" )?></h4>
            </div>
            <div>
                <label for="password">password</label>
                <input type="password" id="password" name="password" required>
                <h4><?= (isset($_GET['passwordError']) ? $_GET['passwordError']:"" )?></h4>
            </div>
            <button type="submit">login</button>
            <div class="signup">
                <b>create an account</b><a href="registerpage.php">Sign Up</a>
            </div>
        </form>
        
    </div>
    <!-- <pre> -->
</body>
<?php
// validate user
if(!empty($_POST))
{

    // get user data from database
    $user_query = "SELECT user_id,first_name,last_name,phone_number,email_address,password,role FROM user_details WHERE email_address = '$_POST[emailAddress]'";
    $user_data = mysqli_fetch_assoc(mysqli_query($conn, $user_query));
    
    // print_r($user_data);
    
    

    if(!empty($user_data)){
        if($user_data['password'] != $_POST['password']){
            header("location:login.php?passwordError=*incorrect password");
            return;
        }
        // start the session
        session_start();
        $_SESSION['user_id'] = $user_data['user_id'];
        $_SESSION['first_name'] = $user_data['first_name'];
        $_SESSION['last_name'] = $user_data['last_name'];
        $_SESSION['phone_number'] = $user_data['phone_number'];
        $_SESSION['email_address'] = $user_data['email_address'];
        $_SESSION['role'] = $user_data['role'];

        if($user_data['role'] == 'admin'){
            header("location:track.php");
            // echo "it goes to admin";
            return;
        }
        header("location:admin.php");
        // print_r($_SESSION);
    }else{
        setcookie("emailAddress",$_POST['emailAddress'],(time()+120));
        header("location:login.php?mailError=*Incorrect mail");
        // echo "Invalid email";
        return;
    }
}   




// ob_end_flush();
?>
</html>