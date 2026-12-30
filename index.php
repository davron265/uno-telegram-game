<?php
header('Content-Type: application/json; charset=utf-8');

echo json_encode([
    'status' => 'success',
    'game' => 'UNO',
    'message' => 'UNO server ishlayapti!',
    'players_limit' => 6
], JSON_UNESCAPED_UNICODE);