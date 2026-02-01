<?php
$host = "localhost";
$dbname = "qlbanhang";
$username = "root";
$password = "";

try {
    $conn = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8",
        $username,
        $password
    );
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo json_encode([
        "status" => false,
        "message" => "Lỗi kết nối CSDL"
    ]);
    exit;
}
