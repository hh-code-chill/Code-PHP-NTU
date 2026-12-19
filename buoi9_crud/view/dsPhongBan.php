<div class="card-header d-flex justify-content-between align-items-center">
    <span class="fw-semibold">Danh sách phòng ban</span>
    <a href="index.php?action=addphongban" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg"></i> Thêm phòng ban
    </a>
</div>
<div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead>
            <tr>
                <th class="text-center">Mã phòng</th>
                <th>Tên phòng</th>
                <th>Người quản lý</th>
                <th>Tùy chọn</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $dsPhongBan->fetch()): ?>
                <tr>
                    <td class="text-center"><?= htmlspecialchars($row["MaPhong"] ?? '') ?></td>
                    <td><?= htmlspecialchars($row["TenPhong"] ?? '') ?></td>
                    <td><?= htmlspecialchars($row["NguoiQuanLy"] ?? '') ?></td>
                    <td>
                        <a href="index.php?action=editphongban&id=<?= urlencode($row['MaPhong'] ?? '') ?>">✒️</a>
                        <a 
                            href="index.php?action=deletephongban&id=<?= urlencode($row['MaPhong'] ?? '') ?>" 
                            onclick="return confirm('Bạn có chắc muốn xóa phòng ban này?');">🚮
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>