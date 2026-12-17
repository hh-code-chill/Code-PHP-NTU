<?php
    require_once __DIR__.'/../model/phongban.php';
    class PhongBanController {
        public function getAll(){
            $model = new PhongBan();
            $dsPhongBan = $model->getAll();
            require __DIR__.'/../view/dsPhongBan.php';
        }
    }
?>