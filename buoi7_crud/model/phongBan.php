<?php
    require_once(__DIR__."/connect.php");
    class PhongBan {
        private $pdo;

        public function __construct() {
            $connect = new Connect();
            $this->pdo = $connect->getConnection();    
        }

        public function getAll(){
            $dsPhongBan = $this->pdo->prepare("select * from tblphongban");
            $dsPhongBan->execute();
            return $dsPhongBan;
        }
    }
?>