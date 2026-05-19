<?php
include '../../config/config.php';

session_destroy();

http_response_code(200);
echo json_encode(array('success' => true, 'message' => 'Logged out successfully'));
?>