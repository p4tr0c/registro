<?php

session_start();
if (isset($_SESSION['usuario'])) {
    $usuario = unserialize($_SESSION['usuario']);
    if ($usuario['id_rol'] == 1) {
        $_SESSION = array();
        session_destroy();
        header('Location: ../index.php?message=Permisos insuficientes');
    } else if ($usuario['id_rol'] == 2) {
        header('Location: Dashboard.php');
    }
} else {
    header('Location: ../index.php?message=Debe iniciar session');
}
?>

