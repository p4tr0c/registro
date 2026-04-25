<?php

include '../dao/DAOEncuesta.php';

class encuesta {

    public function insert($datos) {
        $dao = new DAOEncuesta();
        $id_usuario = (int) $datos['id_usuario'];

        $respuestas = [];
        foreach ($datos as $key => $value) {
            if (ctype_digit((string) $key)) {
                $respuestas[(int) $key] = $value;
            }
        }

        if (!empty($respuestas)) {
            $dao->createRespuestas($id_usuario, $respuestas);
        }

        header('Location: Dashboard.php');
        exit;
    }
}

$obj = new encuesta();
$obj->insert($_POST);
