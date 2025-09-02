<?php
//Declare a date using date(); method
// date_default_timezone_set("Asia/kolkata");

// echo "<pre>";
// $tdate = date("d-m-Y h:i:s");
// print($tdate);

// $t2date =date("10 12 2005");
// echo $t2date;
// $dobj = date_create("")
// date_format($t2date,)

/*
$tdate1 = date('d-D-m-M-y-Y-H-h-i-l-j-N-S-w-W-F-z-n-t-o-a-L');

// date())
echo $tdate;
echo "\n";
echo $tdate1,"\n\n\n";
echo $tdate;

var_dump($tdate);
// date()

echo "\n";

//Create date using date_create()
$newDate = date_create("10-mar-2024");

echo "New date";
print_r($newDate);
echo (date_format($newDate,"M Y m d h "));
// print_r($newDate);

// var_dump($newDate);

// echo strtotime("")
echo "\n";

// sleep(5);

echo "-------------------------------------------------------";

echo "\nToday date : ",$tdate;
echo "\nToday second:",strtotime($tdate);



//Birth date 

$myBirthdate = "20-10-2004";

$birthMilli = strtotime($myBirthdate);

$now = (((($birthMilli/1000)/60)/60));



echo "\nBirthday date : ",$myBirthdate;
echo "\nOld second : ",$birthMilli;

$currentMilli = strtotime($tdate);

$agemilli = $currentMilli - $birthMilli;


//Convert milli to second
$totalSeconds = $agemilli/1000;

echo "\n",$totalSeconds;
// $total;

echo "\nNow ",$now;


echo "-------------------------------------------------------\n";
echo "-------------------------------------------------------\n";

//Create a date string

echo "Count of week";
$dateInString = date("W F O  P");

//create a date object
$dateInObj = date_create("now");
$dateInObj2 = date_create("11 week");

echo $dateInString;


echo "\n\n";
print_r($dateInObj);
echo "\n\n";
print_r($dateInObj2);

// echo $dateInObj["date"];

//Find the diff of two date objects
$dateDiff = date_diff($dateInObj,$dateInObj2,true);

echo "\n\nDiff\n";

print_r($dateDiff);



//timeStamp
$date1Int = "22-10-2004" ;
$date2Int = "March 27,2017";
$date2stamp =  strtotime($date2Int);

$diff = strtotime($date2Int) - strtotime($date1Int);

echo $date2Int;

echo "\nStamp date2   ",date("d - m - Y",$date2stamp);
echo "\n\nDiff is",$diff;

echo "<br>date1 is ", $date1Int;
echo "<br>date2 is ", $date2Int;
echo "<br>";
echo date("d/m/Y ",$diff);

//New 
echo "<br>new";


//Use of timestamp

// $date = date("d/m/Y H:i:s A",$date1Int);

// echo $date;


// $date = date("Y/m/d");
// $dateObj = date_create($date);
// print_r($dateObj);

$d1 = date("h i s",61);

echo $d1;
*/

// date_default_timezone_set("Asia/kolkata");

$time_stamp = mktime(5,30,0,4,10,2025);

$time_stamp = strtotime("now ");

echo"\n$time_stamp \n";

echo date("d/M/Y h:i:s a",$time_stamp);









?>