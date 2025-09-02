<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>details</title>
    <link rel="stylesheet" href="styles/style.css">
    <style>
        .row{
            width: 90%;
            border: 2px solid lightslategray;
        }
        .row>form{
            width: 100%;
            display: flex;
            flex-direction: column;
            
        }
        .row>form .single_data{
            /* display: inline-block; */
            width: 100px;
            flex: auto;
        }

        
    </style>
</head>
<body>
    <?php
    // echo "<pre>";
        include_once("connect_mysql.php");
        include_once("arrays.php");
        $id_data =  isset($_GET['id'])?$_GET['id']:-1;
        $view_query = 'SELECT via_flight_id,
        airline_name,
        airline_code,
        flight_number,
        s.airport_code AS source_code,
        s.city AS source,
        d.airport_code AS dest_code,
        d.city AS dest,
        departure_date,
        departure_time,
        concat(departure_date," ",departure_time) AS dep_time,
        arrival_date,
        arrival_time,
        concat(arrival_date," ",arrival_time) AS arr_time,
        base_fare,
        tax,
        base_fare+tax AS price 
        FROM via_flights AS vf 
        LEFT JOIN 
        airline_details AS air_detail 
        ON 
        vf.r_airline_id = air_detail.airline_id 
        LEFT JOIN 
        flight_details AS fd 
        ON 
        vf.r_flight_id = fd.flight_id 
        LEFT JOIN airport_details AS s 
        ON vf.from_airport = s.airport_id 
        LEFT JOIN 
        airport_details AS d 
        ON 
        vf.to_airport = d.airport_id WHERE via_flight_id = '.$id_data.';';

        $view_result = mysqli_query($conn,$view_query);

        $view_data = mysqli_fetch_all($view_result,MYSQLI_ASSOC);
        
        // print_r($view_data);









?>
<div class="header">
    <h1>User Page</h1>
</div>
<div class="poster">
    <h1>Flight details</h1><br>
</div>
<div class="row">
    <form action="" method="post">
    <?php
    foreach($view_data as $value){
        echo"
    <div class='single_data'>
        <b>Airline Name</b><span>data</span>
    </div>
    <div class='single_data'>
        <b>Airline Code</b><span>data</span>
    </div>
    <div class='single_data'>
        <b>Flight Number</b><span>data</span>
    </div>
    <div class='single_data'>
        <b>Source Code</b><span>data</span>
    </div>
    <div class='single_data'>
        <b>From</b><span>data</span>
    </div>
    <div class='single_data'>
        <b>Destination Code</b><span>data</span>
    </div>
    <div class='single_data'>
        <b>To</b><span>data</span>
    </div>
    <div class='single_data'>
        <b>Departure Date</b><span>data</span>
    </div>
    <div class='single_data'>
        <b>Departure Time</b><span>data</span>
    </div>
    <div class='single_data'>
        <b>Arrival Date</b><span>data</span>
    </div>
    <div class='single_data'>
        <b>Arrival Time</b><span>data</span>
    </div>
    <div class='single_data'>
        <b>Traval Time</b><span>data</span>
    </div>
    <div class='single_data'>
        <b>Base Fare</b><span>data</span>
    </div>
    <div class='single_data'>
        <b>Tax</b><span>data</span>
    </div>
    <div class='single_data'>
        <b>Total Fare</b><span>data</span>
    </div>
    <button type='submit'>Save</button>
    <a href='http://localhost/php/Infi/project/user_page.php'>cancel</a>
    ";
    }





    ?>
    </form>
</div>

</body>
</html>