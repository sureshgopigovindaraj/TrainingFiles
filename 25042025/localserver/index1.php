<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="index1.php" method="post"></form>
    <input type="file" name="file" id="file">
    <button type="button" >open</button>
    <?php
        if(isset($_POST)){
            print_r($_POST);
        }
    ?>
</body>
</html>