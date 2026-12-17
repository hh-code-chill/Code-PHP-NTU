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
    <div class="container my-4" style="max-width: 600px;">
        <form action="XulyDTB.php" method="post" class="d-flex flex-column gap-4">
            <div class="card p-3">
                <label for="" class="form-label">Mã sinh viên:</label>
                <input type="text" name="txtMaSV" id="" class="form-control">
            </div>
            <div class="card p-3">
                <label for="" class="form-label">Họ tên:</label>
                <input type="text" name="txtHoTen" id="" class="form-control">
            </div>
            <div class="card p-3">
                <label for="" class="form-label">Lớp:</label>
                <select name="sltLop" id="">
                    <option value="K24CNT1">K24CNT1</option>
                    <option value="K24CNT2">K24CNT2</option>
                    <option value="K25CNT1">K25CNT1</option>
                    <option value="K25CNT2">K25CNT2</option>
                </select>
            </div>
            <div class="card p-3">
                <span class="form-label">Giới tính:</span>
                <div class="d-flex flex-row gap-4">
                    <div>
                        <input type="radio" name="radGT" value="Nam" id="gtNam" class="form-radio" checked>
                        <label for="gtNam">Nam</label>
                    </div>
                    <div>
                        <input type="radio" name="radGT" value="Nữ" id="gtNu" class="form-radio">
                        <label for="gtNu">Nữ</label>
                    </div>
                    <div>
                        <input type="radio" name="radGT" value="Khác" id="gtKhac" class="form-radio">
                        <label for="gtKhac">Khác</label>
                    </div>
                </div>
            </div>
            <div class="card p-3">
                <label for="" class="form-label">Điểm 1:</label>
                <input type="number" name="txtDiem1" id="" class="form-control">
            </div>
            <div class="card p-3">
                <label for="" class="form-label">Điểm 2:</label>
                <input type="number" name="txtDiem2" id="" class="form-control">
            </div>
            <div class="card p-3">
                <label for="" class="form-label">Điểm 3:</label>
                <input type="number" name="txtDiem3" id="" class="form-control">
            </div>
            <div class="card p-3">
                <span class="form-label">Phương thức cộng điểm:</span>
                <div class="d-flex flex-row gap-4">
                    <div>
                        <input type="checkbox" name="chkCC" id="chkCC" value="0.5">
                        <label for="chkCC">Chuyên cần</label>
                    </div>
                    <div>
                        <input type="checkbox" name="chkSuKien" id="chkSuKien" value="0.5">
                        <label for="chkSuKien">Tham gia sự kiện</label>
                    </div>
                    <div>
                        <input type="checkbox" name="chkTinhNguyen" id="chkTinhNguyen" value="0.5">
                        <label for="chkTinhNguyen">Tình nguyện</label>
                    </div>
                </div>
            </div>
            <div class="card p-3 d-flex flex-row gap-4">
                <input type="submit" value="Tính" , name="submit" , class="btn btn-primary">
                <input type="reset" value="Làm lại" , class="btn btn-secondary">
            </div>
        </form>
    </div>
</body>

</html>