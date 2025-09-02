<?php

    namespace file1;
    class A{
        function a(){
            echo "hi this is namespace file1";
        }
    }

    class B{
        function b(){
            echo "file 1 namespace's B class";
        }
    }


    /*
    // Method 1

    $a = new \file1\A();
    $a ->a();

    // Method 2
    $b = new A();
    $b ->a();

    // $c = new file1\A(); error 

    // Method 3
    use file1\A;
    $d = new A();
    $d -> a();
*/



?>