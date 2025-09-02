<?php

$str1 = "meeting";
$str2 = "ingmet";
$temp = -1;
$last = "";
for($i = 0 ;$i <strlen($str1) ; $i++){
    // $last = $str1[-1];
    // $str1 = $last . substr($str1,0,strlen($str1)-1);
    // echo $str1."\n";
    $last = $str1[$temp].$last;
    echo $last."\n";
    $temp--;

}


?>