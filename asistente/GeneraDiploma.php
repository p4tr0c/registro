<?php

/**
 * Description of GeneraDiploma
 *
 * @author Patricio
 */
include '../dao/ConnectionManager.php';

class GeneraDiploma
{

    public $EVENT_TALLER = 2;
    public $EVENT_CONFERENCE = 1;
    private $usuario;
    private $eventType;
    public $CONFIG_PDF;

    public function __construct()
    {
        $this->CONFIG_PDF = unserialize(diplomaProperties);
    }

    public function validaSession()
    {
        session_start();
        if (!isset($_SESSION['usuario'])) {
            header('Location: ../index.php?message=Debe iniciar session');
        } else {
            $this->usuario = unserialize($_SESSION['usuario']);
            if ($this->usuario['id_rol'] == 1) {
                $_SESSION = array();
                session_destroy();
                header('Location: ../index.php?message=Permisos insuficientes');
            }
        }
    }

    public function generaDiplomaPDF()
    {
        $idUser = $this->usuario['id'];
        $result = $this->setDiploma($idUser, $_GET['id_event']);
        require('../fpdf/fpdf.php');

        $config_pdf = $this->CONFIG_PDF['paper'];
        $leyenda = $this->CONFIG_PDF['leyenda'];
        if (isset($result['firstname'])) {
            $pdf = new FPDF($config_pdf['orientation'], $config_pdf['unit'], $config_pdf['type']);
            $pdf->AddPage();
            $pdf->Image('../pdf-model/model.png', 0, 0, $config_pdf['width'], $config_pdf['height']);
            $pdf->SetFont($leyenda['participant_name_font_family'], '', $leyenda['participant_name_font_size']);
            $name = $result['firstname'] . ' ' . $result['lastname'] . ' ' . $result['motherlastname'];
            $this->printEmptyRows($pdf, $leyenda['participant_name_rows_position'], $leyenda['participant_name_rows_high']);
            $pdf->SetTextColor($leyenda['participant_name_color']['r'],$leyenda['participant_name_color']['g'],$leyenda['participant_name_color']['b']);
            $pdf->Cell(0, $leyenda['participant_name_rows_high'], strtoupper($this->convertCharacter($name)), 0, 2, $leyenda['participant_name_aling'], false);
            $pdf->SetFont($leyenda['event_font_family'], '', $leyenda['event_font_size']);
            $event_text = "";
            if ($this->eventType == $this->EVENT_TALLER) {
                $event_text = str_replace('{@leyenda_variable}', $result['name'], $result['leyenda_taller']);
            }
            if ($this->eventType == $this->EVENT_CONFERENCE) {
                $event_text = str_replace('{@leyenda_variable}', $result['name'], $result['leyenda_conferencia']);
            }

            $this->printEmptyRows($pdf, $leyenda['event_rows_position'], $leyenda['event_rows_high']);
            $pdf->SetTextColor($leyenda['event_color']['r'],$leyenda['event_color']['g'],$leyenda['event_color']['b']);
            $pdf->MultiCell(0, $leyenda['event_rows_high'], $this->convertCharacter($event_text), 0, $leyenda['event_aling'], false);

            $this->printEmptyRows($pdf, $leyenda['fecha_rows_position'], $leyenda['fecha_rows_high']);
            $pdf->SetTextColor($leyenda['fecha_color']['r'],$leyenda['fecha_color']['g'],$leyenda['fecha_color']['b']);
            $pdf->Cell(0, $leyenda['fecha_rows_high'], $this->convertCharacter($result['fecha']), 0, 2, $leyenda['fecha_aling'], false);
            
            $pdf->SetFont($leyenda['folio_font_family'], '', $leyenda['folio_font_size']);
            if (isset($result['folio'])) {
                $txtfolio = 'FOLIO: ' . $result['folio'];
                $this->printEmptyRows($pdf, 0, 10);
                $pdf->SetTextColor($leyenda['folio_color']['r'],$leyenda['folio_color']['g'],$leyenda['folio_color']['b']);
                $pdf->Cell(0, 10, $this->convertCharacter($txtfolio), 0, 1, 'R', false);
            }
            $pdf->Close();
            $pdf->Output();
        } else {
            $pdf = new FPDF();
            $pdf->AddPage('L');
            $pdf->SetFont('Arial', 'B', 16);
            $pdf->Cell(0, 70, 'No se puede generar tu diploma, revisa tu pago o contacta al administrador', 0, 2, 'C', false);
            $pdf->Close();
            $pdf->Output();
        }
    }

