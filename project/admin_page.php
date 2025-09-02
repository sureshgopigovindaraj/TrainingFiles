<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Air infiniti</title>
    <link rel="stylesheet" href="styles/style.css">
</head>
<body>

    <div class="header">
        <h1>Admin Page</h1>
    </div>

    <div class="poster">
        <h1>Add new Flight</h1><br>
        <a href="http://localhost/php/Infi/project/admin_page.php?add=1">click to add</a>
    

<?php

error_reporting(0);

include_once("connect_mysql.php");
include_once("add_new.php");
include_once("arrays.php");
include_once("filter.php");



if(!empty($_REQUEST) and isset($_REQUEST['add'])){
    if($_REQUEST['add'] ==1){
        ?>
            <div class="new">
                <form action="http://localhost/php/Infi/project/admin_page.php" method="post" target="_self">
                    <div>
                        <label for="airname">Airline</label>
                        <select name="airline_code" id="airname">
                            <?php 
                                foreach($airline as $airline_data){
                                    echo "<option value='$airline_data[airline_code]'>$airline_data[airline_name]  ( $airline_data[airline_code] )  </option>";  
                                }
                            ?>
                        </select>
                    </div>
                    <div>
                        <label for="flight_number">Flight number</label>
                        <select name="flight_number" id="flight_number">
                            <?php 
                                foreach($flight as $flight_data){
                                    echo "<option value='$flight_data[flight_number]'>$flight_data[flight_number]  ( $flight_data[airline_code] )  </option>";  
                                }
                            ?>
                        </select>
                    </div>
                    <div>
                        <label for="from_airport">Origin</label>
                        <select name="from_airport" id="from_airport">
                            <?php 
                                foreach($airport as $airport_data){
                                    echo "<option value='$airport_data[airport_code]'>$airport_data[city]</option>";  
                                }
                            ?>
                        </select>
                    </div>
                    <div>
                        <label for="to_airport">Destination</label>
                        <select name="to_airport" id="to_airport">
                            <?php 
                                foreach($airport as $airport_data){
                                    echo "<option value='$airport_data[airport_code]'>$airport_data[city]</option>";  
                                }
                            ?>
                        </select>
                    </div>
                    <div>
                        <label for="base_fare">Base Fare</label>
                        <input type="text" name="base_fare" id="base_fare" placeholder="base-fare" required>
                    </div>
                    <div>
                        <label for="tax">Tax</label>
                        <input type="text" name="tax" id="tax" placeholder="tax" required>
                    </div>
                    <div>
                        <label for="depart_date">Departure Date</label>
                        <input type="date" name="depart_date" id="depart_date" value='<?= date("Y-m-d")?>' placeholder="depart_date" required>
                    </div>
                    <div>
                        <label for="depart_time">Departure Time</label>
                        <input type="time" name="depart_time" id="depart_time" placeholder="depart_time" value="<?=date('H:i')?>" required>
                    </div>
                    <div>
                        <label for="arrival_date">Arrival Date</label>
                        <input type="date" name="arrival_date" id="arrival_date" placeholder="arriaval_date"value='<?= date("Y-m-d")?>' required>
                    </div>
                    <div>
                        <label for="arrival_time">Arrival Time</label>
                        <input type="time" name="arrival_time" id="arrival_time" placeholder="arrival_time" value="<?=date('H:i')?>" required>
                    </div>
                    <br>
                    <input type="number" name="add" value="0" hidden>
                    <button type="submit">add</button>
                    <a href="http://localhost/php/Infi/project/admin_page.php">Cancel</a>
                </form>
            </div>
<?php
    }
}



if(isset($_GET['update']) and isset($_GET['via_id']))
    if($_GET['update'] == 1){
        echo"<style>
        div[class~= '$_GET[via_id]']{
            display: block;
        }
        div[class~= 'f$_GET[via_id]']{
            display: none;
        }
        </style>";
    }


