<?php
require 'db.php';

$data = json_decode(file_get_contents("php://input"), true);

$user_id = $data['user_id'];
$full_name = $data['full_name'];
$role_id = $data['role_id'];
$status = $data['status'];
$password = $data['password'];

try {
    if (!empty($password)) {
        $password = password_hash($password, PASSWORD_BCRYPT);
        $sql = "UPDATE users 
                SET password=?, full_name=?, role_id=?, status=?
                WHERE user_id=?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$password, $full_name, $role_id, $status, $user_id]);
    } else {
        $sql = "UPDATE users 
                SET full_name=?, role_id=?, status=?
                WHERE user_id=?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$full_name, $role_id, $status, $user_id]);
    }

    echo json_encode(["status" => true, "message" => "Cập nhật thành công"]);
} catch (Exception $e) {
    echo json_encode(["status" => false, "message" => "Lỗi cập nhật"]);
}
