<?php
require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../config/auth.php';
$user = trim($_POST['nombre_de_usuario'] ?? $usuario['nombre_de_usuario']);
$foto = guardar_foto($_FILES['foto'] ?? null, 'usuarios', false);
$password = $_POST['password'] ?? '';
if ($user === '' || strlen($user) > 50) responder(false, 'Nombre de usuario inválido.', [], 400);
$stmt = $pdo->prepare('SELECT id FROM usuarios WHERE nombre_de_usuario = ? AND id <> ?');
$stmt->execute([$user, $usuario_id]);
if ($stmt->fetch()) responder(false, 'Ese nombre de usuario ya está ocupado.', [], 409);
if ($password !== '') {
    if (strlen($password) < 6) responder(false, 'La contraseña debe tener al menos 6 caracteres.', [], 400);
    $hash = password_hash($password, PASSWORD_DEFAULT);
    if ($foto) $stmt = $pdo->prepare('UPDATE usuarios SET nombre_de_usuario=?, password=?, foto=? WHERE id=?');
    else $stmt = $pdo->prepare('UPDATE usuarios SET nombre_de_usuario=?, password=? WHERE id=?');
    $foto ? $stmt->execute([$user, $hash, $foto, $usuario_id]) : $stmt->execute([$user, $hash, $usuario_id]);
} else {
    if ($foto) {
        $stmt = $pdo->prepare('UPDATE usuarios SET nombre_de_usuario=?, foto=? WHERE id=?');
        $stmt->execute([$user, $foto, $usuario_id]);
    } else {
        $stmt = $pdo->prepare('UPDATE usuarios SET nombre_de_usuario=? WHERE id=?');
        $stmt->execute([$user, $usuario_id]);
    }
}
$stmt = $pdo->prepare('SELECT id, nombre_de_usuario, foto FROM usuarios WHERE id=?');
$stmt->execute([$usuario_id]);
responder(true, 'Perfil actualizado.', ['data' => $stmt->fetch()]);
