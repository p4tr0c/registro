<?php
include '../dao/DAOUsuario.php';
$dao = new DAOUsuario();
$resultado = $dao->getStatusRegistrer();
$statusRegistro = isset($resultado['status']) ? (int) $resultado['status'] : 0;
if ($statusRegistro !== 1) {
    header("Location: ../index.php?message=El registro se encuentra cerrado");
    exit;
}
?>
<!DOCTYPE html>
<html>
    <head><meta http-equiv="Content-Type" content="text/html; charset=utf-8">
        <title>Registro</title>
        
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <script src="../js/jquery-1.12.0.min.js"></script>
        <link rel="stylesheet" href="../js/jquery/jquery-ui.css">
        <link rel="stylesheet" href="../css/style.css">
        <script src="../js/jquery/jquery-ui.js"></script>
        <script>
            $(function () {
                $("#form_registro-asistente").dialog();
            });
            $(function () {
                $("#age").datepicker({
                    changeMonth: true,
                    changeYear: true,
                    yearRange: '1900:2010',
                    dateFormat: "yy-mm-dd"
                });
            });
            function validPassword() {
                $("#form_create").submit(function (e) {
                    $pass = $('#password').val();
                    $pass_confir = $('#passwd_confirmated').val();
                    if ($pass !== $pass_confir) {
                        alert("La contraseña no coincide con la confirmacion");
                        return false;
                    }
                    //e.preventDefault();

                });
            }
            function validateEmail(emailField) {
                var reg = /^([A-Za-z0-9_\-\.])+\@([A-Za-z0-9_\-\.])+\.([A-Za-z]{2,4})$/;
                if (reg.test(emailField.value) === false) {
                    alert('Email invalido');
                    emailField.value = ''
                    return false;
                }
                return true;
            }
        </script>
        <script>
            $(document).ready(function () {
                $('#submit').click(function (event) {
                    var regex = /[^a-zA-ZáéíóúÁÉÍÓÚñ\s\-\/]/;
                    data = $('#passwd').val();
                    var lenPass = data.length;
                    if (lenPass < 1) {
                        alert("La contraseña no puede estar vacia");
                        event.preventDefault();
                    }

                    if ($('#passwd').val() != $('#passwd_confirmated').val()) {
                        alert("Las contraseñas no concuerdan");
                        event.preventDefault();
                    }
                    if ($('#firstname').val().length < 1 || $('#lastname').val().length < 1 || $('#motherlastname').val().length < 1) {
                        alert('Los campo nombre y apellidos no pueden ser vacios, Este nombre aparecera en tu diploma');
                        event.preventDefault();
                    } else {
                        if (regex.test($('#firstname').val()) || regex.test($('#lastname').val()) || regex.test($('#motherlastname').val())) {
                            alert('El valor de los campo nombre y apellido solo deven ser letras, recuerda que este nombre aparecera en tu diploma');
                            event.preventDefault();
                        } else {
                            document.getElementById('firstname').value=$('#firstname').val().replace("ñ", "\u00f1");
                            document.getElementById('firstname').value=$('#firstname').val().replace("Ñ", "\u00f1");

                            document.getElementById('lastname').value=$('#lastname').val().replace("ñ", "\u00f1");
                            document.getElementById('lastname').value=$('#lastname').val().replace("Ñ", "\u00f1");
                            document.getElementById('motherlastname').value=$('#motherlastname').val().replace("ñ", "\u00f1");
                            document.getElementById('motherlastname').value=$('#motherlastname').val().replace("Ñ", "\u00f1");
                        }
                    }

                    if ($('#age').val().length < 1) {
                        alert('No has seleccionado tu edad');
                        event.preventDefault();
                    }
                    regex = /[^a-zA-Z0-9\s\-\/]/;
                    if ($('#city').val().length > 0) {
                        if (regex.test($('#city').val())) {
                            alert('El campo ciudad es incorrcto');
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
        <script>
            function validateFields() {
                var regexExp = document.getElementById('firstname').value;
                if (/[^a-zA-Z0-9\-\/]/.test(regexExp)) {
                    alert('Informacion no valida');
                    return false;
                }

                return true;
            }
        </script>
    </head>
    <body>
        <div id="form_registro-asistente" class="form_registro-asistente" title="Registro">
            <form action="CreaUsuario.php" method="post" id="form_create">
                Mail:<input type="text" name="mail" onblur="validateEmail(this)"><br>
                Contraseña:<input type="password" name="passwd" id="passwd"><br>
                Confirma tu Contraseña:<input type="password" name="passwd_confirmated" id="passwd_confirmated"><br>
                Nombre(s):<input type="text" name="firstname" id="firstname"><br>
                Apellido Paterno:<input type="text" name="lastname" id="lastname"><br>
                Apellido Materno:<input type="text" name="motherlastname" id="motherlastname"><br>
                Sexo:<select title="Sexo" name="gender">
                    <option value="FEMENINO">FEMENINO</option>
                    <option value="MASCULINO">MASCULINO</option>
                </select><br>  
                Fecha de Nacimiento:<input type="text" id="age" class="age" name="age" readonly='true'> <br> 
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
                Ciudad:<input type="text" name="city" id="city"><br>
                Ocupación:<select title="Ocupacion" name="ocupation">
                    <option value="Estudiante">Estudiante</option>
                    <option value="Trabajador">Trabajador</option>
                </select><br>
                Organizacion/Escuela:<input type="text" name="organization" id="organization"><br>
                Nivel de Estudios:<input type="text" name="study_level" id="study_level"><br>
                <!--<img id="captcha" src="../securimage/securimage_show.php" alt="CAPTCHA Image" /><br>
                <input type="text" name="captcha_code" size="10" maxlength="6" />
                <a href="#" onclick="document.getElementById('captcha').src = '../securimage/securimage_show.php?' + Math.random();
                        return false">[ Different Image ]</a><br>-->
                <input type="submit" value="Registrar" id="submit">
            </form>

            <div class="message"><?php
                if (isset($_GET['message'])) {
                    echo htmlspecialchars($_GET['message'], ENT_QUOTES, 'UTF-8');
                }
                ?></div>
        </div>
    </body>
</html>