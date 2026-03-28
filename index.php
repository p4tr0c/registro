<!DOCTYPE html>
<!--
Patricio - Primeras versiones antes del 2018 p4t0,p@tr0ck
-->
<?php
session_start();
if (isset($_SESSION['usuario'])) {
    $usuario = unserialize($_SESSION['usuario']);
    if ($usuario['id_rol'] == 1) {
        header('Location: admin/Dashboard.php');
    } else if ($usuario['id_rol'] == 2) {
        header('Location: asistente/Dashboard.php');
    }
}
?>
<html>
    <head><meta http-equiv="Content-Type" content="text/html; charset=utf-8">
        
        <title>Login</title>
        <script src="js/jquery-1.12.0.min.js"></script>
        <link rel="stylesheet" href="js/jquery/jquery-ui.css">
        <link rel="stylesheet" href="css/style.css">
        <script src="js/jquery/jquery-ui.js"></script>
        <script>
            $(function() {
                $("#form_login").dialog();
            });
        </script>
    </head>
    <body>
        <div id="form_login" title="Login">
            <form action="filters/Login.php" method="post" >
                Mail:<input type="text" name="mail_login"><br>
                Constraseña:<input type="password" name="password_login"><br>
                <input type="submit" value="Entrar"><br>
                <a href="asistente/Registro.php" >o Registrate</a>
            </form>
            <div class="message"><?php
                if (isset($_GET['message'])) {
                    $nopermitidos=array("<",">","/","'");
                    $msg=str_replace($nopermitidos,"",$_GET['message']);
                    echo $msg;
                }
                ?></div>
        </div>
     <br><a href='https://www.agensys.com.mx'>Powered by <b>AgenSys</b></a><br>
    <div>
        <a href="https://www.facebook.com/agensysgc/"><img width="30" title="Siguenos en Facebook" src="facebook.png"/></a>
        <a href="https://www.youtube.com/@agensysgc"><img width="30" title="Siguenos en YouTube" src="youtube.png"/></a>
        <a href='https://www.agensys.com.mx'><img width="30" title="El pode de hacerlo posible" src="favicon.jpg"/></a>
    </div>
    </body>
</html>