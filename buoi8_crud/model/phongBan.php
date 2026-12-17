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

        public function insert($data){
            try {
                $stmt = $this->pdo->prepare("insert into tblphongban(MaPhong, TenPhong, NguoiQuanLy) value(?, ?, ?)");
                $stmt->execute([$data['txtMaPhong'], $data['txtTenPhong'],$data['txtNguoiQuanLy']]);
            } catch (PDOException $e) {
                echo "lỗi: ".$e->getMessage();                
            }
        }
    }
?>