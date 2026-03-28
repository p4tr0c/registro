<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of Registro
 *
 * @author Patricio
 */
require '../dao/DAOUsuario.php';
require '../filters/Mail.php';

class Registro {

    private $dao;

    function __construct() {
        $this->dao = new DAOUsuario();
    }

    public function validaSession() {
        session_start();
        if (isset($_SESSION['usuario'])) {
            $usuario = unserialize($_SESSION['usuario']);
            if ($usuario['id_rol'] == 1) {
                $_SESSION = array();
                session_destroy();
                header('Location: ../index.php?message=Permisos insuficientes');
            }
        } else {
            header('Location: ../index.php?message=Debe iniciar session');
        }
    }

    public function createAsistene($form) {
       
        $result = $this->dao->createUsuario($form);
        if (is_null($result[1])) {
            Mail::sendMail($form['mail']);
            header('Location: ../index.php?message=REGISTRO EXITOSO, POR FAVOR INICIE SESSION');
        } else {
            if ($result[1] == 1062) {
                header('Location: Registro.php?message=NO SE PUDO EFECTUAR EL REGISTRO, EL MAIL YA SE ENCUENTRA REGISTRADO');
            } else {
                header('Location: Registro.php?message=NO SE PUDO EFECTUAR EL REGISTRO, INTENTELO NUEVAMENTE');
            }
        }
    }

    public function validaCaptcha() {
        session_start();
        include_once '../securimage/securimage.php';
        $securimage = new Securimage();
        if ($securimage->check($_POST['captcha_code']) == false) {
            header('Location: Registro.php?message=captcha incorrecta, intente nuevamente');
            die();
        }
    }

}

$obj = new Registro();
$obj->validaCaptcha();
$obj->createAsistene($_POST);
?>
