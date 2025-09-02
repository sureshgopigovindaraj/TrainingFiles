<?php
// 6) convert the provided  departure_time time to IST timezone?

require_once("jsonData.php");


foreach($airlinedata as $key => $indexArr)
{
    // foreach($indexArr as $key1 => $values){
        $old_time = $indexArr['departure_time'];
        // $dobj = date_create($old_time);
        // $timestamp = strtotime("$old_time +5 hours 30 minutes");
        $timestamp = strtotime("+5:30",strtotime($old_time));
        echo date("Y m d H:i:s",$timestamp),"\n";
    // }
}


echo "____________";

foreach($airlinedata as $indexArr){
    $old_time = $indexArr['departure_time'];
    echo strtotime("$old_time +5 hours 30 minutes");
    

}




?>