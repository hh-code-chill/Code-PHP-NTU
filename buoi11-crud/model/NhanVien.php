<?php
    require_once(__DIR__."/connect.php");
    class NhanVien {
        private $pdo;

        public function __construct() {
            $connect = new Connect();
            $this->pdo = $connect->getConnection();    
        }

        public function getAll(){
            $sql = "SELECT nv.*, pb.TenPhong 
                    FROM tblnhanvien nv 
                    LEFT JOIN tblphongban pb ON nv.MaPhong = pb.MaPhong";
            $dsNhanVien = $this->pdo->prepare($sql);
            $dsNhanVien->execute();
            return $dsNhanVien;
        }

        public function insert($data){
            try {
                $stmt = $this->pdo->prepare("
                    INSERT INTO tblnhanvien(MaNV, TenNV, NgaySinh, DiaChi, Luong, GioiTinh, MaPhong, Anh) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                ");
                $ngaySinh = !empty($data['txtNgaySinh']) ? $data['txtNgaySinh'] : null;

                $stmt->execute([
                    $data['txtMaNV'], 
                    $data['txtTenNV'],
                    $ngaySinh, 
                    $data['txtDiaChi'], 
                    $data['txtLuong'], 
                    $data['txtGioiTinh'],
                    $data['txtMaPhong'], 
                    $data['txtAnh']
                ]);
            } catch (PDOException $e) {
                echo "Lỗi: " . $e->getMessage();                
            }
        }

        public function getById($id){
            $nhanvien = $this->pdo->prepare("SELECT * FROM tblnhanvien WHERE MaNV = ?");
            $nhanvien->execute([$id]);
            return $nhanvien;
        }

        public function update($data){
            try {
                $stmt = $this->pdo->prepare("
                    UPDATE tblnhanvien 
                    SET TenNV = ?, NgaySinh = ?, DiaChi = ?, Luong = ?, GioiTinh = ?, MaPhong = ?, Anh = ? 
                    WHERE MaNV = ?
                ");
                $ngaySinh = !empty($data['txtNgaySinh']) ? $data['txtNgaySinh'] : null;

                $stmt->execute([
                    $data['txtTenNV'], 
                    $ngaySinh, 
                    $data['txtDiaChi'], 
                    $data['txtLuong'], 
                    $data['txtGioiTinh'], 
                    $data['txtMaPhong'], 
                    $data['txtAnh'],
                    $data['txtMaNV']
                ]);
            } catch (PDOException $e) {
                echo "Lỗi: " . $e->getMessage();                
            }
        }

        public function delete($id){
            try {
                $stmt = $this->pdo->prepare("DELETE FROM tblnhanvien WHERE MaNV = ?");
                $stmt->execute([$id]);
            } catch (PDOException $e) {
                echo "Lỗi: " . $e->getMessage();
            }
        }
    }
?>