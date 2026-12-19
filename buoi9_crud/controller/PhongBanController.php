<?php
    require_once __DIR__.'/../model/phongban.php';
    class PhongBanController {
        public function getAll(){
            $model = new PhongBan();
            $dsPhongBan = $model->getAll();
            require __DIR__.'/../view/dsPhongBan.php';
        }
        public function insert(){
            if(isset($_POST['submit'])){
                $model = new PhongBan();
                $model->insert($_POST);
                header('location:index.php?action=phongban');
                exit();
            }
            require_once __DIR__.'/../view/formPhongBan.php';
        }
        public function getById($id){
            $model = new PhongBan();
            $phongBan = $model->getById($id);
            require __DIR__.'/../view/formPhongBan.php';
        }
        public function update(){
            if(isset($_POST['submit'])){
                $model = new PhongBan();
                $model->update($_POST);
                header('location:index.php?action=phongban');
                exit();
            }
        }
        public function delete($id){
            if(!empty($id)){
                $model = new PhongBan();
                $model->delete($id);
                header('location:index.php?action=phongban');
                exit();
            }
        }
    }
?>