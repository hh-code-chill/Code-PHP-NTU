<?php
    class Connect {
        public function getConnection () {
            $dbHost = 'localhost';
            $dbName = 'dbqlda';       // doi lai dung ten CSDL cua ban
            $dbUser = 'root';          // doi lai dung tai khoan MySQL cua ban
            $dbPass = '';              // doi lai dung mat khau MySQL cua ban
            $dbCharset = 'utf8mb4';

            $dsn = "mysql:host={$dbHost};dbname={$dbName};charset={$dbCharset}";
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION // nem loi ra thay vi im lang   
            ];

            try {
                $pdo = new PDO($dsn, $dbUser, $dbPass, $options);
            } catch (PDOException $e) {
                // Khong lo thong tin ket noi that ra man hinh trong moi truong that
                die('Loi ket noi co so du lieu: ' . $e->getMessage());
            }   

            return $pdo ?? null;
        }
    }
?>