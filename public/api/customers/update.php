<?php
header('Content-Type: application/json; charset=utf-8');
http_response_code(501);
echo json_encode(['error'=>'not_implemented','todo':'Implémentez les endpoints customers en vous inspirant de /api/destinations.']);
