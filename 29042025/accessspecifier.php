<?php

    // echo "nothing";

    class accessSpecifier{
        private $name;
        public static $phoneNumber;
        protected $pincode=636010;
        
        private function setName($name){
            $this->name = $name;
        }
        private static function setPhoneNumber($number){
            // accessSpecifier::$phoneNumber = $number;
            self::$phoneNumber = $number;
        }

        public function __construct($name,$number)
        {
            $this->setName($name);
            accessSpecifier::setPhoneNumber($number);
        }

        public function getName(){
            echo $this->name;
        }

        public function getNumber(){
            echo accessSpecifier::$phoneNumber;
        }

        protected function childFeature(){
            echo "Inherited";
        }

    }

    echo "Before create a object";
    echo accessSpecifier::$phoneNumber;

    $obj = new accessSpecifier("sureshgopi",9360128982);

    echo accessSpecifier::$phoneNumber;
    
    $obj->getName();
    // $obj ->setName("Suresh"); error
    $obj -> getNumber();
    // $obj ->childFeature();   error


?>