<?php

    class classA{
        public function add($aa){
            $this -> a =$aa;
        }
        public function show(){
            echo $this ->a;
        }
    }


    $c = new classA;
    echo $c ->add(1);
    echo $c->show();

?>