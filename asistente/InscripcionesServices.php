<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of InscripcionesServices
 *
 * @author Patricio
 */
class InscripcionesServices {

    public function validaSession() {
        session_start();
        if (!isset($_SESSION['usuario'])) {
            header('Location: ../index.php?message=Debe iniciar session');
        }
    }

    public function inscriptions($idsEvents) {
        if (isset($idsEvents)) {
            if (sizeof($idsEvents)) {
                $user = unserialize($_SESSION['usuario']);
                include '../dao/DAOUsuario.php';
                $dao = new DAOUsuario();
                $dao->inscriptionToAvent($idsEvents, $user['id']);
                header('Location: Dashboard.php');
            } else {
                header('Location: Dashboard.php');
            }
        } else {
            header('Location: Dashboard.php');
        }
    }

    private function scape($value) {
        $cleanValue = strip_tags($value);
        return $cleanValue;
    }

}

$obj = new InscripcionesServices();
$obj->validaSession();
$obj->inscriptions($_POST);
