<?php
    echo "<pre>";

    class arithmatic{
        public $a;
        public $b;
        // Php does not allow the constructor over loading
        function __construct()
        {
            $this->a = 1;
            $this->b =2;
        }
        // function __construct($val1,$val2)
        // {
        //     $this->a = $val1;
        //     $this->b = $val2;
        //     echo "Values stored in public variable\n";

        // }
        function sum(){
            $c = $this->a + $this->b;
            echo $c;
        }
        function sub(){
            echo "substraction method\n";
        }
        function __destruct()
        {
            echo "connection closed\n";
        }
    }

    $obj = new arithmatic(10,20);
    // $obj = new arithmatic();

    print_r($obj);

    $obj->sum();
    $obj->sub();
    echo 1+2;

    $obj =null;
    echo "after make the object null\n";


?>