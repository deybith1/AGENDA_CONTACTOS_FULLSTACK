<?php
require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') responder(false, 'Método no permitido.', [], 405);
$user = trim($_POST['nombre_de_usuario'] ?? '');
$pass = $_POST['password'] ?? '';
if ($user === '' || strlen($user) > 50 || strlen($pass) < 6) responder(false, 'Usuario requerido y contraseña de al menos 6 caracteres.', [], 400);
$stmt = $pdo->prepare('SELECT id FROM usuarios WHERE nombre_de_usuario = ?');
$stmt->execute([$user]);
if ($stmt->fetch()) responder(false, 'El nombre de usuario ya existe.', [], 409);
$foto = guardar_foto($_FILES['foto'] ?? null, 'usuarios', false);
$hash = password_hash($pass, PASSWORD_DEFAULT);
$stmt = $pdo->prepare('INSERT INTO usuarios (nombre_de_usuario, password, foto) VALUES (?, ?, ?)');
$stmt->execute([$user, $hash, $foto]);
responder(true, 'Usuario registrado correctamente.', ['usuario_id' => (int)$pdo->lastInsertId()], 201);
