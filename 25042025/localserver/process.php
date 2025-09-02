<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Filter using API</title>
    <link rel="stylesheet" href="styles/style.css">
</head>
<body>
    <?php
    include_once("form.php");
    ?>
        <?php
        //This system API key 
        $api= "jacksparaw";

        $from = isset($_POST['origin']) ? $_POST['origin'] : "";
        $to = isset($_POST['destination']) ? $_POST['destination'] : "";
        $date = isset($_POST['date']) ? $_POST['date'] : "";
        $action = isset($_POST['action']) ? $_POST['action'] : "";

        $prepareJson['data']= json_encode(['from' =>$from, 'to' => $to, 'date' => $date]);
        $prepareJson['action']= $action;


        //curl part starts
        $crl = curl_init();
        curl_setopt($crl,CURLOPT_URL,"http://localhost/php/Infi/25042025/apiserver/apiprocess.php");
        curl_setopt_array(
            $crl,array(
                CURLOPT_ENCODING =>'',
                CURLOPT_HTTPHEADER =>array(
                    // "Content-type: application/json",
                    "API-KEY: $api",
                ),
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST =>true,
                CURLOPT_POSTFIELDS => $prepareJson,
            )
        );

        // Execute the curl
        $resultData = curl_exec($crl);
        curl_close($crl);

        // decode json server data
        if(json_decode($resultData,true)!= null && empty(json_decode($resultData,true))){
            $data = json_decode($resultData,true);
            // echo "decoded result";
        }
        else{
            echo "<h4>$resultData</h4>";
            die;
        }
        // var_dump($data);
        
        echo "<table>
            <tr>
                <td>Source</td>
                <td>Destination</td>
                <td>Departure Time</td>
                <td>Arrival Time</td>
                <td>Airline Code</td>
                <td>Layover Time</td>
                <td>travel Time</td>
                <td>Flight Number</td>
            </tr>";
            if(count($data) == 0){
                echo "<tr>
                    <td colspan = '8'><b>No flights</b></td>
                </tr>";
            }else
            foreach($data as $row){
                echo "<tr>";
                foreach($row as $key => $single){
                    if($key == 'id') continue;
                    echo "<td>$single</td>";
                }
                echo "</tr>";
            }

        echo "</table>";

        
        ?>
        
</body>
</html>


