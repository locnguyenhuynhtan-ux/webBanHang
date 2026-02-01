<?php
require 'db.php';

$user_id = $_GET['user_id'];

$sql = "SELECT u.user_id, u.username, u.full_name, u.role_id, u.status
        FROM users u
        WHERE u.user_id = ?";

$stmt = $conn->prepare($sql);
$stmt->execute([$user_id]);

echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