    private function setDiploma($idUser, $idEvent)
    {
        $dao = ConnectionManager::getInstance();
        $connection = $dao->getConnection();
        $connection->beginTransaction();
        //Valida que el usuario y el evento sean validos
        $id_user_confirmed = NULL;
        $sql = "select id,(select et.id_event_type from rs_event_type et where et.id_event_type=(select e.id_event_type from rs_event e where e.id=uc.id_event))as event_type 
                from rs_user_confirmed uc
                where uc.id_user=:id_user
                and uc.id_event=:id_event
                and enable_conferences=3";
        $param = array('id_user' => $idUser, 'id_event' => $idEvent);
        $stm = $connection->prepare($sql);
        $stm->execute($param);
        $result = $stm->fetch(PDO::FETCH_ASSOC);
        if (isset($result['id'])) {
            $this->eventType = $result['event_type'];
            $id_user_confirmed = $result['id'];
            $sql = "select (select folio from rs_folio where id_user_confirmed=uc.id)as folio,u.firstname,u.lastname,u.motherlastname,e.name,(select fecha_lugar from rs_enable_reg where id=1) as fecha,(select leyenda_taller from rs_enable_reg where id=1) as leyenda_taller,(select leyenda_conferencia from rs_enable_reg where id=1) as leyenda_conferencia 
                    from rs_user u, rs_user_confirmed uc,rs_event e 
                    where uc.id=:id and u.id=uc.id_user and e.id=uc.id_event";
            $param = array(':id' => $result['id']);
            $stm = $connection->prepare($sql);
            $stm->execute($param);
            $result = $stm->fetch(PDO::FETCH_ASSOC);
            if (!isset($result['folio'])) {
                $sql = "select folio from rs_folio where estatus=1 LIMIT 1 FOR UPDATE SKIP LOCKED";
                $stm = $connection->prepare($sql);
                $stm->execute();
                $folio = $stm->fetch(PDO::FETCH_ASSOC);
                if (isset($folio['folio'])) {
                    $sql = "update rs_folio set estatus=2,id_user_confirmed=:id_user_confirmed, asig_time=now() where folio=:folio";
                    $param = array(':id_user_confirmed' => $id_user_confirmed, ':folio' => $folio['folio']);
                    $stm = $connection->prepare($sql);
                    $stm->execute($param);
                    $connection->commit();
                } else {
                    $connection->rollBack();
                }
                $sql = "select (select folio from rs_folio where id_user_confirmed=uc.id)as folio,u.firstname,u.lastname,u.motherlastname,e.name,(select fecha_lugar from rs_enable_reg where id=1) as fecha,(select leyenda_taller from rs_enable_reg where id=1) as leyenda_taller,(select leyenda_conferencia from rs_enable_reg where id=1) as leyenda_conferencia 
                    from rs_user u, rs_user_confirmed uc,rs_event e 
                    where uc.id=:id and u.id=uc.id_user and e.id=uc.id_event";
                $param = array(':id' => $id_user_confirmed); //$result['id']
                $stm = $connection->prepare($sql);
                $stm->execute($param);
                $result = $stm->fetch(PDO::FETCH_ASSOC);
                return $result;
            } else {
                return $result;
            }
        }
        $dao->closeConnection();
        return $result;
    }

    private function convertCharacter($text)
    {
        return mb_convert_encoding($text, 'ISO-8859-1', 'UTF-8');
    }

    private function printEmptyRows($pdf, $rows, $cell_high)
    {
        for ($row = 0; $row < $rows; $row++) {
            $pdf->Cell(0, $cell_high, '', 0, 2, 'C', false);
        }
    }
}

$diploma = new GeneraDiploma();
$diploma->validaSession();
$diploma->generaDiplomaPDF();
