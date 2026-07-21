<?php
define('DB_HOST', 'sql106.infinityfree.com');
define('DB_USER', 'if0_42462497');
define('DB_PASS', 'nJlD7GSAUFo');   // ← change this to your real InfinityFree password
define('DB_NAME', 'if0_42462497_netfix');
define('GOOGLE_MEET_LINK', 'https://meet.google.com/abc-defg-hij');
define('WHATSAPP_API_TOKEN', '');
define('SITE_URL', 'https://yourdomain.epizy.com');   // ← your actual free subdomain

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(['success'=>false, 'message'=>'Database connection failed.']);
    exit;
}
?>