<?php
//1. What is the price of a Laptop in WarehouseA?
include("data.php");






foreach($inventory as $key => $values){
    if($key =="WarehouseA"){
        foreach($values as $value){
            if(array_key_exists("Laptop",$value)){
                echo $value["Laptop"]["price"];
                break;
            }
        }
    }
}


echo "\nAbove is the price of a Laptop in WarehouseA";




?>