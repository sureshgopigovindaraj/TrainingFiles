<?php
    interface inter{
        function sum($a, $b);
    }

    
    abstract class example implements inter{
        function sum($a, $B){
            echo "example";
        }
    }

    class example2 extends example{
        function sum($a, $b){
            echo "EXAMPLE 2";
        }
    }

    $e = new example2;
    $e ->sum(1,2);


?>