<?php

session_start();
if (isset($_SESSION['usuario'])) {
    $usuario = unserialize($_SESSION['usuario']);
    if ($usuario['id_rol'] == 2) {
        header('Location: ../asistente/');
    } else if ($usuario['id_rol'] == 1) {
        header('Location: ../admin/');
    }
} else {
    header('Location: ../index.php?message=Debe iniciar session');
}
?>

