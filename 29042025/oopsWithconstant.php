<?php

    define("NAME","suresh");
    // const NUMBER = 9360128982;
    class constant{
        public $name = NAME;
        // define("NAME","suresh"); error
        const NUMBER = 9360128982;
        // public $number = NUMBER; error
        function __construct()
        {
            echo NAME;
            // echo NUMBER; error
            echo self::NUMBER;
        }
    }

    $obj = new constant();
    // $obj = new constant();
    echo "Constant using class";
    echo "use of define()";
    echo NAME;
    echo $obj ->name;
    // echo $obj->NUMBER;
    // echo $obj ->
    // echo NUMBER;


?>