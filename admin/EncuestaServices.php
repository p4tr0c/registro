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

$action = isset($_POST['action']) ? $_POST['action'] : '';

switch ($action) {

    case 'create':
        $form = [
            'pregunta'         => $_POST['pregunta'] ?? '',
            'pregunta_abierta' => (int) ($_POST['pregunta_abierta'] ?? 0),
        ];
        $result = $dao->createPregunta($form);
        if (isset($result[1]) && $result[1] !== null) {
            header('Location: GestionEncuesta.php?error=Error+al+crear+la+pregunta');
        } else {
            header('Location: GestionEncuesta.php?message=Pregunta+creada+correctamente');
        }
        break;

    case 'update':
        $form = [
            'id_pregunta'      => (int) ($_POST['id_pregunta'] ?? 0),
            'pregunta'         => $_POST['pregunta'] ?? '',
            'pregunta_abierta' => (int) ($_POST['pregunta_abierta'] ?? 0),
        ];
        $result = $dao->updatePregunta($form);
        if (isset($result[1]) && $result[1] !== null) {
            header('Location: GestionEncuesta.php?error=Error+al+actualizar+la+pregunta');
        } else {
            header('Location: GestionEncuesta.php?message=Pregunta+actualizada+correctamente');
        }
        break;

    case 'delete':
        $id_pregunta = (int) ($_POST['id_pregunta'] ?? 0);
        if ($id_pregunta <= 0) {
            header('Location: GestionEncuesta.php?error=ID+de+pregunta+invalido');
            break;
        }
        $result = $dao->deletePregunta($id_pregunta);
        if (isset($result[1]) && $result[1] !== null) {
            header('Location: GestionEncuesta.php?error=Error+al+eliminar+la+pregunta');
        } else {
            header('Location: GestionEncuesta.php?message=Pregunta+eliminada+correctamente');
        }
        break;

    default:
        header('Location: GestionEncuesta.php?error=Accion+no+reconocida');
        break;
}
exit;
