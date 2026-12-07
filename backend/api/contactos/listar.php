<?php
require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../config/auth.php';
$stmt = $pdo->prepare('SELECT id, nombre, apellido, telefono, email, direccion, notas, foto FROM contactos WHERE usuario_id=? ORDER BY id DESC');
$stmt->execute([$usuario_id]);
echo json_encode(['success'=>true, 'data'=>$stmt->fetchAll()], JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
