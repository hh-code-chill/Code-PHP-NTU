<?php
    $isUpdate = false;
    $maphong = $tenphong = $nguoiquanly = '';

    if (isset($phongBan) && $row = $phongBan->fetch()) {
        $isUpdate = true;
        $maphong = $row['MaPhong'];
        $tenphong = $row['TenPhong'];
        $nguoiquanly = $row['NguoiQuanLy'];
    }
?>
<form action="<?= $isUpdate ? 'index.php?action=updatephongban' : '' ?>" method="post">
    <div class='mb-3'>
        <label class='form-label'>Mã phòng</label>
        <input type="text" name='txtMaPhong' class='form-control' value='<?= htmlspecialchars($maphong) ?>' <?= $isUpdate ? 'readonly' : '' ?>>
    </div>
    <div class='mb-3'>
        <label class='form-label'>Tên phòng</label>
        <input type="text" name='txtTenPhong' class='form-control' value='<?= htmlspecialchars($tenphong) ?>'>
    </div>
    <div class='mb-3'>
        <label class='form-label'>Người quản lý</label>
        <input type="text" name='txtNguoiQuanLy' class='form-control' value='<?= htmlspecialchars($nguoiquanly) ?>'>
    </div>
    <div class='mb-3'>
        <input type="submit" name='submit' value='<?= $isUpdate ? 'Cập nhật' : 'Thêm mới' ?>' class='btn btn-primary'>
        <a href="index.php?action=phongban" class='btn btn-secondary'>Hủy</a>
    </div>
</form>