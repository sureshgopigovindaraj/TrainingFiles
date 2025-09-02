<?php

// for loop

for($i = 0 ; $i <10 ; $i++){
    if($i ==5)
    // exit("It reaches 5");
    // die("It reaches 5");
    // return;
    break;
    // continue;
    // goto label;
    // continue label;   Fatal error:  'continue' operator with non-integer operand is no longer supported 
    echo $i;
}
echo "\nabove label\n";
label:
    echo "\nlabel\n";
echo "\nHelloq\n";

//foreach loop
$arr1 = array(
    1,2,3,4,5,6
);
foreach($arr1 as $val ){

    
}




?>