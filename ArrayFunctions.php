<?php
echo "<pre>";

$arr = ["1",2,3,4,5,6];


//in_array()

if(in_array(1,$arr,true)) //true checks datatype also
{
    echo 'true';
}
else{
    echo 'false';
}

print("\n");


$arr[] = ['suresh' , 1 ,2 ];
echo $arr[0];


for($i=0 ;$i < 100 ; $i++){
    echo $i,"\n";
    // if($i == 50)
    //     break;

    // if($i == 80)
        // die;
        // return;

}

echo "Outside of loop";

//Implode and explode
// Implode means multi to single
// Explode means single to multiple
$Arr =array(
    1,2,3,4,5,6
);

echo implode("F",$Arr);

$String =  "A  b c d e f g l h i j k l m n o p q  ";

$Arr1 = explode(" ",$String);

print_r($Arr1);


echo "\n\n\n\n\n\n";

$tempArr = array(
    1,2,3,4,5,6,7,8,9
);

$key = array_keys($tempArr);

print_r($key);

$check = in_array(8,$tempArr,true);

var_dump($check);
echo $check;

echo "\n\n--------------------------------------------------\n";

$multiArr = array(
    array(
        // 'name' => "Suresh",
        "mark" => 20,
        "age" => 20
    ),
    array(
        'name' => "Gopi",
        "mark" => 30,
        "age" => 72
    ),
    array(
        'name' => "Kartik",
        "mark" => 10,
        "age" => 50
    ),
    array(
        // 'name' => "Arun",
        "mark" => 78,
        "age" => 14
    ),
    array(
        'name' => "Ajay",
        "mark" => 22,
        "age" => 54
    ),
    array(
        'name' => "Ashok",
        // "mark" => 98,
        "age" => 23
    )
);

$newArr = array_column($multiArr,"mark");

$newArrwithKey = array_column($multiArr,"mark","name");


print_r($newArr);

echo "\nArr";

print_r($newArrwithKey);

echo "\n\n--------------------------------------------------\n";
//Array combine 

$ar1 = array(
    "suresh","gopi","surya","vignesh","Ash"
);

$ar2 = array(
    90,80,70,60,50
);

$comArr = array_combine($ar1, $ar2);

print_r($comArr);

echo "\n\n--------------------------------------------------\n";
//array_merge and array_merge_recursive()

$a1 = array(
    'a' => 10,
    "b" => 20,     
);

$a2 = array(
    
    'c' => 30,
    "b" => 40
);

$newArr = array_merge($a1, $a2);

print_r($newArr);

$newArr = array_merge_recursive($a1 , $a2 );

print_r($newArr);

echo "\n\n--------------------------------------------------\n";


$arr = array( 1,2,4,5,1,6,8,8,10);

$unique = array_unique($arr,SORT_STRING);

print_r($unique);

echo "\n\n--------------------------------------------------\n";
//array_map()



function func($v1, $v2){
    if($v1 === $v2)
    return "Same";
return "diff";
}

$a1 = array(
    's','u','r','e','s','h'
);

$a2 = array(
    'h','s','r','r','u','s'
);


$diff = array_map(null,$a1,$a2);

print_r($diff);



echo "\n\n--------------------------------------------------\n";
//array_walk()

// function myfunction($value,$key,$p)
// {
// echo "$key $p $value<br>\n";
// }
// $a=array("a"=>"red","b"=>"green","c"=>"blue");
// array_walk($a,"myfunction","has the value","ve");


// array_walk($a,"myfunction","has the value");


//array_walk_recursive()
function myfunction($value,$key)
{
echo "The key $key has the value $value<br>\n";
}
$a1=array("a"=>"red","b"=>"green");
$a2=array($a1,"1"=>"blue","2"=>"yellow");

print_r($a2);

array_walk_recursive($a2,"myfunction");




echo "\n========================================\n";
echo "\n========================================\n";

$a = ["a" => 10 , "b" => 20 , "c" => 30 , "d" => 40];

$tempArr  = array_keys($a,"20",true);   //deep check


print_r($tempArr);

echo "\n========================================\n";

$a3 = [
    "suresh" =>"name",
    "name" => "Suresh"
];

$a4 = array_change_key_case($a3,CASE_UPPER);
print_r($a4);

$a4 = array_change_key_case($a3,CASE_LOWER);

print_r($a4);


$pets=array("a"=>"Cat","B"=>"Dog","c"=>"Horse","b"=>"Bird");
print_r(array_change_key_case($pets,CASE_UPPER));



echo "\n========================================\n";

$cars=array("Volvo","BMW","Toyota","Honda","Mercedes","Opel","hello");

$cars1 = array_chunk($cars,9);
// print_r($cars1);
var_dump($cars1);


$age=array("Peter"=>"35","Ben"=>"37","Joe"=>"43","Harry"=>"50");
print_r(array_chunk($age,2));

echo "\n========================================\n";
// in_array()
print_r($a);

$bool = in_array(10,$a,true);
var_dump($bool);

















?>