<?php

$arr = [0 => 0,5 => 1, 0 => 2, 5,7,9,0,3,4,5,6,7];

//Print even index value

/*
foreach($arr as $key => $val){
    if( $key % 2 == 0 )
    echo $val."\n";
}
*/

echo "\n\nPrint even pos element using foreach loop\n\n";

// Print even position element 
$temp = 0;
foreach($arr as $key => $val){
    if($temp % 2 ==0)
        echo $val, " \n";
$temp+=1;

}


echo "\n\nPrint even pos element using for loop\n\n";

//print even position element using for loop
$arr_keys = array_keys($arr);

for($i = 0; $i< count($arr_keys) ; $i++){
    if($i % 2 == 0)
        echo $arr[$arr_keys[$i]],"\n";


}




//print even position element using for loop without using in built methods

echo "\n\nPrint even pos element using for loop without in built function\n\n";


$temp_arr = [];
foreach($arr as $keys => $v){
    $temp_arr[] = $keys;
}

for($i = 0 ; $i<count($temp_arr) ; $i++){
    if($i % 2 == 0 ){
        echo $arr[$temp_arr[$i]],"\n";
    }
}






?>
