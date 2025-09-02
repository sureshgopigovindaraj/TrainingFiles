<?php
// File handling using .txt file with strchr() and substr() functions

//get data from file
$studentData = file("studentDB.txt");


//decalare array for structured array
$strutArr=[];

$len = count($studentData);
foreach($studentData as $val){
    if(strlen($val)<=2){
        continue;
    }
    $key = strchr($val,"|",true);
    $data = substr(strchr($val,"|"),1);
    
    //split data from file array
    $temp = explode(",",strchr($data,"|",true));
    
        foreach($temp as $t1){
            $strutArr[$key][strchr($t1,"-",true)] = substr(strchr($t1,"-"),1); 
    
        }

        //create an array and store subject values
        $key1 = strchr(substr(strchr($data,"|"),1),"|",true);
        $data = substr(strchr(substr(strchr($data,"|"),1),"|"),1);


        $temp = explode(",",$data);
        $tot = 0;
        foreach($temp as $t2){
            $strutArr[$key][$key1][strchr($t2,"-",true)]=substr(strchr($t2,"-"),1);
            $tot += substr(strchr($t2,"-"),1);
        }
        $strutArr[$key]["Total"] = $tot;         
}

print_r($strutArr);



?>