<?php
require_once '../config.php';
$data = json_decode(file_get_contents('php://input'), true);
$name = trim($data['name'] ?? '');
$email = trim($data['email'] ?? '');
$pass = $data['password'] ?? '';
if (!$name || !$email || !$pass) {
    echo json_encode(['success'=>false,'message'=>'All fields required.']);
    exit;
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success'=>false,'message'=>'Invalid email.']);
    exit;
}
$check = $conn->prepare("SELECT id FROM users WHERE email=?");
$check->bind_param('s', $email);
$check->execute();
if ($check->get_result()->num_rows > 0) {
    echo json_encode(['success'=>false,'message'=>'Email already registered.']);
    exit;
}
$hash = password_hash($pass, PASSWORD_DEFAULT);
$stmt = $conn->prepare("INSERT INTO users (name, email, password_hash, role) VALUES (?,?,?,'customer')");
$stmt->bind_param('sss', $name, $email, $hash);
if ($stmt->execute()) {
    echo json_encode(['success'=>true, 'message'=>'Account created. Please log in.', 'user'=>[
        'id'=>$stmt->insert_id, 'name'=>$name, 'email'=>$email, 'role'=>'customer'
    ]]);
} else {
    echo json_encode(['success'=>false,'message'=>'Registration failed.']);
}
?>