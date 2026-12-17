<?php
// Serves the doctor photo: BLOB first, fallback to the legacy file in imagenes/
require "../../includes/config/database.php";
$db = conectarDB();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = mysqli_prepare($db, "SELECT foto, fotoTipo, imagen FROM medico WHERE idMedico = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $foto, $fotoTipo, $imagen);
$found = mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);

if (!$found) {
    http_response_code(404);
    exit;
}

if ($foto !== null) {
    header('Content-Type: ' . ($fotoTipo ?: 'application/octet-stream'));
    header('Content-Length: ' . strlen($foto));
    echo $foto;
    exit;
}

$ruta = __DIR__ . '/imagenes/' . basename((string)$imagen);
if (!is_file($ruta)) {
    $ruta = __DIR__ . '/imagenes/defaultDoc.png';
}
if (!is_file($ruta)) {
    http_response_code(404);
    exit;
}

$finfo = finfo_open(FILEINFO_MIME_TYPE);
header('Content-Type: ' . finfo_file($finfo, $ruta));
header('Content-Length: ' . filesize($ruta));
readfile($ruta);
