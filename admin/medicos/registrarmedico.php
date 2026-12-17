<?php
// session_start();
// $auth = $_SESSION['login'];
// if (!$auth) {
//     header('Location:/clinica');
// }

require "../../includes/config/database.php";
$db = conectarDB();

if ($_POST) {
    $n = $_POST['nom'];
    $pa = $_POST['pat'];
    $m = $_POST['mat'];
    $t = $_POST['tel'];
    // $i = $_FILES['imagen']['name']; 
    $e = $_POST['em']; // Nuevo campo para el email
    $p = $_POST['pas']; // Nuevo campo para la contraseña
    $ci =$_POST['ci'];
    $es =$_POST['esp'];
    

    require_once '../../includes/validarFoto.php';
    $foto = validarFoto($_FILES['imagen'] ?? null);
    if (!$foto['ok']) {
        rechazarFoto($foto['error']);
    }

    $pashash=password_hash($p,PASSWORD_DEFAULT);
    var_dump($pashash);

    // Insertar datos del nuevo medico
    $con_sql = "INSERT INTO medico (mNombre, mPaterno, mMaterno, mTelefono,especialidad,mCi,imagen,email,pasword,estado) VALUES ('$n', '$pa', '$m', '$t','$es','$ci','defaultDoc.png','$e', '$pashash','Activo')";

    $res = mysqli_query($db,$con_sql);
        if($res){
            if(!$foto['vacio']){
                $i = mysqli_insert_id($db);
                $tmp=$_FILES['imagen']['tmp_name'];
                $mime=$foto['mime'];
                $null = null;
                $stmt = mysqli_prepare($db, "UPDATE medico SET foto = ?, fotoTipo = ? WHERE idMedico = ?");
                mysqli_stmt_bind_param($stmt, "bsi", $null, $mime, $i);
                mysqli_stmt_send_long_data($stmt, 0, file_get_contents($tmp));
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
            }
            ?>
            <script>
                alert('Se registro');
                location.href='listadoMedico.php';
            </script>
            <?php
        }
        else
            echo "ERROR";

}
?>