<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of UpdateServices
 *
 * @author pato
 */
include '../dao/DAOUsuario.php';

class UpdateServices {

    public function validaSession() {
        session_start();
        if (isset($_SESSION['usuario'])) {
            $usuario = unserialize($_SESSION['usuario']);
        } else {
            header('Location: ../index.php?message=Debe iniciar session');
        }
    }

    public function update($form) {
        $dao = new DAOUsuario();
        $usuario = unserialize($_SESSION['usuario']);
        //$form['id'] = $usuario['id'];
        $result = $dao->updateUsuario($form);
        if ($usuario['id_rol'] == 1) {
            header('Location: ../admin/Search.php');
        } else {
            if ($usuario['id_rol'] == 2) {
                $usuario = $dao->getUserByID($form['id']);
                $_SESSION['usuario'] = serialize($usuario);
                header('Location: Dashboard.php');
            }
        }
    }

}

$obj = new UpdateServices();
$obj->validaSession();
$obj->update($_POST);
