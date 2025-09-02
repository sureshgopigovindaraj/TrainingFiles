<?php
    namespace file2;
    include "namespace.php";


    // $a = new file1\A();  //works well
    // $a ->a();


    /* //method1
use file1;

    $b =new \file1\A;
    $b->a();



use file1\A as A;

    $c = new A();
    $c->a();

*/


use file1\{A,B};

    $d = new A();
    $d ->a();

    $e = new B();
    $e ->b();



    $f = new \file1\A();
    


?>