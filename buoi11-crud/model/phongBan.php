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
        public function getById($id){
            $phongBan = $this->pdo->prepare("SELECT * FROM tblphongban WHERE MaPhong = ?");
            $phongBan->execute([$id]);
            return $phongBan;
        }

        public function update($data){
            try {
                $stmt = $this->pdo->prepare("UPDATE tblphongban SET TenPhong = ?, NguoiQuanLy = ? WHERE MaPhong = ?");
                $stmt->execute([
                    $data['txtTenPhong'], 
                    $data['txtNguoiQuanLy'], 
                    $data['txtMaPhong']
                ]);
            } catch (PDOException $e) {
                echo "Lỗi: " . $e->getMessage();                
            }
        }
        public function delete($id){
            try {
                $stmt = $this->pdo->prepare("DELETE FROM tblphongban WHERE MaPhong = ?");
                $stmt->execute([$id]);
            } catch (PDOException $e) {
                echo "Lỗi: " . $e->getMessage();
            }
        }
    }
?>