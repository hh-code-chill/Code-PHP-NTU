<div class="card-header d-flex justify-content-between align-items-center">
    <span class="fw-semibold">Danh sách nhân viên</span>
    <a href="index.php?action=addnhanvien" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg"></i>Thêm nhân viên
    </a>
</div>
<div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead>
            <tr>
                <th class="text-center">Mã nhân viên</th>
                <th>Tên nhân viên</th>
                <th>Ngày sinh</th>
                <th>Địa chỉ</th>
                <th>Lương</th>
                <th>Giới tính</th>
                <th>Mã phòng</th>
                <th>Tên phòng</th>
                <th>Ảnh</th>
                <th>Tùy chọn</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $dsNhanVien->fetch()): ?>
                <tr>
                    <td class="text-center"><?= htmlspecialchars($row["MaNV"] ?? '') ?></td>
                    <td><?= htmlspecialchars($row["TenNV"] ?? '') ?></td>
                    <td><?= htmlspecialchars($row["NgaySinh"] ?? '') ?></td>
                    <td><?= htmlspecialchars($row["DiaChi"] ?? '') ?></td>
                    <td><?= !empty($row["Luong"]) ? number_format($row["Luong"], 0, ',', '.') . ' đ' : '' ?></td>
                    <td><?= ($row["GioiTinh"] == 1) ? 'Nam' : (($row["GioiTinh"] === '0' || $row["GioiTinh"] === 0) ? 'Nữ' : '') ?></td>
                    <td><?= htmlspecialchars($row["MaPhong"] ?? '') ?></td>
                    <td><?= htmlspecialchars($row["TenPhong"] ?? '') ?></td>
                    <td class="text-center">
                        <?php if (!empty($row["Anh"])): ?>
                            <img src="img/<?= htmlspecialchars($row["Anh"]) ?>" 
                                alt="Ảnh <?= htmlspecialchars($row["TenNV"] ?? '') ?>" 
                                class="avatar-nv">
                        <?php else: ?>
                            <span class="text-muted small">Không có ảnh</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="index.php?action=editnhanvien&id=<?= urlencode($row['MaNV'] ?? '') ?>">✒️</a>
                        <a 
                            href="index.php?action=deletenhanvien&id=<?= urlencode($row['MaNV'] ?? '') ?>" 
                            onclick="return confirm('Bạn có chắc muốn xóa nhân viên này?');">🚮
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>