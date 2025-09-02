<?php
    //interface
    abstract class arithmatic{
        public $num1;
        public $num2;
        abstract function sum();
        abstract function sub();
        function div(){
            self::$num1 = 10;
            self::$num2 = 20;
            echo( $this->num2 - $this->num1 );
        }



    }
    
    class abs extends arithmatic{
        public $num1 = 20;
        public $num2 = 10;

        function sum(){
            echo "sum field";
        }
        function sub(){
            echo "sub field";
        }
    }

    $obj = new abs();
    echo $obj->sum(); 


?>