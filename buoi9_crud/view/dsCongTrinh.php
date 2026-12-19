<div class="card-header d-flex justify-content-between align-items-center">
    <span class="fw-semibold">Danh sách công trình</span>
    <a href="index.php?action=addcongtrinh" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg"></i> Thêm công trình
    </a>
</div>
<div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead>
            <tr>
                <th class="text-center">Mã công trình</th>
                <th>Tên công trình</th>
                <th>Ngày khởi công</th>
                <th>Ngày hoàn thành</th>
                <th>Địa điểm</th>
                <th>Tùy chọn</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $dsCongTrinh->fetch()): ?>
                <tr>
                    <td class="text-center"><?= htmlspecialchars($row["MaCT"] ?? '') ?></td>
                    <td><?= htmlspecialchars($row["TenCT"] ?? '') ?></td>
                    <td><?= !empty($row["NgayKC"]) ? date("d/m/Y", strtotime($row["NgayKC"])) : '' ?></td>
                    <td><?= !empty($row["NgayHT"]) ? date("d/m/Y", strtotime($row["NgayHT"])) : '' ?></td>
                    <td><?= htmlspecialchars($row["DiaDiem"] ?? '') ?></td>
                    <td>
                        <a href="index.php?action=editcongtrinh&id=<?= urlencode($row['MaCT'] ?? '') ?>">✒️</a>
                        <a 
                            href="index.php?action=deletecongtrinh&id=<?= urlencode($row['MaCT'] ?? '') ?>" 
                            onclick="return confirm('Bạn có chắc muốn xóa công trình này?');">🚮
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>