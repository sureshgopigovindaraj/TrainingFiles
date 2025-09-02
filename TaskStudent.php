<?php

//Multiply and store value by 2 in single dimensional array
$singleArr = [10,20,30,40];


print("Old array:\n");
print_r($singleArr);



foreach($singleArr as $tempkey => $tempval){
    $singleArr[$tempkey] = $tempval*2;
}


print("Multiple by 2 array values");

print_r($singleArr);

//Multiply and store the value by 2 in multidimensional array

$multiArr = [0 => [10,20,30],
            1 => [20,30,50,40],
            2 => [50,70,30,60]
];

print("\nBefore array multiply by 2\n");
print_r($multiArr);

foreach($multiArr as $tempMulKey => $tempMulArr){
    foreach($multiArr[$tempMulKey] as $tempkey => $tempval){
        $multiArr[$tempMulKey][$tempkey] = $tempval*2;
    }
}

print("\nAfter array multiply by 2\n");
print_r($multiArr);




?>
