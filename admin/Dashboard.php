<!DOCTYPE html>

<?php
include '../dao/DAOUsuario.php';
session_start();

if (isset($_SESSION['usuario'])) {
    $usuario = unserialize($_SESSION['usuario']);
    if ($usuario['id_rol'] == 1) {
        $daoUsuario = new DAOUsuario();
        $userPaid = $daoUsuario->getUserPaid();
        $estatusRegister=$daoUsuario->getStatusRegistrer();
        //echo '<img src="data:image/png;base64,' . base64_encode($userPaid['payment']) . '"/>';
    } else {
        $_SESSION = array();
                session_destroy();
        header('Location: ../index.php?message=Permisos insuficientes');
    }
} else {
    header('Location: ../index.php?message=Debe iniciar session');
}
if (isset($_GET['message'])) {
    echo $_GET['message'];
}
?>
<html>
    <head>
        <meta charset="UTF-8">
        <title>DashBoard</title>
        <link rel="stylesheet" href="../css/style.css">
    </head>
    <body>
        <div id="var_settings" class="var_settings">
            <div class="name"><p><?php echo $usuario['firstname'] . " " . $usuario['lastname'] . " " . $usuario['motherlastname'] ?></p></div>
            <ul class="menu">
                <li title="Buscar asistente"><a href="Search.php">Buscar Asistentes</a></li>
                <li title="Buscar asistente"><a href="ReportesForm.php">Reportes</a></li>
                <li title="Buscar asistente"><a href="Encuesta.php">Encuesta</a></li>
                <li title="Crea/Edita una conferencia o taller"><a href="Eventos.php">Eventos</a></li>   
                <li title="Administracion de diplomas, carga Folios"><a href="Diplomas.php">Diplomas</a></li>
                <li><a href="UpdateForm.php">Actualizar mis datos</a></li>
                <li><a href="AdminForm.php">Crear usuario administrador</a></li>
                <li><a href="MiscLogin.php">Opciones Avanzadas</a></li>
                <li title="Crea una conferencia o taller"><a href="../filters/CloseSession.php">Salir</a></li>
            </ul>
        </div>    

        <div class="aprobar-pagos">
            Activa/Desactiva el registro de usuarios:<br>
            <form action="ApruebaPagos.php" method="post">
                <?php
                if (isset($estatusRegister)) {
                    if ($estatusRegister['status'] == 1) {
                        echo "Activo:<input type = 'radio' name ='estatus' value='active'  checked='true'><br>";
                        echo "No activo:<input type = 'radio' name ='estatus' value='deactive'><br>";
                    } else {
                        echo "Activo:<input type = 'radio' name ='estatus' value='active'><br>";
                        echo "No activo:<input type = 'radio' name ='estatus' value='deactive' checked='true'><br>";
                    }
                }
                ?>                
                <input type="hidden" name="action" value="estatus_registro">
                <input type="submit" value="Cambiar estatus">
            </form>
        </div>


        <div class="aprobar-pagos">
            Aprobar Pagos:<br>
            <form action="ApruebaPagos.php" method="post">
                <input type="submit" value="Aprobar Seleccionados">
                <table class="tablePaid" id="tablePaid">
                    <th>Mail</th><th>Nombre</th><th>Apellido Paterno</th><th>Apellido Materno</th><th>Evento</th><th>Tipo de Evento</th><th>Fecha de Pago</th><th>Pago</th><th>Aprobar</th>
                    <?php
                    
                    for ($x = 0; $x < sizeof($userPaid); $x++) {
                        $pago = $userPaid[$x]['payment'];
                        $tokenPayment = explode("/", $userPaid[$x]['payment']);
                        if (sizeof($tokenPayment) > 0) {
                            $pago = $tokenPayment[sizeof($tokenPayment) - 1];
                        }
                        echo "<tr>";
                        echo "<td>" . $userPaid[$x]['mail'] . "</td>";
                        echo "<td>" . $userPaid[$x]['firstname'] . "</td>";
                        echo "<td>" . $userPaid[$x]['lastname'] . "</td>";
                        echo "<td>" . $userPaid[$x]['motherlastname'] . "</td>";
                        echo "<td>" . $userPaid[$x]['name'] . "</td>";
                        echo "<td>" . $userPaid[$x]['event_type'] . "</td>";
                        echo "<td>" . $userPaid[$x]['reg_time'] . "</td>";
                        echo "<td><a href='" . $userPaid[$x]['payment'] . "' target='_blank '>Comprobante</a>";
                        echo "</td>";
                        echo "<td><input type='checkbox' name='aprobar_" . $userPaid[$x]['id_confirmed'] . "' value='" . $userPaid[$x]['id_confirmed'] . "'</td></tr>";
                    }
                    ?>
                </table>
                <input type="submit" value="Aprobar Seleccionados">
            </form>
        </div>
    </body>
</html>

