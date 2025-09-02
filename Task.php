To split the username,domain name and network

<?php
// $email = "sureshgopi@gmail.com";
$email = "test@infiniti.net";
$name = strchr($email,"@",true);

$temp = strchr($email,"@");
$domain = strchr($temp,".",true);

$network = strchr($temp,".");


echo "Name is ".$name."\n";
echo "Domain is ".$domain."\n";
echo "Network is ".$network."\n";

// echo strchr($email,"@",true);

//Remove @ in domain


echo "After replace of remove\n";

echo "Domain :".str_replace("@","",$domain) ."\n";
echo "Network :".str_replace(".","",$network) ."\n";




//Another way of change value
$domain[0]=" ";
echo $domain;


//Another way to change first position value

echo "\n",$domain."\n";

$temp1 = substr($domain,1);

echo "temp1 is ".$temp1;


echo strlen($temp1);
echo "\n here is neg".substr($temp1,-8,-3);     //negative act as a postion

//Suppose we give maxinum length, it prints total characters 
echo "\n".substr($temp1,1,100);



?>