<!DOCTYPE html>
<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: ../index.php?message=Debe iniciar session');
    exit;
}
$usuario = unserialize($_SESSION['usuario']);
if ($usuario['id_rol'] != 1) {
    $_SESSION = array();
    session_destroy();
    header('Location: ../index.php?message=Permisos insuficientes');
    exit;
}

include '../dao/DAOEncuesta.php';
$dao = new DAOEncuesta();
$preguntas = $dao->getAllPreguntas();

// Carga pregunta en edición si se recibe ?action=edit&id=X
$editando = null;
if (isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['id'])) {
    $editando = $dao->getPreguntaById((int) $_GET['id']);
}
?>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Gestión de Encuesta</title>
        <link rel="stylesheet" href="../css/style.css">
    </head>
    <body>
        <p><a href="Dashboard.php">&#8592; Regresar al Dashboard</a></p>

        <h2>Gestión de Encuesta</h2>

        <?php if (isset($_GET['message'])): ?>
            <p style="color:green;"><?php echo htmlspecialchars($_GET['message'], ENT_QUOTES, 'UTF-8'); ?></p>
        <?php endif; ?>
        <?php if (isset($_GET['error'])): ?>
            <p style="color:red;"><?php echo htmlspecialchars($_GET['error'], ENT_QUOTES, 'UTF-8'); ?></p>
        <?php endif; ?>

        <!-- Descarga CSV de resultados -->
        <div style="margin-bottom:16px;">
            <a href="Encuesta.php" style="font-weight:bold;">&#11015; Descargar resultado de encuesta (CSV)</a>
        </div>

        <!-- Formulario agregar / editar pregunta -->
        <div class="active-event">
            <h3><?php echo $editando ? 'Editar Pregunta' : 'Nueva Pregunta'; ?></h3>
            <form action="EncuestaServices.php" method="post">
                <input type="hidden" name="action"
                       value="<?php echo $editando ? 'update' : 'create'; ?>">
                <?php if ($editando): ?>
                    <input type="hidden" name="id_pregunta"
                           value="<?php echo (int) $editando['id_pregunta']; ?>">
                <?php endif; ?>

                Pregunta:
                <input type="text" name="pregunta" maxlength="500"
                       style="width:400px;"
                       value="<?php echo $editando ? htmlspecialchars($editando['pregunta'], ENT_QUOTES, 'UTF-8') : ''; ?>"
                       required><br><br>

                Tipo:
                <select name="pregunta_abierta">
                    <option value="0" <?php echo ($editando && $editando['pregunta_abierta'] == 0) ? 'selected' : (!$editando ? 'selected' : ''); ?>>
                        Cerrada (calificación 1-5)
                    </option>
                    <option value="1" <?php echo ($editando && $editando['pregunta_abierta'] == 1) ? 'selected' : ''; ?>>
                        Abierta (texto libre)
                    </option>
                </select><br><br>

                <input type="submit" value="<?php echo $editando ? 'Actualizar' : 'Agregar'; ?>">
                <?php if ($editando): ?>
                    &nbsp;<a href="GestionEncuesta.php">Cancelar</a>
                <?php endif; ?>
            </form>
        </div>

        <!-- Tabla de preguntas -->
        <div class="active-event" style="margin-top:20px;">
            <h3>Preguntas registradas</h3>
            <table class="tablePaid" border="1">
                <tr class="header">
                    <th>#</th>
                    <th>Pregunta</th>
                    <th>Tipo</th>
                    <th>Acciones</th>
                </tr>
                <?php foreach ($preguntas as $p): ?>
                <tr>
                    <td><?php echo (int) $p['id_pregunta']; ?></td>
                    <td><?php echo htmlspecialchars($p['pregunta'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo $p['pregunta_abierta'] ? 'Abierta' : 'Cerrada'; ?></td>
                    <td>
                        <a href="GestionEncuesta.php?action=edit&amp;id=<?php echo (int) $p['id_pregunta']; ?>">Editar</a>
                        &nbsp;|&nbsp;
                        <form action="EncuestaServices.php" method="post"
                              style="display:inline;"
                              onsubmit="return confirm('¿Eliminar esta pregunta y todas sus respuestas?');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id_pregunta"
                                   value="<?php echo (int) $p['id_pregunta']; ?>">
                            <input type="submit" value="Eliminar">
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($preguntas)): ?>
                <tr><td colspan="4">No hay preguntas registradas.</td></tr>
                <?php endif; ?>
            </table>
        </div>
    </body>
</html>
