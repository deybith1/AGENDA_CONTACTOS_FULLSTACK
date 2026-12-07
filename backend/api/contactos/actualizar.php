<?php
require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../config/auth.php';
$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
$nombre = trim($_POST['nombre'] ?? '');
$telefono = trim($_POST['telefono'] ?? '');
if (!$id || $nombre === '' || $telefono === '') responder(false, 'ID, nombre y teléfono son obligatorios.', [], 400);
$stmt = $pdo->prepare('SELECT foto FROM contactos WHERE id=? AND usuario_id=?');
$stmt->execute([$id,$usuario_id]);
$actual = $stmt->fetch();
if (!$actual) responder(false, 'Contacto no encontrado.', [], 404);
$nuevaFoto = guardar_foto($_FILES['foto'] ?? null, 'contactos', false);
$foto = $nuevaFoto ?: $actual['foto'];
$stmt = $pdo->prepare('UPDATE contactos SET nombre=?, apellido=?, telefono=?, email=?, direccion=?, notas=?, foto=? WHERE id=? AND usuario_id=?');
$stmt->execute([$nombre,trim($_POST['apellido'] ?? ''),$telefono,trim($_POST['email'] ?? ''),trim($_POST['direccion'] ?? ''),trim($_POST['notas'] ?? ''),$foto,$id,$usuario_id]);
responder(true, 'Contacto actualizado correctamente.');
