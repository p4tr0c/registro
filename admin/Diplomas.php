<?php
session_start();
if (isset($_SESSION['usuario'])) {
    $usuario = unserialize($_SESSION['usuario']);
    if ($usuario['id_rol'] == 1) {
        include '../dao/ConnectionManager.php';
        $dao = ConnectionManager::getInstance();
        $connection = $dao->getConnection();
        $connection->beginTransaction();
        $sql = "select status,fecha_lugar,leyenda_taller,leyenda_conferencia from rs_enable_reg WHERE id = 1";
        $stm = $connection->prepare($sql);
        $stm->execute();
        $resultado = $stm->fetch(PDO::FETCH_ASSOC);
        $dao->closeConnection();
        $statusDiplomas = $resultado;
    } else {
        header('Location: ../index.php?message=Permisos insuficientes');
    }
} else {
    header('Location: ../index.php?message=Debe iniciar session');
}
?>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=big5">
    <link rel="stylesheet" href="../css/style.css">
    <script src="../js/jquery-1.12.0.min.js"></script>
</head>

<body>
    <div class="diplomas">
        <p><a href="Dashboard.php">Regresar</a></p>
        <b>Administracion de diplomas y folios</b>
        <?php
        if (isset($_GET['message'])) {
            echo "<br><br><div class='message' id='message'>" . $_GET['message'] . "</div>";
        }
        ?>
        <div class="carga aprobar-pagos">
            <b>Activa/Desactiva la descarga de diplomas:</b><br>
            <form action="FoliosServices.php" method="post">
                <?php
                if ($statusDiplomas['status'] == 1) {
                    echo "Activo:<input type='radio' value='active' name='status' checked='true'><br>";
                    echo "No Activo:<input type='radio' value='deactive' name='status'><br>";
                } else if ($statusDiplomas['status'] == 0) {
                    echo "Activo:<input type='radio' value='active' name='status'><br>";
                    echo "No Activo:<input type='radio' value='deactive' name='status' checked='true'><br>";
                }
                
                echo "<br>";
                echo "Lugar y Fecha de emision:<input size='40' type='text' name='fecha' title='Ejemplo: Tuxtepec, Oaxaca a 14 de Marzo de 1990' value='" . $statusDiplomas['fecha_lugar'] . "'>(<font size='1'>Asi aparecera en el diploma. Ejemplo: Tuxtepec, Oaxaca a 14 de Marzo de 1990</font>)<br>";

                echo "<br>";
                echo "Leyenda talleres:<br><textarea rows='4' cols='80'name='leyenda_taller' title='Ejemplo: Por su destacada partición...'>";
                echo $statusDiplomas['leyenda_taller'];
                echo "</textarea><br>(<font size='1'>Asi aparecera en el diploma. Usa {@leyenda_variable} para agregar una variable.</font>)<br>";

                echo "<br>";
                echo "Leyenda conferencias:<br><textarea rows='4' cols='80'name='leyenda_conferencia' title='Ejemplo: Por su destacada partición...'>";
                echo $statusDiplomas['leyenda_conferencia'];
                echo "</textarea><br>(<font size='1'>Asi aparecera en el diploma. Usa {@leyenda_variable} para agregar una variable.</font>)<br>";

                ?>
                <br>
                <input type="hidden" name="operation" value="activaDownload">
                <input type="submit" value="Cambiar estatus">
            </form>
        </div>
        <div class="carga aprobar-pagos">
            <b>Carga rangos de folios para la generacion de diplomas</b><br><br>
            <form action="FoliosServices.php" method="post">
                Rango incial:<input type="text" name="rangoini"><br>
                Rango final:<input type="text" name="rangofin"><br>
                <input type="hidden" name="operation" value="load">
                <input type="submit" value="Cargar folios">
            </form>
        </div>
        <div class="consulta aprobar-pagos">
            <b>Consulta folios por:</b><br><br>
            <form action="FoliosServices.php" method="post">
                Disponibles:<input type="radio" name="criterio" value="disponible" id="disponible"><br>
                Asignados:<input type="radio" name="criterio" value="ocupado" id="asignado"><br>
                Todos:<input type="radio" name="criterio" value="todos" id="todos"><br>
                Nombre de asistente:<input type="text" name="name"><br>
                <input type="hidden" name="operation" value="search">
                <input type="submit" value="Buscar">
            </form>
        </div>
    </div>
    <div class="consulta aprobar-pagos">
        <form action="FoliosServices.php" method="post">
            <input type="hidden" name="operation" value="delete_desvincula">
            <?php
            if (isset($_SESSION['folios'])) {
                $folios = $_SESSION['folios'];
                echo "<b>Nota:</b><br>*El boton borrar elimina por completo el folio<br>*El boton desvincular solo borrar el vinculo folio-asistente dejando el folio limpio y puede volver a usar<br><br>";
                echo "<input type='submit' value='Eliminar' name='delete'>";
                echo "<input type='submit' value='Desvincular' name='desvincular'>";
                echo "<table id='resultado-search'>";
                echo "<th>Eliminar/Desvincular</th><th>Folio</th><th>Nombre</th><th>Apellido Paterno</th><th>Apellido Materno</th><th>Evento</th>";
                for ($x = 0; $x < sizeof($folios); $x++) {
                    echo "<tr>";
                    echo "<td><input type='checkbox' name='folio_" . $folios[$x]['folio'] . "' value=" . $folios[$x]['folio'] . "></td>";
                    echo "<td>" . $folios[$x]['folio'] . "</td>";
                    if (isset($folios[$x]['firstname'])) {
                        echo "<td>" . $folios[$x]['firstname'] . "</td>";
                    } else {
                        echo "<td></td>";
                    }

                    if (isset($folios[$x]['lastname'])) {
                        echo "<td>" . $folios[$x]['lastname'] . "</td>";
                    } else {
                        echo "<td></td>";
                    }

                    if (isset($folios[$x]['motherlastname'])) {
                        echo "<td>" . $folios[$x]['motherlastname'] . "</td>";
                    } else {
                        echo "<td></td>";
                    }

                    if (isset($folios[$x]['name'])) {
                        echo "<td>" . $folios[$x]['name'] . "</td>";
                    } else {
                        echo "<td></td>";
                    }
                    echo "</tr>";
                }
                echo "</table>";

                echo "<div class = 'resultado' id = 'resultado'>";
                echo "</div>";
                $_SESSION['folios'] = NULL;
                echo "<input type='submit' value='Eliminar' name='delete'>";
                echo "<input type='submit' value='Desvincular' name='desvincular'>";
            }
            ?>
        </form>
    </div>
    <div class="resultado" id="resultado      "></div>

</body>

</html>