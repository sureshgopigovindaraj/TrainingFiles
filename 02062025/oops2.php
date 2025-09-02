<?php

    include("oops.php");
    // class Oops{
    //     public function __construct()
    //     {
    //         $obj = new OopsWithConstructor();
    //         echo "File construct oops2";

    //     }

    //     public function inheritMethod(){
    //         $obj = new OopsWithConstructor();
    //         $obj->methiod1();
    //     } 

    // }
    class Oops extends OopsWithConstructor{
        public function __construct()
        {
            echo "File construct oops2\n";

        }

        public function inheritMethod(){
            echo "Inherited method\n";
            $this->methiod1();
        } 

    }

    $obj1 = new Oops();
    $obj1 ->inheritMethod();



?>