<?php
define('DB_HOST','localhost');
define('DB_USER','netfix_user');
define('DB_PASS','change_me');
define('DB_NAME','netfix_db');
define('GOOGLE_MEET_LINK','https://meet.google.com/abc-defg-hij');
define('WHATSAPP_API_TOKEN',''); // leave empty for deep-link only
define('ADMIN_EMAIL','admin@netfixpro.pk');
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if($conn->connect_error) die("DB connection failed");
?>