<?php
require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../config/auth.php';
$stmt = $pdo->prepare('UPDATE usuarios SET token=NULL, token_expiracion=NULL WHERE id=?');
$stmt->execute([$usuario_id]);
responder(true, 'Sesión cerrada correctamente.');
