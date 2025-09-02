<?php
echo "<pre>";
$flights = file_get_contents("flights.json");
$flights = json_decode($flights, 1);

print_r($flights);
// 1.Count of flight details.

echo "1.Count of flight details.\n";

// print(count($flights));
print(array_key_last($flights)+1);  //+1 means it included index of 0



// end()





?>