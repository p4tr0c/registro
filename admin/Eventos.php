<!DOCTYPE html>
<!--
To change this license header, choose License Headers in Project Properties.
To change this template file, choose Tools | Templates
and open the template in the editor.
-->
<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: ../index.php?message=Debe iniciar session');
} else {
    $usuario = unserialize($_SESSION['usuario']);
    if ($usuario['id_rol'] == 2) {
        $_SESSION = array();
        session_destroy();
        header('Location: ../index.php?message=Permisos insuficientes');
    }
}
?>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Eventos</title>
        <link rel="stylesheet" href="../css/style.css">
    </head>
    <body>
        <p><a href="Dashboard.php">Regresar</a></p>
        <a href="EventForm.php" >Crear nuevo evento</a>
        <div class="active-event">
            <?php
            include '../dao/DAOEvent.php';
            $daoEvent = new DAOEvent();
            $events = $daoEvent->getAllEvent();
            ?>
            <table class="active_event" border="1">
                <tr class="header">
                    <th>Estatus</th><th>Tipo de Evento</th><th>Nombre</th><th>Descripcion</th><th>Ponente</th><th>Fecha inicio</th><th>Fecha fin</th><th>Capacidad</th><th>Capacidad disponible</th><th>Lugar</th><th>Detalles</th>
                </tr>
                <?php
                for ($x = 0; $x < sizeof($events); $x++) {
                    echo "<tr>";
                    echo "<td>" . ($events[$x]['active'] == 0 ? 'No activo' : 'Activo') . "</td>";
                    echo "<td>" . $events[$x]['event_type'] . "</td>";
                    echo "<td>" . $events[$x]['name'] . "</td>";
                    echo "<td>" . $events[$x]['description'] . "</td>";
                    echo "<td>" . $events[$x]['speaker'] . "</td>";
                    echo "<td>" . $events[$x]['start_time'] . "</td>";
                    echo "<td>" . $events[$x]['end_time'] . "</td>";
                    echo "<td>" . $events[$x]['quota'] . "</td>";
                    echo "<td>" . $events[$x]['quota_available'] . "</td>";
                    echo "<td>" . $events[$x]['place'] . "</td>";
                    echo "<td><a href='UpdateEventForm.php?id=" . $events[$x]['id'] . "'>Detalles</a></td>";
                    //}
                    echo "</tr>";
                }
                ?>
            </table>
        </div>
    </body>
</html>
<?php
/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
?>
