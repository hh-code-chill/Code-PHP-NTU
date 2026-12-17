<div class="card-header d-flex justify-content-between align-items-center">
    <span class="fw-semibold">Danh sách phòng ban</span>
    <a href="index.php?action=addphongban" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg"></i> Thêm phòng ban
    </a>
</div>
<div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead><tr><th>Mã phòng</th><th>Tên phòng</th><th>Người quản lý</th></tr></thead>
        <tbody>
            <?php
                while($row = $dsPhongBan->fetch()){
                    echo "
                        <tr><td>{$row["MaPhong"]}</td><td>{$row["TenPhong"]}</td><td>{$row["NguoiQuanLy"]}</td></tr>
                    ";
                }
            ?>
        </tbody>
    </table>
</div>