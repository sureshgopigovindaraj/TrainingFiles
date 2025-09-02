<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User page</title>
    <link rel="stylesheet" href="styles/style.css">
    <style>
        .header h1{
            display: inline-block;
        }
        .header>a{
            text-align: right;
            display: inline-block;
            position: relative;
            right: 0px;
            top: 0px;
            text-decoration: none;
        }
        
        div[class~="row"] .flight-data{
            width: 100%;
            /* border: 2px solid gray; */
        }
        .row{
            flex-direction: column;
        }
        div[class~="row"] >div:last-child{
            /* background-color: #5f727800; */
            /* display: inline-block; */
            border-radius: 0px 0px 20px 20px ;
            text-align: right;
        }
        .view>a {
            display: inline-block;
            /* background-color: ; */
        }
        .row>div:last-child{
            padding: 12px 20px;
        }
    </style>
</head>
<body>

<?php
// Declaration of flight datas
// error_reporting(0);
include_once("connect_mysql.php");
include_once("arrays.php");
include_once("filter.php");

?>
    
<div class="header">
        <h1>User Page</h1>
        <a href="">Saved</a>
    </div>

    <div class="poster">
        <h1>Search your flights</h1><br>
    </div>
    <div class="body-content">
        <div class='row'>
            <form action="user_page.php" method="post" target="_self" enctype="application/x-www-form-urlencoded">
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
                    echo "<div class='row'>";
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
                        <div>".(isset($values["travel_time"])?$values["travel_time"]:"")."</div>
                    </div>";
                    echo "<div class='cell'>
                    <div>$values[arrival_time]</div>
                        <div>$values[dest_code]</div>
                        <div>$values[dest]</div>
                        <!--<div>$values[arrival_date]</div>-->
                    </div>";
                    echo "<div class='cell'>
                        <div><b>Price</b>".($values['base_fare']+$values['tax'])."</div>
                    </div>";
                    echo "</div>";
                    echo "<div class='view'>";
                    echo"<a href='http://localhost/php/Infi/project/view_details.php?id=$values[via_flight_id]' target='_self'>View details</a>";
                    echo "</div>";
                    echo "</div>";
                }
                
            ?>
    </div>
    

</body>
</html>