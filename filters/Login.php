<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of Login
 *
 * @author Patricio
 */
include '../dao/DAOUsuario.php';

class Login {

    public function validaUsuario($usuario, $password) {
        $dao = new DAOUsuario();
        $infoUsuario = $dao->validaUsuario($usuario, $password);
        if (!empty($infoUsuario)) {
            if ($infoUsuario['valid'] == true) {
                $usuario = $infoUsuario['usuario'];
                session_start();
                session_regenerate_id(true);
                $_SESSION['usuario'] = serialize($usuario);
                if ($usuario['id_rol'] == 1) {//admin
                    header('Location: ../admin/Dashboard.php');
                } else if ($usuario['id_rol'] == 2) {//asistente
                    header('Location: ../asistente/Dashboard.php');
                }
            } else {
                header('Location: ../index.php?message=usuario o contraseña invalidos');
            }
        }
    }

}

$obj = new Login();
$obj->validaUsuario($_POST['mail_login'], $_POST['password_login']);
?>