<?php
    namespace name1;
    $a =10;
    class classB{
        public $name = "suresh";
        function add(){
            echo "super";
        }
    }
    class Sub extends classB{
        public $name = "Gopi";
        public function sub(){
            echo $this -> name; 
            echo parent::name;
        }
        function add()
        {
            echo "Sub";
        }
    }

    $s = new sub();
    $s -> sub();
    $s->add();

?>