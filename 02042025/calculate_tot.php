<?php

$studentGrades = array(
    "Allice" => array(
        "Maths" => 90,
        "Science" => 85,
        "History" => 92
    ),
    "Babu" => array(
        "Maths" => 78,
        "Science" => 88,
        "History" => 80
    ),
    "Charlie" => array(
        "Maths" => 95,
        "Science" => 91,
        "History" => 89
    )
);


$markList=[];

foreach($studentGrades as $key => $values)
{
    $tot=0;
    foreach($values as $studentKey => $value)
    {
        if($studentKey == 'Maths' or $studentKey == 'Science')
        $tot += $value;
    }
    $markList[$key] = $tot;
}

// total marks
print_r($markList);


// find the average
$avgs =[];



?>