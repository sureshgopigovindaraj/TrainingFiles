<?php
// 3) How many passenger are above 35 years?
require_once("jsonData.php");


$AgeCount = 0;

foreach($airlinedata as $index){
    foreach($index as $key => $indexArr)
    {
        if($key == 'passengers')
        {
            // echo "in passenger\n";
            foreach($indexArr as $passValues){
                foreach($passValues as $passKey => $passValue){
                    if($passKey == "date_of_birth"){
                        // echo "in date of birth\n";
                        // echo $passValue;
                        // $dob = date_create($passValue);
                        $bdate = date_format(date_create($passValue),"Y");
                        $tdate = date("Y");
                        if(($tdate - $bdate)>35)
                            $AgeCount++;

                    }
                }

            }
        }
    }
}


echo "The number of passengers are above 35 years ",$AgeCount;



?>