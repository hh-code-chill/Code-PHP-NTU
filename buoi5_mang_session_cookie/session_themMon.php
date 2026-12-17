<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Them mon</title>
</head>
<body>
    <?php
        session_start();
        if(isset($_POST['submit']))
            {
                $_SESSION['monhoc'][]=$_POST['txtMonHoc'];
            }
    ?>
    <form action="" method="post">
        <input type = "text" name="txtMonHoc">
        <input type="submit" name="submit" value="Nhập môn học" <br>
        <p>Danh sách môn học</p>
        <ul>
            <?php
            if(isset($_SESSION['monhoc'])){
                for($i=0;$i<count($_SESSION['monhoc']);$i++) {
                    echo "<li>".$_SESSION['monhoc'][$i]."</li>";
                }
            }
            ?>
        </ul>
    </form>
</body>
</html>