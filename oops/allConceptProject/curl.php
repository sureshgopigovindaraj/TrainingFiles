<?php
    namespace curlspace;
    class curlClass{
        private $data;
        private $action;

        private function makeArray($data,$action){
            $this -> data = [
                "data" => $data,
                "action" => $action,
            ];
        }
        public function sendTo($data, $action){
            $this -> makeArray($data , $action );
            $crl = curl_init("http://localhost/php/Infi/oops/allConceptProject/server.php");
            $curlData = [
                CURLOPT_HEADER => "",
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => $this -> data,
            ];
            curl_setopt_array($crl,$curlData);
            $retrivedData = curl_exec($crl);
            return json_decode($retrivedData);
        }
    }


?>