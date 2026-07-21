<?php
require_once '../config.php';
$data = json_decode(file_get_contents('php://input'), true);
$email = trim($data['email'] ?? '');
$pass = $data['password'] ?? '';
if (!$email || !$pass) {
    echo json_encode(['success'=>false,'message'=>'Email and password required.']);
    exit;
}
$stmt = $conn->prepare("SELECT id, name, email, password_hash, role FROM users WHERE email=?");
$stmt->bind_param('s', $email);
$stmt->execute();
$res = $stmt->get_result();
if ($row = $res->fetch_assoc()) {
    if (password_verify($pass, $row['password_hash'])) {
        echo json_encode(['success'=>true, 'message'=>'Login successful.', 'user'=>[
            'id'=>$row['id'], 'name'=>$row['name'], 'email'=>$row['email'], 'role'=>$row['role']
        ]]);
    } else {
        echo json_encode(['success'=>false,'message'=>'Invalid password.']);
    }
} else {
    echo json_encode(['success'=>false,'message'=>'Email not found.']);
}
?>