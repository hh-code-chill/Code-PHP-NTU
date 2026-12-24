<?php
    require_once __DIR__.'/../model/NhanVien.php';
    require_once __DIR__.'/../model/phongBan.php';

    class NhanVienController {
        // Hàm dùng chung xử lý upload, ghi đè và xóa ảnh cũ
        private function xuLyUploadAnh($anhCu = '') {
            // Nếu có chọn file mới và không bị lỗi upload
            if (isset($_FILES['fileAnh']) && $_FILES['fileAnh']['error'] === UPLOAD_ERR_OK) {
                $tenFileGoc = basename($_FILES['fileAnh']['name']);
                $tenFileMoi = time() . '_' . $tenFileGoc;
                $duongDanDich = __DIR__ . '/../img/' . $tenFileMoi;

                if (move_uploaded_file($_FILES['fileAnh']['tmp_name'], $duongDanDich)) {
                    // Nếu trước đó đã có ảnh cũ -> xóa file ảnh cũ trong thư mục img/
                    if (!empty($anhCu) && $anhCu !== $tenFileMoi) {
                        $duongDanCu = __DIR__ . '/../img/' . $anhCu;
                        if (file_exists($duongDanCu)) {
                            unlink($duongDanCu);
                        }
                    }
                    return $tenFileMoi; // Trả về tên ảnh mới
                }
            }
            // Nếu không chọn file mới -> giữ nguyên tên ảnh cũ (rỗng nếu đang Thêm mới)
            return $anhCu;
        }

        public function getAll(){
            $model = new NhanVien();
            $dsNhanVien = $model->getAll();
            require __DIR__.'/../view/dsNhanVien.php';
        }

        public function insert(){
            if(isset($_POST['submit'])){
                $model = new NhanVien();
                // Gán tên file ảnh vừa upload vào $_POST['txtAnh'] để truyền sang Model
                $_POST['txtAnh'] = $this->xuLyUploadAnh('');
                $model->insert($_POST);
                header('location:index.php?action=nhanvien');
                exit();
            }
            $pbModel = new PhongBan();
            $dsPhongBan = $pbModel->getAll();
            require_once __DIR__.'/../view/formNhanVien.php';
        }

        public function getById($id){
            $model = new NhanVien();
            $nhanvien = $model->getById($id);
            $pbModel = new PhongBan();
            $dsPhongBan = $pbModel->getAll();
            require __DIR__.'/../view/formNhanVien.php';
        }

        public function update(){
            if(isset($_POST['submit'])){
                $model = new NhanVien();
                $anhCu = $_POST['txtAnhCu'] ?? '';
                // Nếu chọn ảnh mới -> lưu ảnh mới & xóa ảnh cũ; nếu không chọn -> giữ nguyên $anhCu
                $_POST['txtAnh'] = $this->xuLyUploadAnh($anhCu);
                $model->update($_POST);
                header('location:index.php?action=nhanvien');
                exit();
            }
        }

        public function delete($id){
            if(!empty($id)){
                $model = new NhanVien();
                // Xóa luôn file ảnh của nhân viên trong thư mục img/ trước khi xóa dòng trong DB
                $nv = $model->getById($id)->fetch(PDO::FETCH_ASSOC);
                if (!empty($nv['Anh'])) {
                    $duongDanAnh = __DIR__ . '/../img/' . $nv['Anh'];
                    if (file_exists($duongDanAnh)) {
                        unlink($duongDanAnh);
                    }
                }
                $model->delete($id);
            }
            header('location:index.php?action=nhanvien');
            exit();
        }
    }
?>