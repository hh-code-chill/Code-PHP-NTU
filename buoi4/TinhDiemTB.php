<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <title>Tính điểm trung bình</title>
</head>

<body>
    <?php
    $masv = $hoten = $lop = $gioitinh = $diem1 = $diem2 = $diem3 = $dtb = '';
    $cc = $sk = $tn = 0;
    $loi = '';
    $hopLe = false;

    if (isset($_POST["submit"])) {
        $masv = $_POST['txtMaSV'] ?? '';
        $hoten = $_POST['txtHoTen'] ?? '';
        $lop = $_POST['sltLop'] ?? '';
        $gioitinh = $_POST['radGT'] ?? '';
        $diem1 = $_POST['txtDiem1'] ?? '';
        $diem2 = $_POST['txtDiem2'] ?? '';
        $diem3 = $_POST['txtDiem3'] ?? '';
        $cc = isset($_POST['chkCC']) ? (float)$_POST['chkCC'] : 0;
        $sk = isset($_POST['chkSuKien']) ? (float)$_POST['chkSuKien'] : 0;
        $tn = isset($_POST['chkTinhNguyen']) ? (float)$_POST['chkTinhNguyen'] : 0;

        // Kiểm tra nhập vào đơn giản
        if (trim($masv) == '') {
            $loi = 'Mã sinh viên không được để trống!';
        } elseif (trim($hoten) == '') {
            $loi = 'Họ tên không được để trống!';
        } elseif (trim($lop) == '') {
            $loi = 'Lớp không được để trống!';
        } elseif (trim($gioitinh) == '') {
            $loi = 'Giới tính không được để trống!';
        } elseif ($diem1 === '' || $diem2 === '' || $diem3 === '') {
            $loi = 'Vui lòng nhập đầy đủ 3 đầu điểm!';
        } elseif ($diem1 < 0 || $diem1 > 10 || $diem2 < 0 || $diem2 > 10 || $diem3 < 0 || $diem3 > 10) {
            $loi = 'Điểm phải nằm trong khoảng từ 0 đến 10!';
        } else {
            $dtb = round(((float)$diem1 + (float)$diem2 + (float)$diem3) / 3 + $cc + $sk + $tn, 1);
            $diem1 = number_format((float)$diem1, 1);
            $diem2 = number_format((float)$diem2, 1);
            $diem3 = number_format((float)$diem3, 1);
            $hopLe = true;
        }
    }
    ?>

    <div class="container my-4" style="max-width: 600px;">
        <?php if ($loi != ''): ?>
            <div class="alert alert-danger"><?php echo $loi; ?></div>
        <?php endif; ?>

        <form action="" method="post" class="d-flex flex-column gap-4">
            <div class="card p-3">
                <label for="" class="form-label">Mã sinh viên:</label>
                <input type="text" name="txtMaSV" id="" class="form-control" value="<?php echo $masv ?>">
            </div>
            <div class="card p-3">
                <label for="" class="form-label">Họ tên:</label>
                <input type="text" name="txtHoTen" id="" class="form-control" value="<?php echo $hoten ?>">
            </div>
            <div class="card p-3">
                <label for="" class="form-label">Lớp:</label>
                <select name="sltLop" id="">
                    <option value="" <?php if ($lop == '')
                        echo 'selected' ?>>-- Chọn lớp --</option>
                    <option value="K24CNT1" <?php if ($lop == 'K24CNT1')
                        echo 'selected' ?>>K24CNT1</option>
                    <option value="K24CNT2" <?php if ($lop == 'K24CNT2')
                        echo 'selected' ?>>K24CNT2</option>
                    <option value="K25CNT1" <?php if ($lop == 'K25CNT1')
                        echo 'selected' ?>>K25CNT1</option>
                    <option value="K25CNT2" <?php if ($lop == 'K25CNT2')
                        echo 'selected' ?>>K25CNT2</option>
                </select>
            </div>
            <div class="card p-3">
                <span class="form-label">Giới tính:</span>
                <div class="d-flex flex-row gap-4">
                    <div>
                        <input type="radio" name="radGT" value="Nam" id="gtNam" class="form-radio" <?php if ($gioitinh == 'Nam')
                            echo 'checked' ?>>
                        <label for="gtNam">Nam</label>
                    </div>
                    <div>
                        <input type="radio" name="radGT" value="Nu" id="gtNu" class="form-radio" <?php if ($gioitinh == 'Nu')
                            echo 'checked' ?>>
                        <label for="gtNu">Nữ</label>
                    </div>
                    <div>
                        <input type="radio" name="radGT" value="Khac" id="gtKhac" class="form-radio" <?php if ($gioitinh == 'Khac')
                            echo 'checked' ?>>
                        <label for="gtKhac">Khác</label>
                    </div>
                </div>
            </div>
            <div class="card p-3">
                <label for="" class="form-label">Điểm 1:</label>
                <input type="number" step="any" name="txtDiem1" id="" class="form-control" value="<?php echo $diem1 ?>">
            </div>
            <div class="card p-3">
                <label for="" class="form-label">Điểm 2:</label>
                <input type="number" step="any" name="txtDiem2" id="" class="form-control" value="<?php echo $diem2 ?>">
            </div>
            <div class="card p-3">
                <label for="" class="form-label">Điểm 3:</label>
                <input type="number" step="any" name="txtDiem3" id="" class="form-control" value="<?php echo $diem3 ?>">
            </div>
            <div class="card p-3">
                <span class="form-label">Phương thức cộng điểm:</span>
                <div class="d-flex flex-row gap-4">
                    <div>
                        <input type="checkbox" name="chkCC" id="chkCC" value="0.5" <?php if ($cc > 0)
                            echo 'checked' ?>>
                        <label for="chkCC">Chuyên cần</label>
                    </div>
                    <div>
                        <input type="checkbox" name="chkSuKien" id="chkSuKien" value="0.5" <?php if ($sk > 0)
                            echo 'checked' ?>>
                        <label for="chkSuKien">Tham gia sự kiện</label>
                    </div>
                    <div>
                        <input type="checkbox" name="chkTinhNguyen" id="chkTinhNguyen" value="0.5" <?php if ($tn > 0)
                            echo 'checked' ?>>
                        <label for="chkTinhNguyen">Tình nguyện</label>
                    </div>
                </div>
            </div>
            <div class="card p-3 d-flex flex-row gap-4">
                <input type="submit" value="Tính" name="submit" class="btn btn-primary">
                <input type="button" value="Làm lại" class="btn btn-secondary" onclick="window.location.href=window.location.pathname;">
            </div>

            <div class="card p-3">
                <label for="" class="form-class">Điểm trung bình:</label>
                <input type="text" name="txtTB" class="form-control" value="<?php echo $dtb ?>">
            </div>
        </form>

        <?php if ($hopLe): ?>
            <div class="card p-3 mt-4">
                <h5 class="mb-3">Thông tin sinh viên</h5>
                <table class="table table-bordered mb-0">
                    <thead>
                        <tr>
                            <th>Mã SV</th>
                            <th>Họ tên</th>
                            <th>Lớp</th>
                            <th>Giới tính</th>
                            <th>Điểm TB</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><?php echo $masv; ?></td>
                            <td><?php echo $hoten; ?></td>
                            <td><?php echo $lop; ?></td>
                            <td><?php echo $gioitinh; ?></td>
                            <td><?php echo $dtb; ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</body>

</html>