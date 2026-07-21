<?php
require_once '../config.php';
header('Content-Type: application/json');
$day = date('w');
$time = date('H:i:s');
$stmt = $conn->prepare("SELECT * FROM availability WHERE day_of_week=? AND start_time<=? AND end_time>=?");
$stmt->bind_param('iss',$day,$time,$time);
$stmt->execute();
$res = $stmt->get_result();
if($res->num_rows > 0){
    echo json_encode(['available'=>true]);
}else{
    // Generate next slots (simplified: next 6 hours)
    $slots = [];
    for($i=1;$i<=6;$i++){
        $ts = strtotime("+$i hours");
        $slots[] = date('H:i',$ts);
    }
    echo json_encode(['available'=>false,'nextSlots'=>$slots]);
}
?>