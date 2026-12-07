
<?php

function responder($success, $message, $extra = [], $status = 200) {
    http_response_code($status);

    echo json_encode(
        array_merge([
            'success' => $success,
            'message' => $message
        ], $extra),
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
    );

    exit;
}

function entrada_json() {
    $data = json_decode(file_get_contents('php://input'), true);

    return is_array($data) ? $data : [];
}

function guardar_foto($file, $folder, $required = false) {

    if (!isset($file) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        if ($required) {
            responder(false, 'La fotografía es obligatoria.', [], 400);
        }

        return null;
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        responder(false, 'No se pudo subir la imagen.', [], 400);
    }

    if ($file['size'] > 5 * 1024 * 1024) {
        responder(false, 'La imagen supera 5 MB.', [], 400);
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    if (!isset($allowed[$mime])) {
        responder(false, 'Formato de imagen no permitido.', [], 400);
    }

    $dir = __DIR__ . '/../uploads/' . $folder . '/';

    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }

    $name = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];

    if (!move_uploaded_file($file['tmp_name'], $dir . $name)) {
        responder(false, 'No se pudo guardar la imagen.', [], 500);
    }

    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        ? 'https'
        : 'http';

    // Ruta base del proyecto hasta backend
    $base = rtrim(dirname(dirname($_SERVER['SCRIPT_NAME'])), '/');

    // Dirección pública de la imagen
    return $scheme . '://' . $_SERVER['HTTP_HOST']
        . $base . '/uploads/' . $folder . '/' . $name;
}
