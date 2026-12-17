<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>

<body>
    <?php
    $a = $_POST["txtA"] ?? '';
    $b = $_POST["txtB"] ?? '';
    $c = '';

    if (isset($_POST['submit'])) {
        if (is_numeric($a) && is_numeric($b)) {
            $c = $a + $b;
        } else {
            $c = 'vui lòng nhập số...';
        }
    }

    // if (isset($_POST['submit'])) {
    //     $a = number_format($_POST['txtA']);
    //     $b = number_format($_POST['txtB']);
    //     $c = $a + $b;
    // }
    ?>
    <form action="" method="post">
        <div style="width: 40%;margin: 0 auto;">
            <div class="mb-3">
                <label class="form-label">Nhập a:</label>
                <input type="number" class="form-control" name="txtA" value="<?php echo $a; ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Nhập b:</label>
                <input type="number" class="form-control" name="txtB" value="<?php echo $b; ?>">
            </div>
            <div class="d-flex justify-content-between">
                <input type="submit" value="Tính" name="submit" class="btn btn-primary">
            </div>
            <div class="mb-3">
                <label class="form-label">Tong:</label>
                <input type="text" class="form-control" name="txtTong"
                    value="<?php echo is_numeric($c) ? number_format($c) : $c; ?>" readonly>
            </div>
        </div>
    </form>
</body>

</html>