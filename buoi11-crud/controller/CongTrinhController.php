<?php
    require_once __DIR__.'/../model/congtrinh.php';
    class CongTrinhController {
        public function getAll(){
            $model = new CongTrinh();
            $dsCongTrinh = $model->getAll();
            require __DIR__.'/../view/dsCongTrinh.php';
        }
        public function insert(){
            if(isset($_POST['submit'])){
                $model = new CongTrinh();
                $model->insert($_POST);
                header('location:index.php?action=congtrinh');
                exit();
            }
            require_once __DIR__.'/../view/formCongTrinh.php';
        }
        public function getById($id){
            $model = new CongTrinh();
            $congtrinh = $model->getById($id);
            require __DIR__.'/../view/formCongTrinh.php';
        }
        public function update(){
            if(isset($_POST['submit'])){
                $model = new CongTrinh();
                $model->update($_POST);
                header('location:index.php?action=congtrinh');
                exit();
            }
        }
        public function delete($id){
            if(!empty($id)){
                $model = new CongTrinh();
                $model->delete($id);
                header('location:index.php?action=congtrinh');
                exit();
            }
        }
    }
?>