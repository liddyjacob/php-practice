<?php

$dsn = "mysql:host=localhost;dbname=php_practice";
$dbusername = "admin";
$dbpassword = "admin";

try{
    $pdo = new PDO($dsn,$dbusername,$dbusername);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    #echo "Connection Succeeded.";

} catch (PDOException $e) {
    echo "Connection Failed: " . $e->getMessage();
}