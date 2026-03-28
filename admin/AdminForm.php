<?php
session_start();
if (isset($_SESSION['usuario'])) {
    $usuario = unserialize($_SESSION['usuario']);
    if ($usuario['id_rol'] == 2) {
        //header('Location: ../index.php?message=Permisos insuficientes');
    }
} else {
    header('Location: ../index.php?message=Debe iniciar session');
}
?>
<html>
    <head>
        <title>Registro</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <script src="../js/jquery-1.12.0.min.js"></script>
        <link rel="stylesheet" href="../js/jquery/jquery-ui.css">
        <link rel="stylesheet" href="../css/style.css">
        <script src="../js/jquery/jquery-ui.js"></script>
        <script>
            $(function() {
                $("#form_registro-asistente").dialog();
            });
            $(function() {
                $("#age").datepicker({
                    changeMonth: true,
                    changeYear: true,
                    yearRange: '1900:2020',
                    dateFormat: "yy-mm-dd"
                });
            });
            function validPassword() {
                $("#form_create").submit(function(e) {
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
        <div id="form_registro-asistente" class="form_registro-asistente" title="Registro">
            <form action="CreaAdmin.php" method="post" id="form_create">
                Mail:<input type="text" name="mail"><br>
                Contraseña:<input type="password" name="passwd" id="password"><br>
                Confirma tu Contraseña:<input type="password" name="passwd_confirmated" id="passwd_confirmated"><br>
                Nombre(s):<input type="text" name="firstname"><br>
                Apellido Paterno:<input type="text" name="lastname"><br>
                Apellido Materno:<input type="text" name="motherlastname"><br>
                Sexo:<select title="Sexo" name="gender">
                    <option value="FEMENINO">FEMENINO</option>
                    <option value="MASCULINO">MASCULINO</option>
                </select><br>  
                Fecha de Nacimiento:<input type="text" id="age" class="age" name="age"><br> 
                Estado:<select title="Estado" name="state">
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
                Ciudad:<input type="text" name="city"><br>
                Ocupación:<select title="Ocupacion" name="ocupation">
                    <option value="Estudiante">Estudiante</option>
                    <option value="Trabajador">Trabajador</option>
                </select><br>
                Organizacion/Escuela:<input type="text" name="organization"><br>
                Nivel de Estudios:<input type="text" name="study_level"><br>
                <input type="submit" value="Registrar" onsubmit="cancelSubmit()">
            </form>
    </body>
</html>