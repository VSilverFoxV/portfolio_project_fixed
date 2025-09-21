<?php
$host = "mysql";
$user = "root";
$pass = "root";
$db   = "portfolio";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Ошибка подключения: " . $conn->connect_error);
}
?>
