<?php
    include "book.php";
    use booking\Bus as BookingBus;

    echo "<h1>Bus seat booking<h1><br>";

    echo "create a bus";
    $bus1 = new BookingBus(10,"Jayakumar travels",50);

    $bus1 -> book("Brakash", 2);
    echo $bus1 -> getBusName();
    echo $bus1 -> getSeat();

    $bus1 ->book("Kashpra", 2);
    echo $bus1 -> getSeat();





?>