<?php


// method 1
// $file_data = file_get_contents("file.txt");


/*
*
*
*
* fopen
*/
// $file_data = fopen("file.txt","r");
// print_r($file_data);



/*
*
*
fread
fgets
fgetc
*
*
*/



// fread 
// $read_data = fread($file_data,10);
// echo "\n".$read_data;

// fgetc -get single character
/*
$read_data = fgetc($file_data);
echo "\n".$read_data;


// fgets -get single line
$read_data = fgets($file_data);
echo "\n".$read_data;


// get multiple line
while($read_data = fgets($file_data))
    echo $read_data;


fclose($file_data);

$file_data = fopen("file.txt","w");



/*
*
*
*
 fwrite
*
*/
/*
fwrite($file_data,"write content");



// create new file to write a content

// $file_data = fopen("file1.txt","w");


// fwrite($file_data,"write content");

// Append data
$file_data = fopen("file1.txt","a+");

echo "content in file";
while($read_data = fgets($file_data))
    echo $read_data;


if(fwrite($file_data,"\nwrite content"))
{
    echo "\nsuccess";
}


fclose($file_data);



*/

// File handling in CSV
$open_data = fopen("csvfile.csv","r");


$arr = [
    "id"=>10,"name"=>"sureshgopi","age"=>20
];

echo "<pre>";
while($read_data = fgetcsv($open_data)){
    print_r($read_data);
}

// fputcsv($open_data,$arr);



?>