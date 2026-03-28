<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of AddEvent
 *
 * @author pato
 */
include '../dao/DAOEvent.php';

class AddEvent {

    private $dao;

    function __construct() {
        $this->dao = new DAOEvent();
    }

    public function addEvent($form) {
        $result = $this->dao->createEvent($form);
        if (is_null($result[1])) {
            header('Location: Eventos.php?message=REGISTRO EXITOSO');
        } else {
            header('Location: Eventos.php?message=NO SE PUDO EFECTUAR EL REGISTRO, INTENTELO NUEVAMENTE');
        }
    }

}

$event = new AddEvent();
$event->addEvent($_POST);
?>