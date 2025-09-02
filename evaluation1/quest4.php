<?php
$str1  = "ChennaiToDelhi";
$str2 = 'DelhiChennaiTo';

// echo strlen($str1);

if(strlen($str1) != strlen($str2))
{
    echo "no";
    die;
}


/*


for($i=0; $i<strlen($str1)-1 ;$i++){
    $temp = $str1[0];
    $str1 = substr($str1,1) .$temp;
    if($str1 == $str2){
        echo "yes";
        die;
    }
    

}
echo "\n";


echo "no";
*/
//Another method 
echo "\n";
$str1 = "meeting";
$str2 = "eetingm";

$str3 = $str1.$str1;

echo strpos($str3,$str2);
if(strpos($str3,$str2)){
    echo "Yes";
    return;
}else{
    echo "no";
}

echo "\n";

/* check 0 is false 1 is true
if(1){
echo "true";
}else 
    echo "false";
    echo "\n";
*/
// echo "No";
echo "\n";









?>