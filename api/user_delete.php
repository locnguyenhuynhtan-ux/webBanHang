<?php
require 'db.php';

$data = json_decode(file_get_contents("php://input"), true);
$user_id = $data['user_id'];

try {
    $stmt = $conn->prepare("DELETE FROM users WHERE user_id=?");
    $stmt->execute([$user_id]);

    echo json_encode(["status" => true, "message" => "Xóa thành công"]);
} catch (Exception $e) {
    echo json_encode(["status" => false, "message" => "Lỗi xóa user"]);
}
