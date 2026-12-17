<?php
    require_once(__DIR__."/connect.php");
    class CongTrinh {
        private $pdo;

        public function __construct() {
            $connect = new Connect();
            $this->pdo = $connect->getConnection();    
        }

        public function getAll(){
            $dsCongTrinh = $this->pdo->prepare("select * from tblcongtrinh");
            $dsCongTrinh->execute();
            return $dsCongTrinh;
        }
    }
?>