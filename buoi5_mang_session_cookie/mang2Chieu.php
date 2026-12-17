<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mang hai chieu</title>
</head>

<body>
    <?php
    $gio = [
        'MH01' => ['ten' => 'But bi','gia' => 12000,'soluong' => 36],
        'MH02' => ['ten' => 'Va 48 trang','gia' => 8000,'soluong' => 200],
        'MH03' => ['ten' => 'Bang','gia' => 20000,'soluong' => 150]
    ];
    // $tong = 0;
    // foreach ($gio as $i => $h) {
    //     echo "Mặt hàng thứ: " . ($i + 1) . ":" . $h[0] . "<br>";
    //     $tong += $h[1] * $h[2];
    // }
    // echo "Tổng tiền: $tong"; 
    echo "
        <table>
            <tr>
                <td>Mã hàng</td>
                <td>Tên hàng</td>
                <td>Số lượng</td>
                <td>Đơn giá</td>
            </tr>
    ";
    foreach($gio as $key=>$value) {
        echo "
            <tr>
                <td>$key</td>
                <td>".$value['ten']."</td>
                <td>".$value['soluong']."</td>
                <td>".$value['gia']."</td>
            </tr>
        ";
    }
    echo "</table>";
    ?>

</body>

</html>