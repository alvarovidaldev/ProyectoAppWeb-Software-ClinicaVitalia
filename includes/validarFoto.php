<?php
// Validates an uploaded doctor photo.
// Returns ['ok' => bool, 'vacio' => bool, 'mime' => string|null, 'error' => string|null].
// 'vacio' is true when no file was sent (not an error).

const FOTO_MAX_BYTES = 2 * 1024 * 1024;
const FOTO_MIMES = ['image/jpeg' => 'JPG', 'image/png' => 'PNG'];

function validarFoto($archivo)
{
    $res = ['ok' => false, 'vacio' => false, 'mime' => null, 'error' => null];

    if (!$archivo || !isset($archivo['error']) || $archivo['error'] === UPLOAD_ERR_NO_FILE) {
        $res['ok'] = true;
        $res['vacio'] = true;
        return $res;
    }

    switch ($archivo['error']) {
        case UPLOAD_ERR_OK:
            break;
        case UPLOAD_ERR_INI_SIZE:
        case UPLOAD_ERR_FORM_SIZE:
            $res['error'] = 'La imagen supera el tamaño máximo permitido (2 MB).';
            return $res;
        case UPLOAD_ERR_PARTIAL:
            $res['error'] = 'La imagen se subió de forma incompleta. Intente nuevamente.';
            return $res;
        default:
            $res['error'] = 'No se pudo subir la imagen (código de error ' . (int)$archivo['error'] . ').';
            return $res;
    }

    if ($archivo['size'] > FOTO_MAX_BYTES) {
        $mb = round($archivo['size'] / (1024 * 1024), 2);
        $res['error'] = "La imagen pesa $mb MB y el máximo permitido es 2 MB.";
        return $res;
    }

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $archivo['tmp_name']);
    finfo_close($finfo);

    if (!isset(FOTO_MIMES[$mime])) {
        $res['error'] = 'Formato no permitido (' . $mime . '). Solo se aceptan imágenes JPG o PNG.';
        return $res;
    }

    $res['ok'] = true;
    $res['mime'] = $mime;
    return $res;
}

// Stops the request showing the validation error and going back to the form.
function rechazarFoto($mensaje)
{
    echo '<script>alert(' . json_encode('No se guardó ningún cambio. ' . $mensaje, JSON_UNESCAPED_UNICODE) . '); history.back();</script>';
    exit;
}
