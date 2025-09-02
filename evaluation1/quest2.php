<?php


$inp1 = array(
    1,3,6,7,8,10
);

$inp2 = array(
    2,3,5,7,9,10
);

$combine = array_merge($inp1,$inp2);

sort($combine);

print_r($combine);

$uni = array_unique($combine);

print_r($uni);



//without using in built function
$diff = [];
for($i = 0 ; $i < count($combine)-1 ; $i++){
    if($combine[$i] == $combine[$i+1])
        $diff[] = $uni[$i];

}


print_r($diff);




?>