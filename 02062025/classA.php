<?php

    class A{
        function __construct()
        {
            echo "A's Construcotr<br>";
        }
        function sum(){
            echo "This is A's sum() method<br>";
        
        }

    }

    class B extends A{

        public function __construct()
        {   
            parent::__construct();
            echo "B's Constructor<br>";
        }

        function sub(){
            echo "This is B's sub() method<br>";
        }

        protected function div(){
            echo "B's div method<br>";
        }

    }

    class C extends B{

        function __construct()
        {
            echo "C's Constructor<br>";
            $this -> mod();
            echo "B's protected below<br>";
            // $this -> div();
            self::div();
            echo "parent protected div()<br>";
            parent::div();
            self::sub();
            // self::__construct(); loop


        }

        private function mod(){
            echo "C's mod method<br>";
            echo "B's constructor<br>";
            parent::__construct();
        }

        function mul(){
            echo "This is C's mul() method<br>";
        }
    }

    $arith = new C();

    $arith ->sum();
    $arith -> sub();
    $arith -> mul();

?>