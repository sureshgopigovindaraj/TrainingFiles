<?php

echo "File in same folder\n";
include "includefile.php";
// include "includefile1.php"; just display warning

echo "\nFile in external folder\n";


include "E:/Infi/php/outerinclude.php";
echo "\nFile with  folder .txt \n";
include "include/fileinclude1.txt";

echo "\nFile using require\n";

require "includefile.php";
require "includefile.php";

echo "\nFile using require_once()\n";

require_once "include/fileinclude1.txt";
require_once "include/fileinclude1.txt";

echo "\nFile using include_once()\n";

include_once "include/fileinclude2.php";

print_r($arr);
$arr["name"]="prakash";

print_r($arr);

?>