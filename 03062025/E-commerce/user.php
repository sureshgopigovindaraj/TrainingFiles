<?php
    namespace user;

    abstract class member{
        protected $name;
        protected $age;
        protected $address;
        protected $phone;
        abstract function setName($name);
        abstract function setAge($age);
        abstract function setAddress($address);
        abstract function setPhoneNumber($number);
    }

    class normalUser extends member{
        function setName($name)
        {
            $this ->name = $name;
        }
        function setAge($age)
        {
            $this -> age = $age;
        }
        function setAddress($address)
        {
            $this -> address = $address;
        }
        function setPhoneNumber($phone)
        {
            $this -> phone = $phone;
        }
        function show(){
            echo "Name".$this->name."<br>";
            echo "Age".$this->age."<br>";
            echo "Address".$this->address."<br>";
            echo "Phone".$this->phone."<br>";
        }

    }

    trait premiumDetails{
        private $startDate;
        function setExpireDate($startDate){
            $this -> startDate = $startDate;
        }

    }


    class premiumUser extends member{
        function setName($name)
        {
            $this ->name = $name;
        }
        function setAge($age)
        {
            $this -> age = $age;
        }
        function setAddress($address)
        {
            $this -> address = $address;
        }
        function setPhoneNumber($phone)
        {
            $this -> phone = $phone;
        }
        use premiumDetails;

        function show(){
            echo "Name".$this->name."<br>";
            echo "Age".$this->age."<br>";
            echo "Address".$this->address."<br>";
            echo "Phone".$this->phone."<br>";
            echo "ExpireDate".$this-> startDate."<br>";
        }



    }



?>