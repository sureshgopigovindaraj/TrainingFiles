<?php
    include "mysql.php";
    use mysql\ConnectMysql;

    // if(!isset($_POST["action"]) or !isset($_POST["data"]))
    //     die("Server error");

    $action = isset($_POST["action"])?$_POST["action"] : die("Server error") ;
    $data = isset($_POST["data"])?$_POST["data"] : die("Server error") ;

    

?>

