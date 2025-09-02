<?php

    class car{
        public $varia = 10;
        var $a = 20;
        
        function value(){
            echo $this ->a;
            
        }
    }

    $obj = new car;
    $obj = new car();

    $obj ->value();


    // abstract class abs{
    //     public $caro = 10;

    // }
    // interface pro{

    // }


?>