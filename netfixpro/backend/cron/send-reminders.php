<?php
require_once __DIR__.'/../config.php';
// Send Meet link to bookings starting in next 5 minutes
$window = date('Y-m-d H:i:s', strtotime('+5 minutes'));
$now = date('Y-m-d H:i:s');
$stmt = $conn->prepare("SELECT b.*, u.whatsapp_number FROM bookings b JOIN users u ON b.user_id=u.id WHERE b.status='pending' AND b.scheduled_time BETWEEN ? AND ?");
$stmt->bind_param('ss',$now,$window);
$stmt->execute();
$res = $stmt->get_result();
while($row = $res->fetch_assoc()){
    $phone = $row['whatsapp_number'];
    $link = $row['meet_link'];
    if(WHATSAPP_API_TOKEN){
        // Use WhatsApp Cloud API (example)
        // ...
    }else{
        // Fallback: log or email admin
        error_log("Reminder: send Meet link to $phone for booking {$row['id']}");
    }
    $upd = $conn->prepare("UPDATE bookings SET status='meeting_sent' WHERE id=?");
    $upd->bind_param('i',$row['id']);
    $upd->execute();
}
echo "Cron ran at ".date('Y-m-d H:i:s');
?>