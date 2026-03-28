<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of encuesta
 *
 * @author pato
 */
include '../dao/ConnectionManager.php';

class encuesta {

    public function insert($datos) {
        $dao = ConnectionManager::getInstance();
        $connection = $dao->getConnection();
        $connection->beginTransaction();
        $sql = "insert into rs_encuesta(id_pregunta,calificacion,id_usuario) values(:id_pregunta,:calificacion,:id_usuario)";
        $stm = $connection->prepare($sql);
        $id_usuario = $datos['id_usuario'];
        var_dump($datos);
        for ($x = 1; $x < 23; $x++) {
            $param = array(":id_pregunta" => $x, ":calificacion" => $datos[$x], ":id_usuario" => $id_usuario);
            $stm->execute($param);
        }
        
        $connection->commit();
        $dao->closeConnection();
         header('Location: Dashboard.php');
    }
//SELECT id_pregunta,sum(calificacion) FROM rs_encuesta group by id_pregunta
    //SELECT count(*),id_pregunta,calificacion FROM rs_encuesta group by id_pregunta,calificacion
}

$obj = new encuesta();
$obj->insert($_POST);
?>