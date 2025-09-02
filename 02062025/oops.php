<?php
    class OopsWithConstructor{
        public function __construct()
        {
            echo "Constructor part";

            // Method 1
            // $this->methiod1();
            
            // Method 2 
            // self::methiod1();

            // Method 3
            // $obj = new OopsWithConstructor();
            // $obj->methiod1();
        }

        public function methiod1(){
            echo "Function part";
        }


    }

    // $obj = new OopsWithConstructor();




?>