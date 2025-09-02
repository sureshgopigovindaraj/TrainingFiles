<?php

    class a{
        public static $var = 10;
        public $var2;
        static function sum(){
            echo "Sum of a";
            echo a::$var;
        }
        function sub(){
            // $var2 = $this->$var+10;
            echo $this->var2;
        }
    }   

    a::sum();

    $a =new a();
    $a->sub();

?>