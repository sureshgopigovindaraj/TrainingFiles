<?php
    // Intro to namespace
    namespace batch1;
    class batch{
        function value(){
            echo "Batch1 namespace";
        }
    }

    namespace batch2;
    class batch{
        function var(){
            echo "batch 2";
        }
    }

    class bat{

    }


    $obj  = new batch;
    $obj -> var();
    // $obj -> value();

    $obj2 = new \batch1\batch; 
    $obj2 -> value();

    $obj3 = new \batch2\bat;






    // include "batch.php";
    // include "batch2.php";

    // use batch1\batch;

    // $obj = new batch;
    // $obj ->value();

    // // use batch2\batch;

    // $obj1 = new batch2\batch;
    // $obj1 ->value();


    




?>

