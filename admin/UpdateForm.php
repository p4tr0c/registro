<?php
session_start();
if (isset($_SESSION['usuario'])) {
    $usuario = unserialize($_SESSION['usuario']);
} else {
    header('Location: ../index.php?message=Debe iniciar session');
}
$usuario = unserialize($_SESSION['usuario']);
if ($usuario['id_rol'] == 2) {
    $_SESSION = array();
    session_destroy();
    header('Location: ../index.php?message=Permisos insuficientes');
}
?>
<html>
    <head>
        <title>Update Admin</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <script src="../js/jquery-1.12.0.min.js"></script>
        <link rel="stylesheet" href="../js/jquery/jquery-ui.css">
        <link rel="stylesheet" href="../css/style.css">
        <script src="../js/jquery/jquery-ui.js"></script>
        <script>
            $(function () {
                $('#passwd').hide();
            });
            $(function () {
                $("#update_asistente").dialog();
            });
            $(function () {
                $("#age").datepicker({
                    changeMonth: true,
                    changeYear: true,
                    yearRange: '1900:2020',
                    dateFormat: "yy-mm-dd"
                });

            });
            $(function () {
                $('input[type=checkbox]').on("click", function () {
                    if ($("#changePassword").is(':checked')) {
                        $('#passwd').show();
                    } else {
                        $('#passwd').hide();
                    }
                });

            });
            function validPassword() {
                $("#form_update").submit(function (e) {
                    $pass = $('#password').val();
                    $pass_confir = $('#passwd_confirmated').val();
                    if ($pass !== $pass_confir) {
                        alert("La contraseña no coincide con la confirmacion");
                        return false;
                    }
//e.preventDefault();

                });
            }
        </script>
    </head>
    <body>
        <p><a href="Dashboard.php">Regresar</a></p>
        <div id="update_asistente" class="update_asistente" title="Actualizar datos">
            <form action="UpdateServices.php" method="post" id="form_update">
                Mail:<input type="text" name="mail" readonly="true" value=<?php echo $usuario['mail']; ?>><br>
                Cambiar contraseña<input type="checkbox" name="changePassword" id="changePassword" >
                <div id="passwd">
                    Contraseña:<input type="password" name="passwd" id="password" ><br>
                    Confirma tu Contraseña:<input type="password" id="passwd_confirmated" name="passwd_confirmated" ><br>
                </div>
                Nombre(s):<input type="text" name="firstname" value=<?php echo $usuario['firstname']; ?>><br>
                Apellido Paterno:<input type="text" name="lastname" value=<?php echo $usuario['lastname']; ?>><br>
                Apellido Materno:<input type="text" name="motherlastname" value=<?php echo $usuario['motherlastname']; ?>><br>
                Sexo:<select title="Sexo" name="gender">
                    <option selected="true" value=<?php echo $usuario['gender']; ?>><?php echo $usuario['gender']; ?></option>
                    <option value="FEMENINO">FEMENINO</option>
                    <option value="MASCULINO">MASCULINO</option>
                </select><br>  
                Fecha de Nacimiento:<input type="text" id="age" class="age" name="age" value=<?php echo $usuario['age']; ?>><br> 
                Estado:<select title="Estado" name="state">
                    <option selected="true" value=<?php echo $usuario['state']; ?>><?php echo $usuario['state']; ?></option>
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
                Ciudad:<input type="text" name="city" value=<?php echo $usuario['city']; ?>><br>
                Ocupación:<select title="Ocupacion" name="ocupation">
                    <option selected="true" value=<?php echo $usuario['ocupation']; ?>><?php echo $usuario['ocupation']; ?></option>
                    <option value="Estudiante">Estudiante</option>
                    <option value="Trabajador">Trabajador</option>
                </select><br>
                Organizacion/Escuela:<input type="text" name="organization" value=<?php echo $usuario['organization']; ?>><br>
                Nivel de Estudios:<input type="text" name="study_level" value=<?php echo $usuario['organization']; ?>><br>
                <input type="submit" value="Actualizar" onclick="validPassword()">
            </form>
            <div class="message"><?php
                if (isset($_GET['message'])) {
                    echo $_GET['message'];
                }
                ?></div>
        </div>
    </body>
</html>