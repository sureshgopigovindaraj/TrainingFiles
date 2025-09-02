<?php

    trait Trait1{
        public function add(){
            echo "Trait 1";
        }
    }
    // trait Trait1{

    // }
    trait Trait2{
        // public function add(){
        //     echo "Trait2";
        // }
        public function sub(){
            echo "sub trait2";
        }
    }

    class class1{
        use Trait1;
        use Trait2;

        public function add()
        {
            echo "class";
        }
        public function sub(){
            echo "sub class";
        }
    }
    $Trait1 = new class1;
    $Trait1->add();
    $Trait1->sub();



    

?>