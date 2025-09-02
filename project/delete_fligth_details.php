<?php

include_once("connect_mysql.php");

echo "delete";
if(empty($_POST['via_id']))
{
    echo" empty data ";
    goto goto_label;
}


echo "not empty";

print_r($_POST);



$delete_query = "DELETE FROM via_flights WHERE via_flight_id =$_POST[via_id];";

$result_set = mysqli_query($conn,$delete_query);

 
goto_label:
header("Location:http://localhost/php/Infi/project/admin_page.php");

?>