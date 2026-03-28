<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: ../index.php?message=Debe iniciar session');
}
?>
<html>
    <head>
        <script src="../js/jquery-1.12.0.min.js"></script>
        <link rel="stylesheet" href="../css/style.css">
        <script>
            function cancelSubmit() {
                $("#form_search").submit(function (e) {
                    getAllRecords();
                    //e.preventDefault();
                    return false;
                });
            }
            function getAllRecords() {
                var criterio = $('input[name=criterio]:checked').val();
                var textBusqueda = $('input[name=textSearch]').val();
                var peticion_http;
                var urlAction = "SearchServices.php?textBusqueda=" + textBusqueda + "&criterio=" + criterio;
                //console.log(urlAction);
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
                            table = "<form action='AsistenciaServices.php' method='post'>";
                            table += ("<input type='submit' value='Registrar asistencia'>");
                            table += ("<table id='resultado-search'>");
                            table += ("<th>Asistencia</th><th>Estatus</th><th>Nombre</th><th>Apellido paterno</th><th>Apellido Materno</th><th>Email</th><th>Tipo de Evento</th><th>Evento</th><th>Editar</th><th>Eliminar de este evento</th>");
                            for (x = 0; x < objJson.length; x++) {
                                table += ("<tr>");
                                table += ("<td><input type='checkbox' name='asistencia_" + objJson[x]['id_user_confirmed'] + "' value='" + objJson[x]['id_user_confirmed'] + "'></td>");
                                table += ("<td>" + (objJson[x]['estatus_payment'] === null ? "" : objJson[x]['estatus_payment']) + "</td>");
                                table += ("<td>" + objJson[x]['firstname'] + "</td>");
                                table += ("<td>" + objJson[x]['lastname'] + "</td>");
                                table += ("<td>" + objJson[x]['motherlastname'] + "</td>");
                                table += ("<td>" + objJson[x]['mail'] + "</td>");
                                table += ("<td>" + (objJson[x]['event_type'] === null ? "" : objJson[x]['event_type']) + "</td>");
                                table += ("<td>" + (objJson[x]['event'] === null ? "" : objJson[x]['event']) + "</td>");
                                table += ("<td><a href='../asistente/UpdateForm.php?asistente=" + objJson[x]['id'] + "'>Editar</a></td>");
                                table += ("<td><a href='AsistenciaServices.php?action=borra&id_user_confirmed="+objJson[x]['id_user_confirmed']+"' title='Borra la inscripcion del evento'>Eliminar</a></td>");
                                
                                table += ("</tr>");
                            }
                            table += ("</table>");
                            table += ("<input type='submit' value='Registrar asistencia'>");
                            table += ("</form>");
                            $('#resultado').html(table);
                            //document.getElementById('resultado').innerHTML=table.toString();
                        }
                    }
                }
            }
            //window.onload = getAllRecords();
        </script>
    </head>
    <body>
        <div class="search-asitentes">
            <p><a href="Dashboard.php">Regresar</a></p>
            <p>Buscar</p>
            <form action="" method="post" id="form_search">
                Criterio de busqueda:<br>
                Nombre Completo:<input type="radio" name="criterio" value="fullname" id="criterio" checked="true"><br>
                Nombre:<input type="radio" name="criterio" value="firstname" id="criterio"><br>
                Apellido Paterno<input type="radio" name="criterio" value="lastname" id="criterio"><br>
                Apellido Materno<input type="radio" name="criterio" value="motherlastname" id="criterio"><br>      
                <input type="text" name="textSearch" >
                <input type="submit" value="Buscar" onclick="cancelSubmit()">
            </form>
        </div>
        <div class="resultado" id="resultado"/>
    </body>
</html>