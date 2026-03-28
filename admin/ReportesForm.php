<?php
session_start();
if (isset($_SESSION['usuario'])) {
    $usuario = unserialize($_SESSION['usuario']);
    if ($usuario['id_rol'] == 1) {
        include 'ReportesServices.php';
        $dao = new ReportesServices();
        $eventsName = $dao->getNameEvent();
    } else {
        header('Location: ../index.php?message=Permisos insuficientes');
    }
} else {
    header('Location: ../index.php?message=Debe iniciar session');
}
?>
<html>
    <head>
        <link rel="stylesheet" href="../css/style.css">
        <script src="../js/jquery-1.12.0.min.js"></script>
        <script>
            $(document).ready(function() {
                $('#event').change(function() {
                    var idEvent = $('#event').val();
                    var criterio = "criterio=id&id=" + idEvent + "";
                    getAllRecords(criterio);
                });
                $('#taller').click(function() {
                    var criterio = "criterio=taller";
                    getAllRecords(criterio);
                    $("#taller").prop('checked', false);
                });
                $('#conferencia').click(function() {
                    var criterio = "criterio=conferencias";
                    getAllRecords(criterio);
                    $("#conferencia").prop('checked', false);
                });
            });
            function getAllRecords(criterio) {
                var urlAction = "ReporteJson.php?" + criterio;
                console.log(urlAction);
                var estatusHttp = 200;
                var objJson = null;
                if (window.XMLHttpRequest) {
                    peticion_http = new XMLHttpRequest();
                }
                else if (window.ActiveXObject) {
                    peticion_http = new ActiveXObject("Microsoft.XMLHTTP");
                }

                peticion_http.open('POST', urlAction, true);
                peticion_http.send(null);
                peticion_http.onreadystatechange = muestraContenido;
                function muestraContenido() {
                    if (peticion_http.readyState === 4) {
                        if (peticion_http.status === estatusHttp) {
                            var respuestaJson = peticion_http.responseText;
                            //var objJson=eval("("+respuestaJson+")");
                            objJson = JSON.parse(respuestaJson);
                            table = ("<form action='CreateReport.php' method='post'>");
                            table += ("<input type='submit' value='Exportar a CSV'</input>");
                            table += ("<input type='hidden' name='data_export' value='" + respuestaJson + "'</input>");
                            //table += ("<input type='submit' value='Registrar asistencia'>");
                            table += ("<table id='resultado-search'>");
                            table += ("<th>Nombre</th><th>Apellido paterno</th><th>Apellido Materno</th><th>Email</th><th>Tipo de Evento</th><th>Evento</th><th>Estatus</th><th>Editar</th>");
                            for (x = 0; x < objJson.length; x++) {
                                table += ("<tr>");
                                table += ("<td>" + objJson[x]['firstname'] + "</td>");
                                table += ("<td>" + objJson[x]['lastname'] + "</td>");
                                table += ("<td>" + objJson[x]['motherlastname'] + "</td>");
                                table += ("<td>" + objJson[x]['mail'] + "</td>");
                                table += ("<td>" + (objJson[x]['event_type'] === null ? "" : objJson[x]['event_type']) + "</td>");
                                table += ("<td>" + (objJson[x]['event'] === null ? "" : objJson[x]['event']) + "</td>");
                                table += ("<td>" + (objJson[x]['estatus_payment'] === null ? "" : objJson[x]['estatus_payment']) + "</td>");
                                //table += ("<td><input type='checkbox' name='asistencia_" + objJson[x]['id_user_confirmed'] + "' value='" + objJson[x]['id_user_confirmed'] + "'></td>");
                                table += ("<td><a href='../asistente/UpdateForm.php?asistente=" + objJson[x]['id'] + "'>Editar</a></td>");
                                table += ("</tr>");
                            }
                            table += ("</table>");
                            //table += ("<input type='submit' value='Registrar asistencia'>");
                            table += ("</form>");
                            $('#resultado').html(table);
                        }
                    }
                }
            }
        </script>
    </head>
    <body>
        <div class="reportes">
            <p><a href="Dashboard.php">Regresar</a></p>
            <b>Buscar todos los asistentes de:</b>
            <form action="">
                El evento:
                <select name="event" id="event">
                    <option selected="true">-----</option>
                    <?php
                    for ($x = 0; $x < sizeof($eventsName); $x++) {
                        echo "<option value=" . $eventsName[$x]['id'] . ">" . $eventsName[$x]['name'] . "</option>";
                    }
                    ?>   
                </select><br>
                Talleres:<input type="radio" id="taller" name="taller" value="taller"><br>
                Conferencias:<input type="radio" id="conferencia" name="conferencia" value="conferencia"><br>

            </form>
        </div>
        <div class="resultado" id="resultado"></div>
    </body>
</html>