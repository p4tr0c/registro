<?php
/**
 * Description of Dashboard
 *
 * @author Patricio
 */
include '../dao/DAOUsuario.php';
include '../dao/DAOEncuesta.php';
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
$daoEncuesta = new DAOEncuesta();
$eventos = $daoUsuario->getInscriptions($usuario['id']);
$eventsAvailable = $daoUsuario->getEventsAvailable($usuario['id']);
$news = $daoUsuario->getNews();
$encuestaCompletada = intval($daoEncuesta->getStatusEncuesta($usuario['id'])['total']) > 0;
$hayPreguntas = count($daoEncuesta->getAllPreguntas()) > 0;
//.*registro.*
if (isset($_GET['message'])) {
    echo htmlspecialchars($_GET['message'], ENT_QUOTES, 'UTF-8');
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
                <div class="name"><p><?php echo htmlspecialchars($usuario['firstname'] . ' ' . $usuario['lastname'] . ' ' . $usuario['motherlastname'], ENT_QUOTES, 'UTF-8'); ?></p></div>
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
            echo htmlspecialchars($news[$x]['news'], ENT_QUOTES, 'UTF-8');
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
                        echo "<td>" . htmlspecialchars($eventos[$x]['event_type'], ENT_QUOTES, 'UTF-8') . "</td>";
                        echo "<td>" . htmlspecialchars($eventos[$x]['evento'], ENT_QUOTES, 'UTF-8') . "</td>";
                        echo "<td>" . htmlspecialchars($eventos[$x]['description'], ENT_QUOTES, 'UTF-8') . "</td>";
                        echo "<td>" . htmlspecialchars($eventos[$x]['speaker'], ENT_QUOTES, 'UTF-8') . "</td>";
                        echo "<td>" . htmlspecialchars($eventos[$x]['estatus'], ENT_QUOTES, 'UTF-8') . "</td>";
                        if ($eventos[$x]['enable_conferences'] == 1) {
                            echo "<td><button onclick=\"getIdEvent('" . intval($eventos[$x]['id']) . "')\" id='openDialog'>Subir</button></td>";
                        } else {
                            echo "<td><a href='" . htmlspecialchars($eventos[$x]['payment'], ENT_QUOTES, 'UTF-8') . "' target='_blank'>archivo</a></td>";
                        }
                        if ($eventos[$x]['status_diploma'] == 1) {
                            $encuesta = true;
                            if (!$hayPreguntas || $encuestaCompletada) {
                                echo "<td><a href='GeneraDiploma.php?id_event=" . intval($eventos[$x]['id_event']) . "'>Descargar</a></td>";
                            } else {
                                echo "<td><em>Contesta la encuesta primero</em></td>";
                            }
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
                        echo "<td>" . htmlspecialchars($eventsAvailable[$x]['event_type'], ENT_QUOTES, 'UTF-8') . "</td>";
                        echo "<td>" . htmlspecialchars($eventsAvailable[$x]['name'], ENT_QUOTES, 'UTF-8') . "</td>";
                        echo "<td>" . htmlspecialchars($eventsAvailable[$x]['description'], ENT_QUOTES, 'UTF-8') . "</td>";
                        echo "<td>" . htmlspecialchars($eventsAvailable[$x]['speaker'], ENT_QUOTES, 'UTF-8') . "</td>";
                        echo "<td>" . intval($eventsAvailable[$x]['quota_available']) . "</td>";
                        echo "<td>" . htmlspecialchars($eventsAvailable[$x]['start_time'], ENT_QUOTES, 'UTF-8') . "</td>";
                        echo "<td><input type='checkbox' name='inscribir_" . intval($eventsAvailable[$x]['id']) . "' value='" . intval($eventsAvailable[$x]['id']) . "'</td>";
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
        if ($encuesta && $hayPreguntas && !$encuestaCompletada) {
            $preguntas = $daoEncuesta->getEncuesta();
            $idsCerradas = array_values(array_map(
                fn($p) => (int) $p['id_pregunta'],
                array_filter($preguntas, fn($p) => $p['pregunta_abierta'] == 0)
            ));
            echo "<div id='encuesta' title='Encuesta'>";
            echo "<p>Su opini&oacute;n es importante para mejorar nuestro desempe&ntilde;o. Por favor califique del 1 (m&iacute;nimo) al 5 (m&aacute;ximo). <b>MUCHAS GRACIAS</b></p>";
            echo "<form action='encuesta.php' method='post'>";
            echo "<table class='encuesta' border='1'>";
            echo "<tr><th></th><th>1</th><th>2</th><th>3</th><th>4</th><th>5</th></tr>";
            $grupo = null;
            for ($index = 0; $index < count($preguntas); $index++) {
                if ($grupo !== $preguntas[$index]['grupo']) {
                    $grupo = $preguntas[$index]['grupo'];
                    echo "<tr><td colspan='6' align='center'><b>" . htmlspecialchars($grupo, ENT_QUOTES, 'UTF-8') . "</b></td></tr>";
                }
                echo "<tr>";
                echo "<td>" . htmlspecialchars($preguntas[$index]['pregunta'], ENT_QUOTES, 'UTF-8') . "</td>";
                if ($preguntas[$index]['pregunta_abierta'] == 0) {
                    for ($valor = 1; $valor <= 5; $valor++) {
                        echo "<td><input type='radio' name='" . intval($preguntas[$index]['id_pregunta']) . "' value='" . $valor . "' required></td>";
                    }
                } else {
                    echo "<td colspan='5'><input type='text' name='" . intval($preguntas[$index]['id_pregunta']) . "' style='width:100%'></td>";
                }
                echo "</tr>";
            }
            echo "</table>";
            echo "<input type='hidden' name='id_usuario' value='" . intval($usuario['id']) . "'>";
            echo "<br><input type='submit' id='submitencuesta' value='Enviar y descargar diploma'>";
            echo "</form>";
            echo "</div>";
            echo "<script>var idsCerradas = " . json_encode($idsCerradas) . ";</script>";
            echo "<script>alert('Para descargar tu diploma es necesario que contestes la siguiente encuesta. ¡Muchas gracias!')</script>";
        }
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
                    if (typeof idsCerradas === 'undefined') return;
                    var valida = true;
                    for (var i = 0; i < idsCerradas.length; i++) {
                        if ($('input[name="' + idsCerradas[i] + '"]:checked').val() == null) {
                            valida = false;
                            break;
                        }
                    }
                    if (!valida) {
                        alert("Por favor contesta todas las preguntas de calificación");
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