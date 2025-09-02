<?php
//Student details and their result

$studentDetails = [["studentID" => 1, "Name" => "Suresh" ,"Qualification" => "UG", "subject" => ["Tamil" => 35 , "English" => 40, "Maths" => 40]],
["studentID" => 2, "Name" => "Gopi" ,"Qualification" => "PG", "subject" => ["Tamil" => 50 , "English" => 89, "Maths" => 57]],
["studentID" => 3, "Name" => "Prakash" ,"Qualification" => "UG", "subject" => ["Tamil" => 90 , "English" => 67, "Maths" => 87]],
["studentID" => 4, "Name" => "Udhaya" ,"Qualification" => "PG", "subject" => ["Tamil" => 87 , "English" => 89, "Maths" => 89]],
["studentID" => 5, "Name" => "Nandha" ,"Qualification" => "UG", "subject" => ["Tamil" => 67 , "English" => 56, "Maths" => 92]],
["studentID" => 6, "Name" => "Kartik" ,"Qualification" => "UG", "subject" => ["Tamil" => 78 , "English" => 75, "Maths" => 97]],
["studentID" => 7, "Name" => "Gowtham" ,"Qualification" => "PG", "subject" => ["Tamil" => 99 , "English" => 65, "Maths" => 56]],
["studentID" => 8, "Name" => "vijay" ,"Qualification" => "PG", "subject" => ["Tamil" => 56 , "English" => 37, "Maths" => 39]]];

$qualification = ["UG" => 40, "PG" => 50];



echo "\nBefore process\n";
print_r($studentDetails);

$passMark = 50;
$total = 0;
$result = true;


//Arrays for store rank
$ugRank =[]; 
$pgRank =[];
$overallRank =[];
// foreach($studentDetails as )
for($i = 0 ; $i < count($studentDetails); $i++){
    $total =0 ;
    $result = true;
    $passMark = $qualification[$studentDetails[$i]["Qualification"]];
    foreach($studentDetails[$i]["subject"] as $tempval ){
        $total += $tempval;
        if($tempval >= $passMark)
            $result = ($result && true);
        else 
            $result = ($result && false);
    }
    // if($total > count($studentDetails[$i]["subject"]) * $passMark){
    //     $studentDetails[$i]["result"] = "Pass";
    // }else{
    //     $studentDetails[$i]["result"] ="Fail";
    // }

    if($result)
        $studentDetails[$i]["result"] = "Pass";
    else
        $studentDetails[$i]["result"] ="Fail";


    $studentDetails[$i]["Total"] = $total;    
    $studentDetails[$i]["Average"] =sprintf("%.2f",$total/count($studentDetails[$i]["subject"]));
    if($studentDetails[$i]["Qualification"] == "UG" && $result)
        $ugRank[$studentDetails[$i]["Name"]] =$total;
    elseif($result)
        $pgRank[$studentDetails[$i]["Name"]] =$total;
    if($result)
        $overallRank[$studentDetails[$i]["Name"]] = $total;



}

echo "\nResult is :\n";
print_r($studentDetails);

print("\n");
//Ranking based on qualification
// print_r($ugRank);

//Sort the ug rank
arsort($ugRank);

//Sort the pg rank
arsort($pgRank);

//Sort overall
arsort($overallRank);


echo "\nUG Rank List\n";

$place =0;
foreach($ugRank as $name => $mark)
{
    echo $name ,"({$mark}) : ",++$place,"\n";
    foreach($studentDetails as $key => $arr){
        if($arr['Name'] == $name){
            $studentDetails[$key]["UGRank"] = $place;
        }
    }}

echo "\nPG Rank List\n";
$place = 0;

foreach($pgRank as $name => $mark)
{
    echo $name ,"({$mark}) : ",++$place,"\n";
    foreach($studentDetails as $key => $arr){
        if($arr['Name'] == $name){
            $studentDetails[$key]["PGRank"] = $place;
        }
    }}

echo "\nOverall Rank List\n";
$place = 0;

foreach($overallRank as $name => $mark)
{
    echo $name ,"({$mark}) : ",++$place,"\n";
    foreach($studentDetails as $key => $arr){
        if($arr['Name'] == $name){
            $studentDetails[$key]["OverallRank"] = $place;
        }
    }    


}

print_r($studentDetails);




?>
