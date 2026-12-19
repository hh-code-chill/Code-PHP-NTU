<?php 
    require_once(__DIR__.'/../model/congTrinh.php')
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh sách công trình</title>
</head>
<body>
    <p>Danh sách công trình</p>
    <table>
        <tr>
            <th>Mã công trình</th>
            <th>Tên công trình</th>
            <th>Ngày khởi công</th>
            <th>Ngày hoàn thành</th>
            <th>Địa điểm</th>
        </tr>
        <?php
            // $dsPhongBan = $pdo->prepare("select * from tblphongban");
            $congTrinh = new CongTrinh();
            $dsCongTrinh = $congTrinh->getAll();
            while($row = $dsCongTrinh->fetch()){
                echo "
                    <tr>
                        <td>{$row["MaCT"]}</td>
                        <td>{$row["TenCT"]}</td>
                        <td>{$row["NgayKC"]}</td>
                        <td>{$row["NgayHT"]}</td>
                        <td>{$row["DiaDiem"]}</td>
                    </tr>
                ";
            }
        ?>
    </table>
</body>
</html>