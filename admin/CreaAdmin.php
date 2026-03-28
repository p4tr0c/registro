<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of CreaAdmin
 *
 * @author pato
 */
include '../dao/DAOUsuario.php';
include '../filters/Mail.php';
class CreaAdmin {

    private $dao;

    function __construct() {
        $this->dao = new DAOUsuario();
    }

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

    public function createAdmin($form) {
        $result = $this->dao->createAdmin($form);
        if (is_null($result[1])) {
            Mail::sendMail($form['mail']);
            header('Location: Dashboard.php');
        } else {
            if ($result[1] == 1062) {
                header('Location: Dashboard.php?message=NO SE PUDO EFECTUAR EL REGISTRO, EL MAIL YA SE ENCUENTRA REGISTRADO');
            } else {
                header('Location: Dashboard.php.php?message=NO SE PUDO EFECTUAR EL REGISTRO, INTENTELO NUEVAMENTE');
            }
        }
    }

}

$obj = new CreaAdmin();
$obj = new CreaAdmin();
$obj->createAdmin($_POST);
?>