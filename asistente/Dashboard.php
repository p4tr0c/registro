<?php
/**
 * Description of Dashboard
 *
 * @author Patricio
 */
include '../dao/DAOUsuario.php';
session_start();
if (isset($_SESSION['usuario'])) {
    $usuario = unserialize($_SESSION['usuario']);
    if ($usuario['id_rol'] == 1) {
        $_SESSION = array();
        session_destroy();
        header('Location: ../index.php?message=Permisos insuficientes');
    }
} else {
    header('Location: ../index.php?message=Debe iniciar session');
}
$usuario = unserialize($_SESSION['usuario']);
$daoUsuario = new DAOUsuario();
$eventos = $daoUsuario->getInscriptions($usuario['id']);
$eventsAvailable = $daoUsuario->getEventsAvailable($usuario['id']);
$news= $daoUsuario->getNews();
//.*registro.*
if (isset($_GET['message'])) {
    echo $_GET['message'];
}
?>
<html>
    <head><meta http-equiv="Content-Type" content="text/html; charset=utf-8">
        <script src="../js/jquery-1.12.0.min.js"></script>
        <link rel="stylesheet" href="../js/jquery/jquery-ui.css">
        <script src="../js/jquery/jquery-ui.js"></script>
        <link rel="stylesheet" href="../css/style.css">
        <script>
            /*$("#openDialog").click(function() {
             $("#form_upload").dialog();
             });*/
            function getIdEvent(id_event) {
                $('input:hidden[name=idPago]').val(id_event);
                $("#form_upload").dialog();
            }

            $(function () {
                $('#payment').change(function () {
                    var f = this.files[0];
                    var extencion = f.name.split('.').pop();
                    if (extencion === 'pdf' || extencion === 'png' || extencion === 'jpg' || extencion === 'PDF' || extencion === 'PNG' || extencion === 'JPG') {
                        if (f.size > 5242880) {//|| f.fileSize > 5120
                            alert("Solo se permiten archivos menores a 5mb");
                            document.getElementById('payment').innerHTML = '';
                            $('#payment').val('');
                        }
                    } else {
                        alert('Solo se permiten los archivos con extencion jpg,png,pdf');
                        document.getElementById('payment').innerHTML = '';
                        $('#payment').val('');
                    }
                })
            });
        </script>
    </head>
    <body class="asistente">
        <div id="asistente-home">
            <div id="var_settings" class="var_settings">
                <div class="name"><p><?php echo $usuario['firstname'] . ' ' . $usuario['lastname'] . ' ' . $usuario['motherlastname'] . ' ' ?></p></div>
                <ul class="menu">
                    <li><a href="UpdateForm.php">Actualizar datos</a></li>
                    <li><a href="../filters/CloseSession.php">Salir</a></li>
                </ul>
            </div>
            <div id="news-asistente-main" class="news-asistente-main">
                   <?php
                   if(is_null($news)||!isset($news)){
echo '<div class="news-sistentente-danger">No hay noticias por el momento!</div>';
                   }else{
                       
                       for ($x=0;$x<count($news);$x++) {
            echo '<div class="news-asistente">';
            echo $news[$x]['news'];
            echo '</div>';
                       }
                   }
                   ?>
            </div>
        </div>

        <div class="events" id="events">
            <table >
                <th>Tipo de Evento</th><th>Evento</th><th>Descripcion</th><th>Ponente</th><th>Estatus</th><th>Comprobante</th><th>Diploma</th>
                <?php
                $encuesta = false;

                if (sizeof($eventos) < 1) {
                    echo "No se ha registrado a ningun evento";
                } else {
                    echo "<p class='enabled-events'>Estas insrito a los siguientes eventos:</p>";
                    for ($x = 0; $x < sizeof($eventos); $x++) {
                        echo "<tr>";
                        echo "<td>" . $eventos[$x]['event_type'] . "</td>";
                        echo "<td>" . $eventos[$x]['evento'] . "</td>";
                        echo "<td>" . $eventos[$x]['description'] . "</td>";
                        echo "<td>" . $eventos[$x]['speaker'] . "</td>";

                        echo "<td>" . $eventos[$x]['estatus'] . "</td>";
                        if ($eventos[$x]['enable_conferences'] == 1) {
                            echo "<td><button onclick=getIdEvent('" . $eventos[$x]['id'] . "') id='openDialog'>Subir</button></td>";
                        } else {
                            echo "<td><a href='" . $eventos[$x]['payment'] . "' target='_blank'>archivo</a></td>";
                        }
                        if ($eventos[$x]['status_diploma'] == 1) {
                            echo "<td><a href='GeneraDiploma.php?id_event=" . $eventos[$x]['id_event'] . "'>Descargar</a> </td>";
                            $encuesta = true;
                        } else {
                            echo "<td>No disponible</td>";
                        }
                        echo "</tr>";
                    }
                }
                ?>
            </table>
        </div>
        <div class="event_available">
            <p>Eventos disponibles, reigistrate:</p>
            <form action="InscripcionesServices.php" method="post">
                <table class="events_available">
                    <th>Tipo de Evento</th>
                    <th>Nombre</th>
                    <th>Descripcion</th>
                    <th>Ponente</th>
                    <th>Cupo disponible</th>
                    <th>Fecha de inicio</th>
                    <th>Inscribirse</th>
                    <?php
                    for ($x = 0; $x < sizeof($eventsAvailable); $x++) {
                        echo "<tr>";
                        echo "<td>" . $eventsAvailable[$x]['event_type'] . "</td>";
                        echo "<td>" . $eventsAvailable[$x]['name'] . "</td>";
                        echo "<td>" . $eventsAvailable[$x]['description'] . "</td>";
                        echo "<td>" . $eventsAvailable[$x]['speaker'] . "</td>";
                        echo "<td>" . $eventsAvailable[$x]['quota_available'] . "</td>";
                        echo "<td>" . $eventsAvailable[$x]['start_time'] . "</td>";
                        echo "<td><input type='checkbox' name='inscribir_" . $eventsAvailable[$x]['id'] . "' value='" . $eventsAvailable[$x]['id'] . "'</td>";
                        echo "</tr>";
                    }
                    ?>
                </table>
                <input type="submit" value="Registrarse a los seleccionados">
            </form>
        </div>
        <div id="form_upload" title="Subir Comprobate">
            <form action="Upload.php" method="post" enctype="multipart/form-data" id="uploadPayment">
                <input type="file" name="payment" id="payment" accept=".jpg,.png,.pdf">
                <input type="hidden" name="idPago">
                <input type="submit" value="subir" onclick="cancelSubmit()">
            </form>
        </div>
    <br><a href='https://www.agensys.com.mx'>Powered by <b>AgenSys</b></a><br>
    <div>
        <a href="https://www.facebook.com/agensysgc/"><img width="30" title="Siguenos en Facebook" src="../facebook.png"/></a>
        <a href="https://www.youtube.com/@agensysgc"><img width="30" title="Siguenos en YouTube" src="../youtube.png"/></a>
        <a href='https://www.agensys.com.mx'><img width="30" title="El pode de hacerlo posible" src="../favicon.jpg"/></a>
    </div>

        <?php
        /*if ($encuesta == true) {
            $encuesta_result = $daoUsuario->getStatusEncuesta($usuario['id']);
            if ($encuesta_result['total'] < 1) {
                echo "<div id='encuesta' title='Encuesta'>";
                echo "Su opini&oacute;n es importante para tratar de mejorar nuestro desempe&ntilde;o. La informaci&oacute;n aqui recopilada nos resultar&aacute; muy &uacute;til para conocer sus valoraciones y sugerencias. Por favor, califique su grado de satisfacci&oacute;n en los siguientes puntos, teniendo en cuenta que el 1 implica el m&iacute;nimo grado de satisfacci&oacute;n y 5 el m&aacute;ximo (marque la casilla) <b>MUCHAS GRACIAS</b>";
                echo "<form action='encuesta.php' method='post'>";
                echo "<table class='encuesta' border=1>";
                echo "<th></th><th>1</th><th>2</th><th>3</th><th>4</th><th>5</th>";
                $preguntas = $daoUsuario->getEncuesta();
                $grupo = NULL;
                //array_unique($preguntas['grupo']);
                for ($index = 0; $index < sizeof($preguntas); $index++) {
                    if ($grupo == NULL) {
                        $grupo = $preguntas[$index]['grupo'];
                        echo "<tr><td colspan='6' align='center'><b>" . $grupo . "</b></td></tr>";
                    } else {
                        if ($grupo != $preguntas[$index]['grupo']) {
                            $grupo = $preguntas[$index]['grupo'];
                            echo "<tr><td colspan='6' align='center'><b>" . $grupo . "</b></td></tr>";
                        }
                    }
                    echo "<tr>";
                    echo "<td>" . $preguntas[$index]['pregunta'] . "</td>";
                    if ($preguntas[$index]['pregunta_abierta'] == 0) {
                        for ($valor = 1; $valor < 6; $valor++) {
                            echo "<td><input type='radio' name=" . $preguntas[$index]['id_pregunta'] . " value='" . $valor . "'></td>";
                        }
                    } else {
                        echo "<td colspan='5'><input type='text' name='" . $preguntas[$index]['id_pregunta'] . "'></td>";
                    }
                    echo "</tr>";
                }
                echo "</table>";
                echo "<input type='hidden' name='id_usuario'value='" . $usuario['id'] . "'>";
                echo "<input type='submit' id='submitencuesta' value='Enviar y continuar'>";
                echo "</form>";
                echo "</div>";
                echo "<script>alert('Tu opinion es importante, te agredeceremos contestes la siguiente encuesta para que puedas seguir navegando')</script>";
            }
        }*/
        ?>
        <script>
            $(function () {
                $("#encuesta").dialog({closeOnEscape: false,
                    beforeClose: function (event, ui) {
                        return false;
                    },
                    dialogClass: "noclose",
                    minWidth: 1150});
            });
        </script>
        <script>
            $(document).ready(function () {
                $('#submitencuesta').click(function (event) {
                    valida = true;
                    for (i = 1; i < 22; i++) {
                        if ($('input[name="' + i + '"]:checked').val() == null) {
                            valida = false;
                        }
                    }
                    if (valida == false) {
                        alert("Por favor contesta todas las preguntas");
                        event.preventDefault();
                    }

                });
            });
        </script>
        <style>
            .ui-button {
                display: none !important;
            }
        </style>
    </body>
</html>