<?php
require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../config/auth.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) responder(false, 'ID inválido.', [], 400);
$stmt = $pdo->prepare('SELECT id, nombre, apellido, telefono, email, direccion, notas, foto FROM contactos WHERE id=? AND usuario_id=?');
$stmt->execute([$id, $usuario_id]);
$data = $stmt->fetch();
if (!$data) responder(false, 'Contacto no encontrado.', [], 404);
responder(true, 'Contacto obtenido.', ['data'=>$data]);
