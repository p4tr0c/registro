<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of EventServices
 *
 * @author pato
 */
include '../dao/DAOEvent.php';

class EventServices {

    //put your code here
    public function validaSession() {
        session_start();
        if (isset($_SESSION['usuario'])) {
            $usuario = unserialize($_SESSION['usuario']);
            if ($usuario['id_rol'] == 2) {
                $_SESSION = array();
                session_destroy();
                header('Location: ../index.php?message=Permisos insuficientes');
            }
        } else {
            header('Location: ../index.php?message=Debe iniciar session');
        }
    }

    public function update($form) {
        $dao = new DAOEvent();
        $result=$dao->update($form);
        header("Location: Eventos.php");
    }

}

$obj = new EventServices();
$obj->validaSession();
$obj->update($_POST);
