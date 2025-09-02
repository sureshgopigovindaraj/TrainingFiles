<?php

    namespace mysql;
    use PDO;
    class ConnectMysql{
        private $dsn;
        private $userName;
        private $password;


        function __construct()
        {
            $host = "localhost";
            $dbName = "bus_ticket_booking";
            $port  = 4306;
            $this -> userName = "root";
            $this -> password = "";
            $this -> dsn = "mysql:host=$host;dbname=$dbName;port=$port";

        }
        public function getConnection(){
            $pdo = new PDO($this -> dsn,$this -> userName , $this -> password);
            $pdo -> setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
            return $pdo;
        }
    }

?>