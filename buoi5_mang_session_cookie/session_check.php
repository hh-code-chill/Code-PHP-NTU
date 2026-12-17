<?php
    session_start();
    if(isset($_SESSION['user']))
        echo "user:" . $_SESSION['user'];
    else
        echo "session user chưa tồn tại"
?>