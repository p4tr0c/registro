<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of AsistenciaServices
 *
 * @author Patricio
 */
class AsistenciaServices {

    public function validaSession() {
        session_start();
        if (!isset($_SESSION['usuario'])) {
            header('Location: ../index.php?message=Debe iniciar session');
        } else {
            $usuario = unserialize($_SESSION['usuario']);
            if ($usuario['id_rol'] == 2) {
                $_SESSION = array();
                session_destroy();
                header('Location: ../index.php?message=Permisos insuficientes');
            }
        }
    }

    public function inscribir($ids) {
        include '../dao/ConnectionManager.php';
        $dao = ConnectionManager::getInstance();
        $connection = $dao->getConnection();
        $connection->beginTransaction();
        $sql = "update rs_user_confirmed set enable_conferences=4 where id=:id";
        $stm = $connection->prepare($sql);
        foreach ($ids as $key => $value) {
            $param = array(':id' => $value);
            $stm->execute($param);
        }
        $connection->commit();
        $result = $stm->fetchAll(PDO::FETCH_ASSOC);
        $dao->closeConnection();
        return $result;
    }
        public function borra($id) {
        include '../dao/ConnectionManager.php';
        $dao = ConnectionManager::getInstance();
        $connection = $dao->getConnection();
        $connection->beginTransaction();
        $sql = "delete from rs_user_confirmed where id=:id";
        $stm = $connection->prepare($sql);
        $param = array(':id' => $id);
        $stm->execute($param);
        $connection->commit();
        $result = $stm->fetchAll(PDO::FETCH_ASSOC);
        $dao->closeConnection();
        return $result;
    }

}

$asistencia = new AsistenciaServices();
$asistencia->validaSession();
if (isset($_GET['action'])) {
    if ($_GET['action'] == 'borra') {
        $asistencia->borra($_GET['id_user_confirmed']);
        header('Location: Search.php');
    }
}
$asistencia->inscribir($_POST);
header('Location: Search.php');
?>