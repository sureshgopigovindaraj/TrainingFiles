<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <form action="http://localhost/php/Infi/09042025/filter_task/filter_task.php" method="POST" enctype="application/x-www-form-urlencoded" target="_self">
        <div>
            <label for="source">Source</label>
            <input type="text" name="source" id="source" value="<?php if(!empty($_POST['source'])) echo $_POST['source'];/* else echo 'chennai'*/?>">
        </div>
        <div>
            <label for="dest">Destination</label>
            <input type="text" name="destination" id="dest" value="<?php if(!empty($_POST['destination'])) echo $_POST['destination']; /*else echo 'new delhi'*/?>">
        </div>
        <div>
            <button type="submit" >Apply</button>
        </div>
    </form>
<?php
ini_set("display_errors",1);
// echo "<pre>";

// print_r($_POST);



if(empty($_POST['source']) and empty($_POST['destination'])){
    die("Please apply filters!");
}
// print_r($_POST);

$host = "localhost";
$user_name = "root";
$password = "";
$db_name = "php_mysql_connection";
$port = "4306";

$conn = mysqli_connect($host,$user_name, $password, $db_name,$port);

if($conn == false)
{
    die("Something error in mySQL connection");
}
$source= $_POST['source'];
$destination = $_POST['destination'];

$start = !empty($_POST['limit'])? $_POST['limit'] : 1;
$offset = 20;
$result_set = mysqli_query($conn,"SELECT flight_number, origin_airport_name, dest_airport_name FROM flight_details WHERE lcase(origin_airport_name) like lcase('%$source%') AND lcase(dest_airport_name) like lcase('%$destination%')  LIMIT $start,$offset;");

$fligth_data = mysqli_fetch_all($result_set,MYSQLI_ASSOC);

// print_r($all);

if(count($fligth_data) == 0){
    die( "No result found!");

}




// display data in tabular format

echo "<table class='table' cellspacing ='5px' cellpadding = '0px' border = '0px' width = '100%'>
    <tr>
        <th>Flight Number</th>
        <th>Origin airport name</th>
        <th>Destination airport name</th>
    </tr>";

foreach($fligth_data as $values){
    echo "<tr>";
    foreach($values as $val){
        echo "<td>$val</td>";
    }
    echo "</tr>";
}

echo "</table>";


?>
<center>
<form action="http://localhost/php/Infi/09042025/filter_task/filter_task.php" method="POST" target="_self" enctype="application/x-www-form-urlencoded">
    <input type="text" name="source" value="<?php echo $source?>" hidden>    
    <input type="text" name="destination" value="<?php echo $destination?>" hidden>    
    <button id = "next" type="submit" name = "limit" value="<?php echo $start + 20?>"> Next</button>
</form>
</center>

<!-- <?php
print_r($_POST["limit"]);
?> -->

</body>
