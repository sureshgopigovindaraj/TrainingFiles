<?php

    namespace bus;

    class busData{
        private $busName;
        private $busNumber;
        private $seatCount;
        private $availabilty;
        function __construct($busNumber,$busName,$seatCount)
        {
            $this -> busNumber = $busNumber;
            $this -> busName = $busName;
            $this -> seatCount = $seatCount;
        }

        public function setName($name){
            $this -> busName = $name;
        }

        public function setSeat($count){
            $this ->seatCount = $count;
        }

        public function getSeat(){
            return $this -> seatCount;
        }

        public function getBusName(){
            return $this -> busName;
        }
        public function getBusNumber(){
            return $this -> busNumber;
        }

        

    }


?>