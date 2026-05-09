<?php
session_start();
if (isset($_SESSION['usuario'])) {
    $usuario = unserialize($_SESSION['usuario']);
} else {
    header('Location: ../index.php?message=Debe iniciar session');
}
$usuario = unserialize($_SESSION['usuario']);
$usuarioLogin = unserialize($_SESSION['usuario']);
$idUsuario = 0;
if ($usuario['id_rol'] == 1) {
    include '../dao/DAOUsuario.php';
    $idUsuario = intval($_GET['asistente'] ?? 0);
    if ($idUsuario <= 0) {
        header('Location: ../admin/Search.php');
        exit;
    }
    $dao = new DAOUsuario();
    $usuario = $dao->getUserByID($idUsuario);
    if (empty($usuario)) {
        header('Location: ../admin/Search.php');
        exit;
    }
} else if ($usuario['id_rol'] == 2) {
    $idUsuario = $usuario['id'];
}
?>
<html>
    <head>
        <title>Update asistente</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <script src="../js/jquery-1.12.0.min.js"></script>
        <link rel="stylesheet" href="../js/jquery/jquery-ui.css">
        <link rel="stylesheet" href="../css/style.css">
        <script src="../js/jquery/jquery-ui.js"></script>
        <script>
            var changePassActive=false;
            $(function() {
                $('#password').hide();
            });
            $(function() {
                $("#update_asistente").dialog();
            });
            $(function() {
                $("#age").datepicker({
                    changeMonth: true,
                    changeYear: true,
                    yearRange: '1900:2020',
                    dateFormat: "yy-mm-dd"
                });

            });
            $(function() {
                $('input[type=checkbox]').on("click", function() {
                    if ($("#changePassword").is(':checked')) {
                        $('#password').show();
                        changePassActive=true;
                    } else {
                        $('#password').hide();
                    }
                });

            });
        </script>

        <script>
            $(document).ready(function() {
                $('#submit').click(function(event) {
                    var regex = /[^a-zA-ZáéíóúÁÉÍÓÚñÑ\s\-\/]/;
                    var pass = $('#passwd').val();
                    var pass_confir = $('#passwd_confirmated').val();
                    if ((changePassActive==true)&&(pass !== pass_confir)) {
                        alert("La contraseña no coincide con la confirmacion");
                        event.preventDefault();
                    }

                    if ($('#firstname').val().length < 1 || $('#lastname').val().length < 1 || $('#motherlastname').val().length < 1) {
                        alert('Los campo nombre y apellidos no pueden ser vacios, Este nombre aparecera en tu diploma');
                        event.preventDefault();
                    } else {
                        if (regex.test($('#firstname').val()) || regex.test($('#lastname').val()) || regex.test($('#motherlastname').val())) {
                            alert('El valor de los campo nombre y apellido solo deven ser letras, recuerda que este nombre aparecera en tu diploma');
                            event.preventDefault();
                        }
                    }

                    if ($('#age').val().length < 1) {
                        alert('No has seleccionado tu edad');
                        event.preventDefault();
                    }

                    regex = /[^a-zA-Z0-9ñÑ\.\s\-\/]/;
                    if ($('#city').val().length > 0) {
                        if (regex.test($('#city').val())) {
                            alert('El campo ciudad es incorrecto,inserte caracteres validos');
                            event.preventDefault();
                        }
                    }
                    if ($('#organization').val().length > 0 || $('#study_level').val().length > 0) {
                        if (regex.test($('#organization').val()) || regex.test($('#study_level').val())) {
                            alert('El valor de los campos organizacion y nivel de estudios solo deven ser letras o numeros');
                            event.preventDefault();
                        }
                    }

                });
            });
        </script>
    </head>
    <body>
        <?php
        if ($usuarioLogin['id_rol'] == 1) {
            echo "<p><a href='../admin/Search.php'>Regresar</a></p>";
        } else {
            echo "<p><a href='Dashboard.php'>Regresar</a></p>";
        }
        ?>



        <div id="update_asistente" class="update_asistente" title="Actualizar datos">
            <form action="UpdateServices.php" method="post" id="form_update">
                <input type="hidden" name="id" value="<?php echo intval($usuario['id'])?>">
                Mail:<input type="text" name="mail" readonly="true" value="<?php echo htmlspecialchars($usuario['mail'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"><br>
                Cambiar contraseña<input type="checkbox" name="changePassword" id="changePassword" >
                <div id="password">
                    Contraseña:<input type="password" name="passwd" id="passwd" ><br>
                    Confirma tu Contraseña:<input type="password" id="passwd_confirmated" name="passwd_confirmated" ><br>
                </div>
                Nombre(s):<input type="text" name="firstname" value="<?php echo htmlspecialchars($usuario['firstname'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" id="firstname"><br>
                Apellido Paterno:<input type="text" name="lastname" value="<?php echo htmlspecialchars($usuario['lastname'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" id="lastname"><br>
                Apellido Materno:<input type="text" name="motherlastname" value="<?php echo htmlspecialchars($usuario['motherlastname'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" id="motherlastname"><br>
                Sexo:<select title="Sexo" name="gender">
                    <option selected="true" value="<?php echo htmlspecialchars($usuario['gender'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($usuario['gender'] ?? '', ENT_QUOTES, 'UTF-8'); ?></option>
                    <option value="FEMENINO">FEMENINO</option>
                    <option value="MASCULINO">MASCULINO</option>
                </select><br>  
                Fecha de Nacimiento:<input type="text" id="age" class="age" name="age" value="<?php echo htmlspecialchars($usuario['age'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"><br>
                Estado:<select title="Estado" name="state">
                    <option selected="true" value="<?php echo htmlspecialchars($usuario['state'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($usuario['state'] ?? '', ENT_QUOTES, 'UTF-8'); ?></option>
                    <option value="Aguascalientes">Aguascalientes</option>
                    <option value="Baja California">Baja California</option>
                    <option value="Baja California Sur">Baja California Sur</option>
                    <option value="Campeche">Campeche</option>
                    <option value="Chiapas">Chiapas</option>
                    <option value="Chihuahua">Chihuahua</option>
                    <option value="Coahuila">Coahuila</option>
                    <option value="Colima">Colima</option>
                    <option value="Ciudad de Mexico">Ciudad de México</option>
                    <option value="Durango">Durango</option>
                    <option value="Estado de Mexico">Estado de México</option>
                    <option value="Guanajuato">Guanajuato</option>
                    <option value="Guerrero">Guerrero</option>
                    <option value="Hidalgo">Hidalgo</option>
                    <option value="Jalisco">Jalisco</option>
                    <option value="Michoacan">Michoacán</option>
                    <option value="Morelos">Morelos</option>
                    <option value="Nayarit">Nayarit</option>
                    <option value="Nuevo Leon">Nuevo León</option>
                    <option value="Oaxaca">Oaxaca</option>
                    <option value="Puebla">Puebla</option>
                    <option value="Queretaro">Querétaro</option>
                    <option value="Quintana Roo">Quintana Roo</option>
                    <option value="San Luis Potosi">San Luis Potosí</option>
                    <option value="Sinaloa">Sinaloa</option>
                    <option value="Sonora">Sonora</option>
                    <option value="Tabasco">Tabasco</option>
                    <option value="Tamaulipas">Tamaulipas</option>
                    <option value="Tlaxcala">Tlaxcala</option>
                    <option value="Veracruz">Veracruz</option>
                    <option value="Yucatan">Yucatán</option>
                    <option value="Zacatecas">Zacatecas</option>
                </select><br>
                Ciudad:<input type="text" name="city" value="<?php echo htmlspecialchars($usuario['city'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" id="city"><br>
                Ocupación:<select title="Ocupacion" name="ocupation">
                    <option selected="true" value="<?php echo htmlspecialchars($usuario['ocupation'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($usuario['ocupation'] ?? '', ENT_QUOTES, 'UTF-8'); ?></option>
                    <option value="Estudiante">Estudiante</option>
                    <option value="Trabajador">Trabajador</option>
                </select><br>
                Organizacion/Escuela:<input type="text" name="organization" value="<?php echo htmlspecialchars($usuario['organization'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" id="organization"><br>
                Nivel de Estudios:<input type="text" name="study_level" value="<?php echo htmlspecialchars($usuario['study_level'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" id="study_level"><br>
                <input type="submit" value="Actualizar" id="submit">
            </form>
            <div class="message"><?php
                if (isset($_GET['message'])) {
                    echo htmlspecialchars($_GET['message'], ENT_QUOTES, 'UTF-8');
                }
                ?></div>
        </div>
    </body>
</html>