?>
    </div>



    <div class="body-content">
        <div class='row'>
            <form action="admin_page.php" method="post" target="_self" enctype="application/x-www-form-urlencoded">
                    <fieldset>
                        <legend>From</legend>
                        <input type="text" placeholder="origin" id="source" name="source" value="<?php isset($_POST['source'])?$_POST['source']:''?>" required>
                    </fieldset>
                    <fieldset>
                        <legend>To</legend>
                    <input type="text" placeholder="destination" id="destination" name="destination" value="<?php !empty($_POST['destination'])?$_POST['destination']:''?>" required>
                    </fieldset>
                    <fieldset>
                        <legend>Date</legend>
                        <input type="date" value="<?php echo date("Y-m-d")?>" id="date" name="date" value="<?php isset($_POST['date'])?$_POST['date']:''?>">
                    </fieldset>
                    <br>
                    <button type="submit">Search</button>
            </form>
        </div>
            <?php
                foreach($data as $values){
                    echo "<div class='row f$values[via_flight_id]'>";
                    echo "<div class='flight-data'>";
                    foreach($values as $key => $val){
                        
                    }
                    echo "<div class='cell'>
                        <div>$values[airline_name]</div>
                        <div>$values[airline_code]$values[flight_number]</div>
                    </div>";
                    echo "<div class='cell'>
                        <div>$values[source_code]</div>
                        <div>$values[departure_time]</div>
                        <div>$values[source]</div>
                        <!-- <div>$values[departure_date]</div> -->

                    </div>";
                    echo "<div class='cell'>
                        <div>$values[travel_time]</div>
                    </div>";
                    echo "<div class='cell'>
                    <div>$values[arrival_time]</div>
                        <div>$values[dest_code]</div>
                        <div>$values[dest]</div>
                        <!--<div>$values[arrival_date]</div>-->
                    </div>";
                    echo "<div class='cell'>
                        <div><b>Base fare</b>- $values[base_fare]</div>
                        <div><b>Tax</b>- $values[tax]</div>
                    </div>";
                    echo "</div>";
                    echo "<div>
                            <form action='http://localhost/php/Infi/project/admin_page.php' method = 'get'>

                                <input type='number' name='via_id' id='' value=$values[via_flight_id] hidden>
                                <input type='number' name='update' id='' value = '1' hidden>
                                <button type='submit' title ='edit'>edit</button>
                            </form>
                            <form action='http://localhost/php/Infi/project/delete_fligth_details.php' method='post' target = '_self'>
                                <input type='number' name='via_id' id='1' value=$values[via_flight_id] hidden>
                                    <button type='submit'>Delete</button>
                            </form>
                        </div>";
                    echo "</div>";
            
                    echo "<div class='update-data $values[via_flight_id]'>
                    
                    <form action='http://localhost/php/Infi/project/add_new.php' method='post' target='_self'>
                        <input type='number' name='via_flight_id' id='' value=$values[via_flight_id] hidden>
                        <div>
                            <label for='airname'>Airline</label>
                            <input type='text' name='airline_code'id='airname' placeholder='Flight-number' value='$values[airline_code]' required>
                        </div>
                        <div>
                            <label for='flight_number'>Flight number</label>
                            <input type='text' name='flight_number' placeholder='Flight-number' value='$values[flight_number]' required>
                        </div>
                        <div>
                            <label for='from_airport'>Origin</label>
                            <input type='text' name='from_airport' placeholder='from_airport_code' value='$values[source_code]' required>
                        </div>
                        <div>
                            <label for='to_airport'>Destination</label>
                            <input type='text' name='to_airport' placeholder='to-airport-code' value='$values[dest_code]' required>
                        </div>
                        <div>
                            <label for='base_fare'>Base Fare</label>
                            <input type='text' name='base_fare' placeholder='base-fare' value='$values[base_fare]' required>
                        </div>
                        <div>
                            <label for='tax'>Tax</label>
                            <input type='text' name='tax' placeholder='tax' value='$values[tax]' required>
                        </div>
                        <div>
                            <label for='depart_date'>Departure Date</label>
                            <input type='date' name='depart_date' placeholder='depart_date' value='$values[departure_date]' required>
                        </div>
                        <div>
                            <label for='depart_time'>Departure Time</label>
                            <input type='time' name='depart_time' placeholder='depart_time' value='$values[departure_time]' required>
                        </div>
                        <div>
                            <label for='arrival_date'>Arrival Date</label>
                            <input type='date' name='arrival_date' placeholder='arriaval_date' value='$values[arrival_date]' required>
                        </div>
                        <div>
                            <label for='arrival_time'>Arrival Time</label>
                            <input type='time' name='arrival_time' placeholder='arrival_time' value='$values[arrival_time]' required>
                        </div><br>
                        <input type='number' name='add' value='0' hidden>
                        <button type='submit'>Update</button>
                        <a href='http://localhost/php/Infi/project/admin_page.php'>Cancel</a>
                    </form>
                </div>";

                }
                
            ?>
    </div>
</body>
</html>




