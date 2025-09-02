<?php
// File handling using .txt file with explode functions

// Gather data from studentDB1.txt
$dataBase = file("studentDB1.txt");

//Declaration of output array
$structArr = [];

//Count total sentence of student data
$len = count($dataBase);

for($i =0; $i< $len; $i++){
    
    
    //check the sentence or data is empty
    if(strlen($dataBase[$i])<=2){
        continue;
    }



    //Split array based on separator
    $splitedArr = explode("|",$dataBase[$i]);

    //store key value pairs
    foreach($splitedArr as $records){

        //split key and values
        $tempArr = explode(":",$records);
        
        //if there is multiple values based on comma(,), store in specific array
        if(str_contains($tempArr[1],","))
        {
            //Declare tot variable to store total of marks or subjects
            $tot = 0;

            //split an array using comma(,)
            $subArr = explode(",",$tempArr[1]);

            //To store a key value pair of subjects
            foreach($subArr as $subjects){
                $subject = explode("-",$subjects);
                $structArr[$i][trim($tempArr[0])][trim($subject[0])] = trim($subject[1]);
                //total is stored in tot variable
                $tot += trim($subject[1]);

            }
            $structArr[$i]["Total"][trim($tempArr[0])]= $tot;


        }else{
        //stores only single values 
        $structArr[$i][trim($tempArr[0])]= trim($tempArr[1]);
        }
    }



    
}

print_r($structArr);



?>