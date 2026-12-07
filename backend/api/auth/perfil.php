<?php
require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../config/auth.php';
responder(true, 'Perfil obtenido correctamente.', ['data' => $usuario]);
