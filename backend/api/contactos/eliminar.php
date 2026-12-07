<?php
require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../config/auth.php';
$data = entrada_json();
$id = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id) responder(false, 'ID inválido.', [], 400);
$stmt = $pdo->prepare('DELETE FROM contactos WHERE id=? AND usuario_id=?');
$stmt->execute([$id,$usuario_id]);
if ($stmt->rowCount() === 0) responder(false, 'Contacto no encontrado.', [], 404);
responder(true, 'Contacto eliminado correctamente.');
