<?php
    namespace product;
    include "category.php";

    use detailsProduct;

    class product implements detailsProduct\productDetails{
        private $name;
        private $category;
        private $manuDate;
        private $expDate;
        private $price;
        private $dis;

        function setProductNmae($name){
            $this -> name = $name;
        }
        function setCategory($category){
            $this -> category = $category;
        }

        function setManufactureDate($date)
        {
            $this -> manuDate = $date;
        }
        function setExpireDate($date)
        {
            $this -> expDate = $date;
        }

        function setPrice($price)
        {
            $this -> price = $price;
        }

        function setDiscount($dis)
        {
            $this -> dis = $dis;
        }

        function getProductName(){
            echo $this->name;
        }
        function getCategory(){
            echo $this->category;
        }
        function getManufactureDate(){
            echo $this->manuDate;
        }
        function getExpireDate(){
            echo $this->expDate;
        }
        function getPrice(){
            echo $this->price;
        }
        function getDiscount(){
            echo $this -> dis;
        }
    }


?>