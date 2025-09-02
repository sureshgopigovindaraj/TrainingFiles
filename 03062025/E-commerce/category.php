<?php
    namespace detailsProduct;

    interface productDetails{
        public function setManufactureDate($date);
        public function setExpireDate($date);
        function setPrice($price);
        function setDiscount($dis);
    }




?>