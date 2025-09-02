<?php
    namespace file1;
    include "namespace.php";



    $a = new A();
    $a -> a();


    /*
    // use of another file namesapce
    $obj = new file1\A(); // error
    $obj ->a();


    $b = new file1\B;
    $b->b();


    // namespace file1;
    // $obj = new file1\A(); //error
    // $obj ->a();


    use file1\A as A;

    $a = new A();
    $a ->a();
    */
    
    // Two way to use namespace

    // 1
    $e = new \file1\A();
    $e ->a();


    // 2
    use file1\A;
    $f = new A();
    $f ->a();
        



?>