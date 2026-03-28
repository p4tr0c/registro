<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: ../index.php?message=Debe iniciar session');
}
?>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Login</title>
        <script src="../js/jquery-1.12.0.min.js"></script>
        <link rel="stylesheet" href="../js/jquery/jquery-ui.css">
        <link rel="stylesheet" href="../css/style.css">
        <script src="../js/jquery/jquery-ui.js"></script>
        <link rel="stylesheet" href="../js/timepicker/jquery-ui-timepicker-addon.css">
        <script src="../js/timepicker/jquery-ui-timepicker-addon.js"></script>
        <script>
            $(function () {
                $("#add_event").dialog();
            });
            $(function () {
                $("#star_date,#end_date").datetimepicker({
                    changeMonth: true,
                    changeYear: true,
                    dateFormat: "yy-mm-dd",
                    timeFormat: "hh:mm:ss"
                });
            });
        </script>
    </head>
    <body>
        <p><a href="Dashboard.php">Regresar</a></p>
        <div id="add_event" title="Crear Evento">
            <form action="AddEvent.php" method="post">
                Tipo de evento:<select  name="id_event_type">
                    <option value="1">Conferencia</option>
                    <option value="2">Taller</option>
                </select><br>
                Nombre:<input type="text" name="name"><br>
                Descripcion:<input type="text" name="description"><br>
                Ponente:<input type="text" name="speaker"><br>
                Fecha inicio:<input type="text" name="start_time" id="star_date"><br>
                Fecha fin:<input type="text" name="end_time" id="end_date"><br>
                Capacidad:<input type="text" name="quota"><br>
                Lugar:<input type="text" name="place"><br>
                <input type="submit" value="Crear">
            </form>
            <div class="message"><?php
                if (isset($_GET['message'])) {
                    echo $_GET['message'];
                }
                ?></div>
        </div>
    </body>
</html>

