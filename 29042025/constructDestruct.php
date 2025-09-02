<?php
    echo "<pre>";

    class construct{
        public $name = "Suresh";
        public $age = 20;
        public function __construct($name,$age)
        {
            echo $name;
            echo $age;
            $name = $name;
            $age = $age;
            // static $mark = 20;
            echo $name;
            echo $age;
            $this ->setNow();
            echo "\n";
            self::setNow();

            echo "\nAccess name using self\n";
            // echo self::$name;

        }
        function get(){
            echo $this ->name;
            echo $this ->age;
        }
        static function setNow(){
            echo "Value set ";
        }


        public static $mark;
        static function setMark($mark){
            self::$mark = $mark;
            echo "'value was set'";
        }




    }


    $obj = new construct("Gopi",19);
    print_r($obj);

    $obj ->get();
    $obj ->setNow();

    //using static
    construct::setMark(100);
    echo construct::$mark;
    

?>