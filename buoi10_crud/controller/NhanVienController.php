<?php
    require_once __DIR__.'/../model/NhanVien.php';
    require_once __DIR__.'/../model/phongBan.php';

    class NhanVienController {
        public function getAll(){
            $model = new NhanVien();
            $dsNhanVien = $model->getAll();
            require __DIR__.'/../view/dsNhanVien.php';
        }

        public function insert(){
            if(isset($_POST['submit'])){
                $model = new NhanVien();
                $model->insert($_POST);
                header('location:index.php?action=nhanvien');
                exit();
            }
            // Lấy danh sách phòng ban để đổ vào dropdown <select> trong form
            $pbModel = new PhongBan();
            $dsPhongBan = $pbModel->getAll();
            require __DIR__.'/../view/formNhanVien.php';
        }

        public function getById($id){
            $model = new NhanVien();
            $nhanvien = $model->getById($id); // Phải viết thường chữ $nhanvien để khớp với View

            // Lấy danh sách phòng ban để đổ vào dropdown <select> khi sửa
            $pbModel = new PhongBan();
            $dsPhongBan = $pbModel->getAll();
            require __DIR__.'/../view/formNhanVien.php';
        }

        public function update(){
            if(isset($_POST['submit'])){
                $model = new NhanVien();
                $model->update($_POST);
                header('location:index.php?action=nhanvien');
                exit();
            }
        }

        public function delete($id){
            if(!empty($id)){
                $model = new NhanVien();
                $model->delete($id);
            }
            header('location:index.php?action=nhanvien');
            exit();
        }
    }
?>