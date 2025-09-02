<?php
    $file1 = fopen("filehandling/filehandlingfunctions/textfile.txt","r");

    $cont = file_get_contents("filehandling/filehandlingfunctions/textfile.txt");

    // echo $cont;
    var_dump($cont);


    $fr = readfile("filehandling/filehandlingfunctions/textfile.txt");

    echo $fr;

    $file2 = fopen("filehandling/filehandlingfunctions/textfile.txt","r+");


    echo $file1."\n";
    echo $file2."\n";






    if(fclose($file1))
    echo "Closed successfully!";



?>