<?php
    echo "<pre>";
    $arr = array(
        'audi','bmw','honda','kia','baw'
    );

    $dupArr= $arr;

    rsort($dupArr);
    echo "Descending array";
    print_r($dupArr);


    //Without using inbuilt functions

    $dupArr1 = $arr;

    // $str = "name";
    // echo $str[0];


    echo "Without using inbuilt function\n";
    echo "Normal array";

    print_r($dupArr1);

    for($i = 0 ;$i < count($dupArr1) ; $i++)
    {
        for($j = $i+1 ;$j < count($dupArr1) ; $j++)
        {
            if($dupArr1[$i]<$dupArr1[$j])    // if($dupArr1[$i][0]<$dupArr1[$j][0]) or strcmp($a,$b)
            {
                $temp = $dupArr1[$i];
                $dupArr1[$i] = $dupArr1[$j];
                $dupArr1[$j] = $temp;
                continue;
            }
        }
    }


    print_r($dupArr1);


    //compare two string using >
    if("ba1"<"bb0"){
        echo "true";
    }
    else{
        echo "false";
    }



    // $a = "audi";
    // $b = "bmw";

    // if(strcmp($a,$b)){

    // }







?>