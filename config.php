<?php
$host = 'localhost';
$dbname = 'library';
$username = 'root';
$password = '';

try {
    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8";
    $pdo = new PDO($dsn,$username, $password);
    $pdo->exec("SET NAMES utf8");
// $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8 , $username, $password");
// $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

}catch(PDOException $e) {

    die("Erreur de connexion :" . $e->getMessage());
}

?>



