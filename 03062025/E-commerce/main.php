<?php

    include "user.php";
    include "product.php";

    echo "E-commerce Website<br>";

    $iphone = new product\product;

    $iphone ->setProductNmae("iphone");
    $iphone -> setCategory("Electrics");
    $iphone -> setManufactureDate(date("d/m/Y"));
    $iphone -> setExpireDate("10/10/2030");
    $iphone -> setPrice(50000);
    $iphone -> setDiscount(10);

    $iphone ->getProductName();
    $iphone ->getCategory();
    $iphone ->getManufactureDate();
    $iphone ->getExpireDate();
    $iphone ->getPrice();
    $iphone ->getDiscount();

    // use user;

    $user1 = new user\normalUser;

    $user1 -> setName("Suresh");
    $user1 -> setAge(21);
    $user1 ->setPhoneNumber(9360128982);
    $user1 ->setAddress("salem");

    $user1 ->show();

    $user2 = new user\premiumUser;

    $user2 -> setName("Suresh");
    $user2 -> setAge(21);
    $user2 ->setPhoneNumber(9360128982);
    $user2 ->setAddress("salem");
    $user2 ->setExpireDate("23/05/2025");

    $user2 ->show();


?>