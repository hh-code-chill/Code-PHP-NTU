<?php 
    require_once(__DIR__.'/../model/phongBan.php')
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh sách phòng ban</title>
</head>
<body>
    <p>Danh sách phòng ban</p>
    <table>
        <tr>
            <th>Mã phòng</th>
            <th>Tên phòng</th>
            <th>Người quản lý</th>
        </tr>
        <?php
            // $dsPhongBan = $pdo->prepare("select * from tblphongban");
            $phongBan = new PhongBan();
            $dsPhongBan = $phongBan->getAll();
            while($row = $dsPhongBan->fetch()){
                echo "
                    <tr>
                        <td>{$row["MaPhong"]}</td>
                        <td>{$row["TenPhong"]}</td>
                        <td>{$row["NguoiQuanLy"]}</td>
                    </tr>
                ";
            }
        ?>
    </table>
</body>
</html>