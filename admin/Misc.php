<?php
session_start();
if (isset($_SESSION['usuario'])) {
    $usuario = unserialize($_SESSION['usuario']);
    if ($usuario['id_rol'] == 1) {
        
    } else {
        $_SESSION = array();
        session_destroy();
        header('Location: ../index.php?message=Permisos insuficientes');
    }
} else {
    header('Location: ../index.php?message=Debe iniciar session');
}
?>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Misc</title>
        <link rel="stylesheet" href="../css/style.css">
    </head>
    <body>
        <a href="MiscAction.php?operacion=limpiar">Limpiar Base de Datos</a><br>
        <a href="MiscAction.php?operacion=export">Exportar DB</a>
        <br>
        <?php
        if(isset($_GET['message'])){
            echo $_GET['message'];
        }
        ?>
    </body>
</html>