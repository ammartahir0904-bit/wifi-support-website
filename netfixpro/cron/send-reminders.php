<?php
require_once __DIR__.'/../config.php';
$window = date('Y-m-d H:i:s', strtotime('+5 minutes'));
$now = date('Y-m-d H:i:s');
$stmt = $conn->prepare("SELECT b.*, u.whatsapp_number FROM bookings b JOIN users u ON b.user_id=u.id WHERE b.status='pending' AND b.scheduled_time BETWEEN ? AND ?");
$stmt->bind_param('ss', $now, $window);
$stmt->execute();
$res = $stmt->get_result();
while ($row = $res->fetch_assoc()) {
    // In real scenario, use WhatsApp API or log to file
    error_log("Remind: Booking {$row['id']} for {$row['whatsapp_number']}");
    $upd = $conn->prepare("UPDATE bookings SET status='meeting_sent' WHERE id=?");
    $upd->bind_param('i', $row['id']);
    $upd->execute();
}
echo "Cron executed.\n";
?>