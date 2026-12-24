<?php
    $isUpdate = false;
    $manv = $tennv = $ngaysinh = $diachi = $luong = $gioitinh = $maphong = $anh = '';

    if (isset($nhanvien) && $row = $nhanvien->fetch()) {
        $isUpdate = true;
        $manv = $row['MaNV'];
        $tennv = $row['TenNV'];
        $ngaysinh = !empty($row['NgaySinh']) ? substr($row['NgaySinh'], 0, 10) : '';
        $diachi = $row['DiaChi'];
        $luong = $row['Luong'];
        $gioitinh = $row['GioiTinh'];
        $maphong = $row['MaPhong'];
        $anh = $row['Anh'];
    }
?>
<div class="card-header fw-semibold">
    <?= $isUpdate ? 'Cập nhật thông tin nhân viên' : 'Thêm mới nhân viên' ?>
</div>
<div class="card-body">
    <!-- BẮT BUỘC có enctype="multipart/form-data" để upload file -->
    <form action="<?= $isUpdate ? 'index.php?action=updatenhanvien' : '' ?>" method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">Mã nhân viên</label>
            <input type="text" name="txtMaNV" class="form-control" value="<?= htmlspecialchars($manv) ?>" <?= $isUpdate ? 'readonly' : '' ?> required>
        </div>

        <div class="mb-3">
            <label class="form-label">Tên nhân viên</label>
            <input type="text" name="txtTenNV" class="form-control" value="<?= htmlspecialchars($tennv) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Ngày sinh</label>
            <input type="date" name="txtNgaySinh" class="form-control" value="<?= htmlspecialchars($ngaysinh) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Địa chỉ</label>
            <input type="text" name="txtDiaChi" class="form-control" value="<?= htmlspecialchars($diachi) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Lương</label>
            <input type="number" name="txtLuong" class="form-control" value="<?= htmlspecialchars($luong) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label d-block">Giới tính</label>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="txtGioiTinh" id="gtNam" value="1" <?= ($gioitinh == 1 || !$isUpdate) ? 'checked' : '' ?>>
                <label class="form-check-label" for="gtNam">Nam</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="txtGioiTinh" id="gtNu" value="0" <?= ($isUpdate && $gioitinh !== null && $gioitinh !== '' && $gioitinh == 0) ? 'checked' : '' ?>>
                <label class="form-check-label" for="gtNu">Nữ</label>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Mã phòng</label>
            <?php if (isset($dsPhongBan)): ?>
                <select name="txtMaPhong" class="form-select" required>
                    <option value="">-- Chọn phòng ban --</option>
                    <?php while ($pb = $dsPhongBan->fetch()): ?>
                        <option value="<?= htmlspecialchars($pb['MaPhong']) ?>" <?= ($pb['MaPhong'] == $maphong) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($pb['MaPhong'] . ' - ' . $pb['TenPhong']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            <?php else: ?>
                <input type="text" name="txtMaPhong" class="form-control" value="<?= htmlspecialchars($maphong) ?>" required>
            <?php endif; ?>
        </div>

        <div class="mb-3">
            <label class="form-label">Ảnh đại diện</label>
            <!-- Lưu tên ảnh cũ để dùng lại nếu người dùng không chọn ảnh mới khi sửa -->
            <input type="hidden" name="txtAnhCu" value="<?= htmlspecialchars($anh) ?>">
            <input type="file" name="fileAnh" class="form-control" accept="image/*">
            
            <?php if ($isUpdate && !empty($anh)): ?>
                <div class="mt-2">
                    <small class="text-muted d-block mb-1">Ảnh hiện tại (chọn file mới nếu muốn thay thế):</small>
                    <img src="img/<?= htmlspecialchars($anh) ?>" alt="Ảnh hiện tại" style="width: 80px; height: 80px; object-fit: cover; border-radius: 8px; border: 1px solid #dee2e6;">
                </div>
            <?php endif; ?>
        </div>

        <div class="mb-3">
            <input type="submit" name="submit" value="<?= $isUpdate ? 'Cập nhật' : 'Thêm mới' ?>" class="btn btn-primary">
            <a href="index.php?action=nhanvien" class="btn btn-secondary">Hủy</a>
        </div>
    </form>
</div>