<?php
require_once '../../config.php';
$res = $conn->query("SELECT b.id, u.name AS user_name, b.service, b.scheduled_time, b.status FROM bookings b JOIN users u ON b.user_id=u.id ORDER BY b.scheduled_time DESC");
$bookings = [];
while ($row = $res->fetch_assoc()) $bookings[] = $row;
echo json_encode(['success'=>true, 'bookings'=>$bookings]);
?>