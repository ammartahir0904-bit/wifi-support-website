<?php
session_start();
require_once '../config.php';
if($_POST){
    $email = $_POST['email'] ?? '';
    $pass = $_POST['password'] ?? '';
    $stmt = $conn->prepare("SELECT id,password_hash FROM users WHERE email=? AND role='admin'");
    $stmt->bind_param('s',$email);
    $stmt->execute();
    $res = $stmt->get_result();
    if($row = $res->fetch_assoc()){
        if(password_verify($pass,$row['password_hash'])){
            $_SESSION['admin_id'] = $row['id'];
            header('Location: ../admin/dashboard.html');
            exit;
        }
    }
    die('Invalid credentials');
}
?>