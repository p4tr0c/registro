<?php
session_start();
if (isset($_SESSION['usuario'])) {
    $usuario = unserialize($_SESSION['usuario']);
    if (isset($_GET['id'])) {
        include '../dao/DAOEvent.php';
        $idEvent = $_GET['id'];
        $dao = new DAOEvent();
        $evento = $dao->getEventById($idEvent)[0];
    } else {
        header('Location: Eventos.php');
    }
    if ($usuario['id_rol'] == 2) {
        $_SESSION = array();
        session_destroy();
        header('Location: ../index.php?message=Permisos insuficientes');
    }
} else {
    header('Location: ../index.php?message=Debe iniciar session');
}
?>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Update Evento</title>
        <script src="../js/jquery-1.12.0.min.js"></script>
        <link rel="stylesheet" href="../js/jquery/jquery-ui.css">
        <script src="../js/jquery/jquery-ui.js"></script>
        <script>
            $(function() {
                $("#form_event_update").dialog();
            });
        </script>
    </head>
    <body>       
        <div id="form_event_update" title="Update Event">
            <form action="EventServices.php" method="post" >
                <input type="hidden" name="id" value="<?php echo $evento['id']; ?>">
                Tipo de evento:<select  name="event_type">
                    <option value="<?php echo $evento['id_event_type']; ?>" selected="true"><?php echo $evento['event_type']; ?></option>
                    <option value="1">Conferencia</option>
                    <option value="2">Taller</option>
                </select><br>
                Nombre<input type="text" name="name" value="<?php echo $evento['name']; ?>" ><br>
                Descripcion:<input type="text" name="description" value="<?php echo $evento['description']; ?>" ><br>
                Ponente:<input type="text" name="speaker" value="<?php echo $evento['speaker']; ?>" ><br>
                Fecha inicio:<input type="text" name="start_time" id="star_date" value="<?php echo $evento['start_time']; ?>" ><br>
                Fecha fin:<input type="text" name="end_time" id="end_date" value="<?php echo $evento['end_time']; ?>" ><br>
                Capacidad:<input type="text" name="quota" value="<?php echo $evento['quota']; ?>" ><br>
                Capacidad disponible:<input type="text" name="quota_available" value="<?php echo $evento['quota_available']; ?>" ><br>
                Lugar:<input type="text" name="place" value="<?php echo $evento['place']; ?>" ><br>
                Estatus:<select  name="active">
                    <option value="<?php echo $evento['active'] ?>" selected="true"><?php echo $evento['active'] == 0 ? 'No Activo' : 'Activo'; ?> </option>
                    <option value="0">No Activo</option>
                    <option value="1">Activo</option>
                </select><br>
                <input type="submit" value="Actializar"><br>
            </form>
            <div class="message"><?php
                if (isset($_GET['message'])) {
                    echo $_GET['message'];
                }
                ?></div>
        </div>
    </body>
</html>

