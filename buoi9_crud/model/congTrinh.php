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
        public function insert($data){
            try {
                $stmt = $this->pdo->prepare("
                    INSERT INTO tblcongtrinh(MaCT, TenCT, NgayKC, NgayHT, DiaDiem)
                    VALUES (?, ?, ?, ?, ?)
                ");
                $ngayKC = !empty($data['txtNgayKC']) ? $data['txtNgayKC'] : null;
                $ngayHT = !empty($data['txtNgayHT']) ? $data['txtNgayHT'] : null;

                $stmt->execute([
                    $data['txtMaCT'], 
                    $data['txtTenCT'], 
                    $ngayKC, 
                    $ngayHT, 
                    $data['txtDiaDiem']
                ]);
            } catch (PDOException $e) {
                echo "Lỗi: " . $e->getMessage();
            }
        }
        public function getById($id){
            $congtrinh = $this->pdo->prepare("SELECT * FROM tblcongtrinh WHERE MaCT = ?");
            $congtrinh->execute([$id]);
            return $congtrinh;
        }
        public function update($data){
            try {
                $stmt = $this->pdo->prepare("
                    UPDATE tblcongtrinh
                    SET TenCT = ?, NgayKC = ?, NgayHT = ?, DiaDiem = ?
                    WHERE MaCT = ?
                ");
                $ngayKC = !empty($data['txtNgayKC']) ? $data['txtNgayKC'] : null;
                $ngayHT = !empty($data['txtNgayHT']) ? $data['txtNgayHT'] : null;
                $stmt->execute([
                    $data['txtTenCT'], 
                    $ngayKC, 
                    $ngayHT, 
                    $data['txtDiaDiem'],
                    $data['txtMaCT']
                ]);
            } catch (PDOException $e) {
                echo "Lỗi: " . $e->getMessage();
            }
        }
        public function delete($id){
            try {
                $stmt = $this->pdo->prepare("DELETE FROM tblcongtrinh WHERE MaCT = ?");
                $stmt->execute([$id]);
            } catch (PDOException $e) {
                echo "Lỗi: " . $e->getMessage();
            }
        }
    }
?>