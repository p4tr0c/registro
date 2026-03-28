<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of DAOEvent
 *
 * @author pato
 */
include '../dao/ConnectionManager.php';

class DAOEvent {

    private $dao;

    function __construct() {
        $this->dao = ConnectionManager::getInstance();
    }

    public function createEvent($form) {
        try {
            $connection = $this->dao->getConnection();
            $connection->beginTransaction();
            $sql = "insert into rs_event(id_event_type, name, description, speaker, start_time, end_time, quota, quota_available, place,active)
                    values(:id_event_type,:name,:description,:speaker,:start_time,:end_time,:quota,:quota_available,:place,:active)";
            $stm = $connection->prepare($sql);
            $param = array(":id_event_type" => $this->scape($form['id_event_type']), ":name" => $this->scape($form['name']), ":description" => $this->scape($form['description']), ":speaker" => $this->scape($form['speaker']), ":start_time" => $this->scape($form['start_time']), ":end_time" => $this->scape($form['end_time']), ":quota" => $this->scape($form['quota']), ":quota_available" => $this->scape($form['quota']), ":place" => $this->scape($form['place']),':active'=> 1);
            $stm->execute($param);
            $infoResul = $stm->errorInfo();
            if (is_null($infoResul[1])) {
                $connection->commit();
            }
            $this->dao->closeConnection();
            return $infoResul;
        } catch (Exception $e) {
            echo "POR FAVOR INTENTE MAS TARDE";
        }
        $this->dao->closeConnection();
        return array(0 => -1, 1 => -1);
    }

    public function getActiveEvent() {
        try {
            $connection = $this->dao->getConnection();
            $connection->beginTransaction();
            $sql = "SELECT e.id, et.name as event_type, e.name, e.description, e.speaker, e.start_time, e.end_time, e.quota, e.quota_available, e.place, e.active FROM rs_event e, rs_event_type et
                    where e.id_event_type=et.id_event_type and e.active=1 order by e.id_event_type";
            $stm = $connection->prepare($sql);
            $stm->execute();
            $result = $stm->fetchAll(PDO::FETCH_ASSOC);
            $this->dao->closeConnection();
            return $result;
        } catch (Exception $e) {
            echo "POR FAVOR INTENTE MAS TARDE";
        }
        $this->dao->closeConnection();
        return array();
    }

    public function getAllEvent() {
        try {
            $connection = $this->dao->getConnection();
            $connection->beginTransaction();
            $sql = "SELECT e.id, et.name as event_type, e.name, e.description, e.speaker, e.start_time, e.end_time, e.quota, e.quota_available, e.place, e.active FROM rs_event e, rs_event_type et
                    where e.id_event_type=et.id_event_type order by e.id_event_type";
            $stm = $connection->prepare($sql);
            $stm->execute();
            $result = $stm->fetchAll(PDO::FETCH_ASSOC);
            $this->dao->closeConnection();
            return $result;
        } catch (Exception $e) {
            echo "POR FAVOR INTENTE MAS TARDE";
        }
        $this->dao->closeConnection();
        return array();
    }

    public function getEventById($idEvent) {
        try {
            $connection = $this->dao->getConnection();
            $connection->beginTransaction();
            $sql = "SELECT e.id, et.name as event_type, et.id_event_type, e.name, e.description, e.speaker, e.start_time, e.end_time, e.quota, e.quota_available, e.place, e.active FROM rs_event e, rs_event_type et
                    where e.id_event_type=et.id_event_type and e.id=:id order by e.id_event_type";
            $stm = $connection->prepare($sql);
            $param = array(':id' => $idEvent);
            $stm->execute($param);
            $result = $stm->fetchAll(PDO::FETCH_ASSOC);
            $this->dao->closeConnection();
            return $result;
        } catch (Exception $e) {
            echo "POR FAVOR INTENTE MAS TARDE";
        }
        $this->dao->closeConnection();
        return array();
    }

    public function update($form) {
        try {
            $connection = $this->dao->getConnection();
            $connection->beginTransaction();
            $sql = "update rs_event set id_event_type=:id_event_type, name=:name, description=:description, speaker=:speaker, start_time=:start_time, end_time=:end_time, quota=:quota, quota_available=:quota_available, place=:place, active=:active
                   where id=:id";
            $param = array(':id' => $form['id'], ':id_event_type' => $form['event_type'], ':name' => $form['name'], ':description' => $form['description'], ':speaker' => $form['speaker'], ':start_time' => $form['start_time'], ':end_time' => $form['end_time'], ':quota' => $form['quota'], ':quota_available' => $form['quota_available'], ':place' => $form['place'], ':active' => $form['active']);

            $stm = $connection->prepare($sql);
            $stm->execute($param);
            $result = $stm->fetchAll(PDO::FETCH_ASSOC);
            //$this->dao->getConnection()->commit();
            $connection->commit();
            $this->dao->closeConnection();
            return $result;
        } catch (Exception $e) {
            echo "POR FAVOR INTENTE MAS TARDE";
        }
        $this->dao->closeConnection();
        return array();
    }

    private function scape($value) {
        $cleanValue = strip_tags($value);
        return $cleanValue;
    }

}
?>

