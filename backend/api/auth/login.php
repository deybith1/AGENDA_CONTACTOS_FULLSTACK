<?php
require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') responder(false, 'Método no permitido.', [], 405);
$data = entrada_json();
$user = trim($data['nombre_de_usuario'] ?? '');
$pass = $data['password'] ?? '';
$stmt = $pdo->prepare('SELECT id, nombre_de_usuario, password, foto FROM usuarios WHERE nombre_de_usuario = ? LIMIT 1');
$stmt->execute([$user]);
$row = $stmt->fetch();
if (!$row || !password_verify($pass, $row['password'])) responder(false, 'Usuario o clave incorrectos.', [], 401);
$token = bin2hex(random_bytes(32));
$expira = date('Y-m-d H:i:s', time() + 60 * 60 * 24);
$stmt = $pdo->prepare('UPDATE usuarios SET token = ?, token_expiracion = ? WHERE id = ?');
$stmt->execute([$token, $expira, $row['id']]);
responder(true, 'Inicio de sesión exitoso', [
    'token' => $token,
    'usuario' => ['id' => (int)$row['id'], 'nombre_de_usuario' => $row['nombre_de_usuario'], 'foto' => $row['foto'] ?? '']
]);
