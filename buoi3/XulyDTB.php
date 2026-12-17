<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tính điểm trung bình</title>
</head>

<body>
    <?php
    $masv = $_POST['txtMaSV'] ?? '';
    $hoten = $_POST['txtHoTen'] ?? '';
    $lop = $_POST['sltLop'] ?? '';
    $gt = $_POST['radGT'] ?? '';
    $diem1 = number_format($_POST['txtDiem1'] ?? '0', 1);
    $diem2 = number_format($_POST['txtDiem2'] ?? '0', 1);
    $diem3 = number_format($_POST['txtDiem3'] ?? '0', 1);
    $cc = number_format($_POST['chkCC'] ?? '0', 1);
    $sk = number_format($_POST['chkSuKien'] ?? '0', 1);
    $tn = number_format($_POST['chkTinhNguyen'] ?? '0', 1);
    $dtb = round(($diem1 + $diem2 + $diem3) / 3, 1) + $cc + $sk + $tn;
    echo "
    <div style='width: 500px;'>
        <fieldset>
            <legend><h1>HỒ SƠ SINH VIÊN</h1></legend>
            <font size='5'>
                <p>
                    <b>Mã SV:</b> $masv <br/>
                    <b>Họ tên:</b> $hoten <br/>
                    <b>Lớp:</b> $lop &nbsp;-&nbsp; <b>Giới tính:</b> $gt
                </p>
                <hr/>
                <p>
                    <b>Điểm thành phần:</b><br/>
                    Điểm 1: <b>$diem1</b> | Điểm 2: <b>$diem2</b> | Điểm 3: <b>$diem3</b>
                </p>
                <p>
                    <b>Điểm khác:</b><br/>
                    CC: <b>$cc</b> | SK: <b>$sk</b> | TN: <b>$tn</b>
                </p>
                <hr/>
                <h2>ĐIỂM TRUNG BÌNH: $dtb</h2>
            </font>
        </fieldset>
    </div>
";
    ?>
</body>

</html>