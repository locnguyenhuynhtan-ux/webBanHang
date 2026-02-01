<?php
require 'db.php';

$data = json_decode(file_get_contents("php://input"), true);

$username = $data['username'];
$password = password_hash($data['password'], PASSWORD_BCRYPT);
$full_name = $data['full_name'];
$role_id = $data['role_id'];
$status = $data['status'];

try {
    // Kiểm tra username trùng
    $check = $conn->prepare("SELECT user_id FROM users WHERE username = ?");
    $check->execute([$username]);
    if ($check->rowCount() > 0) {
        echo json_encode(["status" => false, "message" => "Username đã tồn tại"]);
        exit;
    }

    $sql = "INSERT INTO users(username, password, full_name, role_id, status, created_at)
            VALUES (?, ?, ?, ?, ?, NOW())";

    $stmt = $conn->prepare($sql);
    $stmt->execute([$username, $password, $full_name, $role_id, $status]);

    echo json_encode(["status" => true, "message" => "Thêm người dùng thành công"]);
} catch (Exception $e) {
    echo json_encode(["status" => false, "message" => "Lỗi thêm user"]);
}
