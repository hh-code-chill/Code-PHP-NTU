<?php
    $isUpdate = false;
    $mact = $tenct = $ngaykc = $ngayht = $diadiem = '';

    if (isset($congtrinh) && $row = $congtrinh->fetch()) {
        $isUpdate = true;
        $mact = $row['MaCT'];
        $tenct = $row['TenCT'];
        // Nếu cột trong MySQL là DATETIME (YYYY-MM-DD HH:MM:SS), cắt lấy 10 ký tự đầu (YYYY-MM-DD)
        $ngaykc = !empty($row['NgayKC']) ? substr($row['NgayKC'], 0, 10) : '';
        $ngayht = !empty($row['NgayHT']) ? substr($row['NgayHT'], 0, 10) : '';
        $diadiem = $row['DiaDiem'];
    }
?>
<form action="<?= $isUpdate ? 'index.php?action=updatecongtrinh' : '' ?>" method="post">
    <div class='mb-3'>
        <label class='form-label'>Mã công trình</label>
        <input type="text" name='txtMaCT' class='form-control' value='<?= htmlspecialchars($mact) ?>' <?= $isUpdate ? 'readonly' : '' ?> required>
    </div>
    <div class='mb-3'>
        <label class='form-label'>Tên công trình</label>
        <input type="text" name='txtTenCT' class='form-control' value='<?= htmlspecialchars($tenct) ?>' required>
    </div>
    <div class='mb-3'>
        <label class='form-label'>Ngày khởi công</label>
        <input type="date" name='txtNgayKC' class='form-control' value='<?= htmlspecialchars($ngaykc) ?>'>
    </div>
    <div class='mb-3'>
        <label class='form-label'>Ngày hoàn thành</label>
        <input type="date" name='txtNgayHT' class='form-control' value='<?= htmlspecialchars($ngayht) ?>'>
    </div>
    <div class='mb-3'>
        <label class='form-label'>Địa điểm</label>
        <input type="text" name='txtDiaDiem' class='form-control' value='<?= htmlspecialchars($diadiem) ?>'>
    </div>

    <div class='mb-3'>
        <input type="submit" name='submit' value='<?= $isUpdate ? 'Cập nhật' : 'Thêm mới' ?>' class='btn btn-primary'>
        <a href="index.php?action=congtrinh" class='btn btn-secondary'>Hủy</a>
    </div>
</form>