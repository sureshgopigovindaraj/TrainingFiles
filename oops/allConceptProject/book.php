<?php

    namespace booking;
    include "busDetails.php";

    use bus\busData; 
    class Bus extends busData{
        function book($userName, $noOfSeats){
            if(parent::getSeat() > $noOfSeats){
                parent::setSeat(parent::getSeat()-$noOfSeats);
            }
            
        }
    }




?>  