<?php


$var = "Hello world";

echo $var[0];

/*
print("\n");

//Print last value
echo $var[-1];


//In Built string functions

//Uppercase
echo strtoupper($var);
print("\n");

//Lowercase
echo strtolower($var);
print("\n");

//First to upper
echo ucfirst($var);
print("\n");

//Fist to lower
echo lcfirst($var);
print("\n");

//upper first letter to all
echo ucwords($var);
print("\n");

//lower first word to all
//there is no lcwords, 
print("\n");

//length of string
echo strlen($var);
print("\n");

//To print string from specific char 
print("\n");
$var = "hello world!";
echo strchr($var,"o");
print("\n");

echo strchr($var,"");
print("\n");

echo strchr($var,"x");  //prints nothing
print("\n");

//Print from 
echo strchr($var,"l",false);   //Default
print("\n");

echo strchr($var,"l",true);
print("\n");

echo "\nUse of integer ".strchr($var,0);   //it prints nothing 
print("\n");


//substr 

$var = "hello world!";

echo substr($var,7); //prints from 7


echo substr($var, -12, 6);  //prints hello


//string  replace

$repl = "Hello worooood";

// $count = 3;
$repl = str_replace("l",10,$repl,$count);

echo $repl;
echo " total changed ".$count;//returns how many changes
print("\n");

//echo usage 
echo "hello"," World";
print("\n");
echo ("Hello"."world");
echo "\n",'\n$var is consider as a string';



print("\n");
//strtr() string translate  like substr()
$tempvar ="Hello world! to all";

echo strtr($tempvar,"H","a");
echo "\n",strtr($tempvar,0,10); //nothing different


echo "\n", $tempvar;
print("\n");

//strstr like a strchr but here we can use for strings
$result = strstr($tempvar,"worl",true);

// echo strchr($tempvar,"worl",true);   same
echo "\n",$result;
var_dump($result);


print("\nstrpos  ");

$tempvar = "Hello world oo";
//strpos
echo strpos($tempvar,"l",2);//checks after 2 position



print("\n");
//trim

$tempvar = "#####Hello world####";
echo trim($tempvar,"#");

//ltrim
// $tempvar = "     Hollow###";         
echo "\n".ltrim($tempvar,"#");    //Default remove space

//rtrim

echo rtrim($tempvar,"#");


print("\nExplode");
//explode
$tempvar = "Hi i am suresh gopi from salem";
$temparr = explode(" ",$tempvar,2);

// print_r(explode("suresh",$tempvar,7));
print_r($temparr);

echo $tempvar;

print("\n");
//implode
$temparr = [1,2,3,4,5];

echo implode(" ",$temparr); //seperator optional

print("\n");

// print("nvri$tempvar");
// var_dump("Hello"."world");


print("\n");
// echo "hello{$tempvar}";

//strip_tags
$tempvar = "<h1>Hello world</h1> <h2> Hii</h2>";

echo strip_tags($tempvar,"<h1>");

print("\n");
*/

//html_entity_decode

$tempvar = "A &amp; B is &#039; &apos; &apos;  &quot; &letters";
echo html_entity_decode($tempvar,ENT_DISALLOWED);
echo $tempvar;




print("\n");
$tempvar = "Hello &quot; ' '  &apos; &yen; <? >@ Special chars &#039; &quot; &gt; &lt; &amp; ";

echo htmlentities($tempvar);
print("\n");

echo htmlspecialchars_decode($tempvar);


print("\n");
$tempvar = " ' \" > < & * +";

echo htmlspecialchars($tempvar);
print("\n");

$name = "Ajay";
$age = 10;
$temparr = ["name" => "suresh", "age" => 20, "Qualification" => "BE"];


extract($temparr,EXTR_SKIP);
echo $name;
echo $age;
// echo $temp_age;

// echo $temp_Qualification;

// echo $temp_name;

print("\n");
//http_built_query()

$temparr = ["name" =>"suresh h", "age"=>[10,20,40]];
echo http_build_query($temparr,"temp");


print("\n");
print("\n");
print("\n");
print("\n");

$html = "
<h1>Hello world </h1>
<h3>Nothing here!</h3>
<table border = 2>
    <th>
        <tr>Sno</tr>
        <tr>Sname</tr>
        <tr>Mark</tr>
    </th>
    <td>
        <tr>1</tr>
        <tr>Suresh</tr>
        <tr>70</tr>
    </td>
    <td>
        <tr>2</tr>
        <td>Gopi</td>
        <td>90</td>
    </td>
</table>";

$input="$ <> '";
echo htmlentities($html);

$html1="&lt;h1&gt;Hello world &lt;/h1&gt;
&lt;h3&gt;Nothing here!&lt;/h3&gt;
&lt;table border = 2&gt;
    &lt;th&gt;
        &lt;tr&gt;Sno&lt;/tr&gt;
        &lt;tr&gt;Sname&lt;/tr&gt;
        &lt;tr&gt;Mark&lt;/tr&gt;
    &lt;/th&gt;
    &lt;td&gt;
        &lt;tr&gt;1&lt;/tr&gt;
        &lt;tr&gt;Suresh&lt;/tr&gt;
        &lt;tr&gt;70&lt;/tr&gt;
    &lt;/td&gt;
    &lt;td&gt;
        &lt;tr&gt;2&lt;/tr&gt;
        &lt;td&gt;Gopi&lt;/td&gt;
        &lt;td&gt;90&lt;/td&gt;
    &lt;/td&gt;
&lt;/table&gt;";
// echo html_entity_decode($html1);
// echo $html;

/*

*/



echo chr(13);
echo ord('ab');     //takes first character

?>