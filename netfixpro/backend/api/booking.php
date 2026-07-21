<?php
require_once '../config.php';
header('Content-Type: application/json');
$data = json_decode(file_get_contents('php://input'),true);
$user_id = $data['user_id'] ?? 1; // replace with actual auth
$service = $data['service'] ?? 'General';
$scheduled = $data['scheduled_time'] ?? date('Y-m-d H:i:s');
$meet = GOOGLE_MEET_LINK;
$stmt = $conn->prepare("INSERT INTO bookings (user_id,service,scheduled_time,meet_link,status) VALUES (?,?,?,?,'pending')");
$stmt->bind_param('isss',$user_id,$service,$scheduled,$meet);
if($stmt->execute()){
    echo json_encode(['success'=>true,'booking_id'=>$stmt->insert_id]);
}else{
    echo json_encode(['success'=>false,'error'=>$conn->error]);
}
?>