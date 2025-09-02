<?php

    namespace space1;

    class A{
        function ret(){
            echo "space1";
        }
    }

    namespace space2;

    class A{
        function ret(){
            echo "space2";
        }
    }


    $obj1 = new \space1\A();

    $obj1 -> ret();

    use space2\A as fun;

    $obj2 = new fun();

    $obj2 -> ret();



?>