<?php
$host='localhost';
$dbName='login_register_system';
$username='root';
$password='';

try {
    $pdo=new PDO("mysql:host=$host;dbname=$dbName;charset=utf8mb4",$username,$password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
    error_log('Connected successfully ^_^');
} catch (PDOException $error) {
    die('Connection failed '.$error->getMessage());
}

?>