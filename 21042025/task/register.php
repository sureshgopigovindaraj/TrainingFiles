<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Register</title>
  <link rel="stylesheet" href="styles/style.css"/>
</head>
<body>
    <div class="form-container">
    <form action="" method="post" enctype="multipart/form-data">
      <h1>Register</h1>
      <div class="form-group">
        <label for="name">Name</label>
        <input type="text" name="name" value="<?= isset($_COOKIE['name'])? $_COOKIE['name'] : ''?>" id="name" required />
      </div>
      <div class="form-group">
        <label for="dob">Date of Birth</label>
        <input type="date" name="dob" id="dob" required value="<?= isset($_COOKIE['dob'])? $_COOKIE['dob'] : ''?>"/>
      </div>
      <div class="form-group">
        <label for="gender">Gender</label>
        <select name="gender" id="gender">
          <option value="m" <?= isset($_COOKIE['gender'])? (($_COOKIE['gender']=='m')? "selected":'' ):'' ?>>Male</option>
          <option value="f" <?= isset($_COOKIE['gender'])? (($_COOKIE['gender']=='f')? "selected":'' ):'' ?> >Female</option>
          <option value="o" <?= isset($_COOKIE['gender'])? (($_COOKIE['gender']=='o')? "selected":'' ):'' ?>>Other</option>
        </select>
      </div>
      <div class="form-group">
        <label for="address">Address</label>
        <textarea id="address" rows="2" name="address"><?= isset($_COOKIE['address'])? $_COOKIE['address'] : ''?></textarea>
      </div>
      <div class="form-group">
        <label for="image">Image</label>
        <input type="file" name="image" id="image" required/>
      </div>
      <button type="submit" name="button" value="1">Register</button>
    </form>
    </div>

</body>
<?php
    if(isset($_COOKIE['registerd']))
        if($_COOKIE['registerd']==1){
        echo "<h2>Registered Successfully!</h2>";
        }
        
        if(!empty($_POST)){
            $host = "localhost";
            $user_name = "root";
            $pass = "";
            $db_name = "practice";
            $port = 4306;
            if(($conn = mysqli_connect($host,$user_name,$pass,$db_name,$port))==false){
                echo "connection Error";
                return;
            }

            $file_type = strtolower("image/jpeg");
            $max_file_size = 102400;

            // Upload file
            // print_r(getimagesize($_FILES["image"]["tmp_name"]));

            if(!(strtolower($_FILES['image']['type']) == $file_type and $_FILES['image']['size']<$max_file_size)){
                echo "upload 100KB file and jpg file format";
                return;
            }


            $file_path = "C:/xampp/htdocs/php/Infi/21042025/task/images/".strtotime("now").".jpg";
            
            if(!move_uploaded_file($_FILES['image']['tmp_name'],$file_path))
            {
              echo "Something went to wrong";
              return;
            }


            $user_name = $_POST['name'];
            $dob = $_POST['dob'];
            $gender = $_POST['gender'];
            $address= $_POST['address'];
            $photo_path = $file_path;
            $requested_ip  =$_SERVER['REMOTE_ADDR'];

            $insert_query = "INSERT INTO  register_data(user_name, dob,gender, address,photo_path,create_date,requested_IP ) VALUES
            ('$user_name',
            '$dob',
            '$gender',
            '$address',
            '$photo_path',
            NOW(),
            '$requested_ip');";

            if(!mysqli_query($conn,$insert_query)){
                echo "Error to insert a query";
            }
            setcookie("name",$user_name);
            setcookie("dob",$dob);
            setcookie("gender",$gender);
            setcookie("address",$address);
            setcookie("photo_path",$photo_path);
            setcookie("registerd",1);

            $_POST['button'] =0;
            header("Location:register.php");
            mysqli_close($conn);

        }  

        

    ?>

</html>
    

