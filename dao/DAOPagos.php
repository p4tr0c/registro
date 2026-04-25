<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of DAOPagos
 *
 * @author pato
 */
include_once 'ConnectionManager.php';

class DAOPagos {

    private $dao;

    function __construct() {
        $this->dao = ConnectionManager::getInstance();
    }

    public function apruebaPagos($arrayPagos) {
        try {
            $placeholders = array();
            $params = array();
            $i = 0;
            foreach ($arrayPagos as $key => $value) {
                $id = intval($value);
                if ($id > 0) {
                    $placeholders[] = ':id' . $i;
                    $params[':id' . $i] = $id;
                    $i++;
                }
            }
            if (empty($placeholders)) {
                return array(1 => -1);
            }
            $connection = $this->dao->getConnection();
            $connection->beginTransaction();
            $sql = "update rs_user_confirmed set enable_conferences=3,approved_time=now() where id in (" . implode(',', $placeholders) . ")";
            $stm = $connection->prepare($sql);
            $stm->execute($params);
            $connection->commit();
            $infoResul = $stm->errorInfo();
            $this->dao->closeConnection();
            return $infoResul;
        } catch (Exception $e) {
            echo "POR FAVOR INTENTE MAS TARDE";
        }
        $this->dao->closeConnection();
        return array(1 => -1);
    }
  
    public function changeStatusRegister($data) {
        try {
            $connection = $this->dao->getConnection();
            $connection->beginTransaction();
            $sql = "update rs_enable_reg set status=:status where id=2";
            $param = array();
            if (isset($data['estatus'])) {
                if ($data['estatus'] == 'active') {
                    $param = array('status' => 1);
                } else {
                    $param = array('status' => 0);
                }
            } else {
                $param = array('status' => 0);
            }
            $stm = $connection->prepare($sql);
            $stm->execute($param);
            $connection->commit();
            $this->dao->closeConnection();
        } catch (Exception $e) {
            echo "POR FAVOR INTENTE MAS TARDE";
        }
        $this->dao->closeConnection();
        return array(1 => -1);
    }
    
      public function sendMail($arrayPagos) {
        include '../filters/Mail.php';
        $connection = ConnectionManager::getInstance()->getConnection();
        $connection->beginTransaction();
        $sql = "select u.mail,e.name from rs_user u, rs_event e, rs_user_confirmed uc 
        where u.id=uc.id_user and e.id=uc.id_event and uc.enable_conferences=3 and uc.id=:id";
        $stm = $connection->prepare($sql);
        foreach ($arrayPagos as $key => $value) {
            $param = array(':id' => $value);
            $stm->execute($param);
            $result = $stm->fetch(PDO::FETCH_ASSOC);
            Mail::sendMailPaymentAproved($result['mail'], $result['name']);
        }
        $this->dao->closeConnection();
    }

}