<?php 

$dsn = "mysql:host=localhost;dbname=Meta_user;charset=utf8mb4";
$dbusername = "root";
$dbpassword = "";

    try{
        $pdo = new PDO($dsn,$dbusername,$dbpassword);
        $pdo->setAttribute(PDO:: ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
            
        
    } catch(PDOException $e) {
        echo"Connection failed:" . $e->getMessage();
        die("Database not responding!");
    }
    ?>