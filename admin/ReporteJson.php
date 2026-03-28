<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of ReporteJson
 *
 * @author pato
 */
include '../dao/ConnectionManager.php';

class ReporteJson {

    public function search($form) {
        $dao = ConnectionManager::getInstance();
        $connection = $dao->getConnection();
        $connection->beginTransaction();
        $sql = "select id,mail,firstname,lastname,motherlastname,age,gender,reg_time,event,event_type,estatus_payment,id_user_confirmed,id_event
        from(select u.id,u.mail,u.firstname,u.lastname,u.motherlastname,u.age,u.gender,u.reg_time,uc.id as id_user_confirmed,
        (select e.name from rs_event e where e.id in(uc.id_event)) as event,
		(select e.id from rs_event e where e.id in(uc.id_event)) as id_event,
        (select et.name from rs_event_type et where et.id_event_type in(select e.id_event_type from rs_event e where e.id in(uc.id_event))) as event_type,
        (select pt.description from rs_payment_type pt where pt.id_payment_type=uc.enable_conferences) as estatus_payment
        from rs_user u left join rs_user_confirmed uc on u.id=uc.id_user) as usuarios"; // where firstname like 'Ser%'";

        if ($form['criterio'] == 'id') {
            $sql.=" where id_event='" . $form['id'] . "'";
        }if ($form['criterio'] == 'taller') {
            $sql.=" where event_type='Taller'";
        }if ($form['criterio'] == 'conferencias') {
             $sql.=" where event_type='Conferencia'";
        }
        $stm = $connection->prepare($sql);
        $stm->execute();
        $result = $stm->fetchAll(PDO::FETCH_ASSOC);
        $dao->closeConnection();
        return $result;
    }

}

header("Content-Type: application/json");
$busqueda = new ReporteJson();
$resultado = $busqueda->search($_GET);
echo json_encode($resultado);
?>
