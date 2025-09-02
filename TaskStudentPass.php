<?php

$passMark = 50;
$studentDatails = [
    ["studentID" => 1,
     "Name" => "Suresh" ,
      "TamilMark" => 70,
       "EnglishMark" => 80,
        "MathsMark" => 14],

    ["studentID" => 2,
     "Name" => "Gopi" ,
      "TamilMark" => 90,
       "EnglishMark" => 40,
        "MathsMark" => 50],

    ["studentID" => 3,
     "Name" => "Prakash" ,
      "TamilMark" => 100,
       "EnglishMark" => 50,
        "MathsMark" => 32],

    ["studentID" => 4,
     "Name" => "Udhaya" ,
      "TamilMark" => 27,
       "EnglishMark" => 60,
        "MathsMark" => 67],

    ["studentID" => 5,
     "Name" => "Nandha" ,
      "TamilMark" => 99,
       "EnglishMark" => 56,
        "MathsMark" => 70],

    ["studentID" => 6,
     "Name" => "Kartik" ,
      "TamilMark" => 35,
       "EnglishMark" => 23,
        "MathsMark" => 90],

    ["studentID" => 7,
     "Name" => "Gowtham" ,
      "TamilMark" => 23,
       "EnglishMark" => 89,
        "MathsMark" => 80],
        
    ["studentID" => 8,
     "Name" => "vijay" ,
      "TamilMark" => 67,
       "EnglishMark" => 67,
        "MathsMark" => 50]
    ];


//Variable for store the count of passed student
$EnglishCount= 0;
$TamilCount = 0;
$MathsCount = 0;

//Find the people get passmark
for ($i = 0 ; $i < count($studentDatails) ; $i++){
    if($studentDatails[$i]['TamilMark'] > $passMark){
        echo $studentDatails[$i]['Name']." is passed in Tamil \n";
        $TamilCount++;
    }
    if($studentDatails[$i]['EnglishMark'] > $passMark){
        echo $studentDatails[$i]['Name']." is passed in English \n";
        $EnglishCount++;
    }
    if($studentDatails[$i]['MathsMark'] > $passMark){
        echo $studentDatails[$i]['Name']." is passed in Maths\n";
        $MathsCount++;
    }
    
}

echo "Total student passed in Tamil : ".$TamilCount;
print("\n");
echo "Total student passed in English : ".$EnglishCount;
print("\n");
echo "Total student passed in Maths : ".$MathsCount;


//List of Student who are passed 

$passListTamil =[];
$passListEnglish =[];
$passListMaths =[];

for($i = 0 ;$i < count($studentDatails);$i++){
    if($studentDatails[$i]['TamilMark'] > $passMark){
        $passListTamil[] = $studentDatails[$i]["Name"];
    }
    if($studentDatails[$i]['EnglishMark'] > $passMark){
        $passListEnglish[] = $studentDatails[$i]["Name"];
    }
    if($studentDatails[$i]['MathsMark'] > $passMark){
        $passListMaths[] = $studentDatails[$i]["Name"];
    }
}

print("\nStudent list passed in Tamil\n");
foreach( $passListTamil as $passTamil){
    echo $passTamil,"\n";
}

print("\nStudent list passed in English\n");
foreach( $passListEnglish as $passEnglish){
    echo $passEnglish,"\n";
}
print("\nStudent list passed in Maths\n");
foreach( $passListMaths as $passMaths){
    echo $passMaths,"\n";
}



?>