<?php
require_once '../../config.php';
$res = $conn->query("SELECT id, name, email, role, whatsapp_number FROM users");
$users = [];
while ($row = $res->fetch_assoc()) $users[] = $row;
echo json_encode(['success'=>true, 'users'=>$users]);
?>