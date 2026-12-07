<?php
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/helpers.php';

$headers = function_exists('getallheaders') ? getallheaders() : [];
$authorization = $headers['Authorization'] ?? $headers['authorization'] ?? '';
if (!preg_match('/Bearer\s+(.+)/i', $authorization, $matches)) {
    responder(false, 'Token requerido.', [], 401);
}
$token = trim($matches[1]);
$stmt = $pdo->prepare('SELECT id, nombre_de_usuario, foto FROM usuarios WHERE token = ? AND token_expiracion > NOW() LIMIT 1');
$stmt->execute([$token]);
$usuario = $stmt->fetch();
if (!$usuario) responder(false, 'Token inválido o expirado.', [], 401);
$usuario_id = (int)$usuario['id'];
