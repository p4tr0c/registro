<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of ApruebaPagos
 *
 * @author pato
 */
include '../dao/DAOPagos.php';

class ApruebaPagos {

    private $dao;

    function __construct() {
        $this->dao = new DAOPagos();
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

    public function aprueba($arrayPagos) {
        $this->dao->apruebaPagos($arrayPagos);
        $this->dao->sendMail($arrayPagos);
        header('Location: Dashboard.php');
    }
    public function changeRegister($data) {
        $this->dao->changeStatusRegister($data);
        header('Location: Dashboard.php');
    }

}

$pagos = new ApruebaPagos();
$pagos->validaSession();
if (isset($_POST['action'])) {
    if ($_POST['action'] == 'estatus_registro') {
        $pagos->changeRegister($_POST);
    }
}
$pagos->aprueba($_POST);
?>