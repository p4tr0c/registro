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
        <title>MiscLogin</title>
        <link rel="stylesheet" href="../css/style.css">
    </head>
    <body>
        <form action="MiscAction.php" method="POST">
            Usuario:<input type="text" name="usser"><br>
            Contraseña:<input type="password" name="password"><br>
            <input type="submit" value="Entrar">
        </form>
    </body>
</html>