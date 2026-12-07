<?php
require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../config/auth.php';
$nombre = trim($_POST['nombre'] ?? '');
$telefono = trim($_POST['telefono'] ?? '');
if ($nombre === '' || $telefono === '') responder(false, 'Nombre y teléfono son obligatorios.', [], 400);
$foto = guardar_foto($_FILES['foto'] ?? null, 'contactos', true);
$stmt = $pdo->prepare('INSERT INTO contactos (usuario_id,nombre,apellido,telefono,email,direccion,notas,foto) VALUES (?,?,?,?,?,?,?,?)');
$stmt->execute([$usuario_id,$nombre,trim($_POST['apellido'] ?? ''),$telefono,trim($_POST['email'] ?? ''),trim($_POST['direccion'] ?? ''),trim($_POST['notas'] ?? ''),$foto]);
responder(true, 'Contacto creado correctamente.', ['id'=>(int)$pdo->lastInsertId()], 201);
