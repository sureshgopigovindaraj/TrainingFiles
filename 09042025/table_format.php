<?php


$data =array( 
    array(
    "name" =>"suresh",
    "age" =>10,
    ),
    array(
        "name" =>"suresh",
        "age" =>10,
    ),
    array(
        "name" =>"suresh",
        "age" =>10,
    ),
    array(
        "name" =>"suresh",
        "age" =>10,
    ),   
    array(
        "name" =>"suresh",
        "age" =>10,
    ),   
    array(
        "name" =>"suresh",
        "age" =>10,
    ),   
    array(
        "name" =>"suresh",
        "age" =>10,
    ),      
);


echo "<table cellspacing = '10px' cellpadding='10px' border='1' width ='0'>
    <tr>
        <th>name</th>
        <th>age</th>
    </tr>";



foreach($data as $values){
    echo "<tr>";
    foreach($values as $val){
        echo "<td>$val</td>";
    }
    echo "</tr>";

}

echo "</table>";



?>


