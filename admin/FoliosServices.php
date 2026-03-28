<?php

/**
 * Description of FoliosServices
 *
 * @author Patricio
 */
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

class FoliosServices {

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

    public function carga($data) {
        $rangoini = $data['rangoini'];
        $rangofin = $data['rangofin'];
        $diff = $rangofin - $rangoini;
        if ($diff < 0) {
            header("Location:Diplomas.php?message=El rango inicial debe ser menor que el rango final");
            die();
        } else if ($diff > 0) {
            for ($index = $rangoini; $index <= $rangofin; $index++) {
                $folios[$index] = $index;
            }
        } else if ($diff == 0) {
            $folios[0] = $rangoini;
        }
        if (!isset($folios)) {
            header("Location:Diplomas.php?message=Los rangos no son validos");
            die();
        } else {
            include '../dao/ConnectionManager.php';
            $dao = ConnectionManager::getInstance();
            $connection = $dao->getConnection();
            $connection->beginTransaction();
            $sql = "insert into rs_folio(folio,estatus) values(:folio,1)";
            $stm = $connection->prepare($sql);
            foreach ($folios as $key => $value) {
                $param = array(':folio' => $value);
                $stm->execute($param);
            }
            $connection->commit();
            $dao->closeConnection();
            header("Location:Diplomas.php");
        }
    }

    public function busqueda($data) {
        if (isset($data['criterio']) || ($data['name'] != '' || strlen($data['name']) > 0)) {
            if (isset($data['criterio'])) {
                if ($data['criterio'] == 'disponible') {
                    $sql = "select folio from rs_folio where estatus=1 order by folio asc ";
                } else if ($data['criterio'] == 'ocupado') {
                    $sql = "select u.firstname,u.lastname,u.motherlastname,f.folio,e.name from rs_user u,rs_folio f,rs_event e
                        where f.id_user_confirmed in(select id from rs_user_confirmed where id_user=u.id and id_event=e.id) and e.id in(select id_event from rs_user_confirmed where id_user=u.id) order by folio asc ";
                } else {
                    $sql = "select f.folio,
(select u.firstname from rs_user u,rs_user_confirmed uc where uc.id_user=u.id and uc.id=f.id_user_confirmed)as firstname,
(select u.lastname from rs_user u,rs_user_confirmed uc where uc.id_user=u.id and uc.id=f.id_user_confirmed)as lastname,
(select u.motherlastname from rs_user u,rs_user_confirmed uc where uc.id_user=u.id and uc.id=f.id_user_confirmed)as motherlastname,
(select e.name from rs_event e,rs_user_confirmed uc where uc.id_event=e.id and uc.id=f.id_user_confirmed)as name
from rs_folio f order by folio asc";
                }
            } else if ($data['name'] != '' || strlen($data['name']) > 0) {
                echo strlen($data['name']) . "<br>";
                $name = $data['name'];
                $sql = "select u.firstname,u.lastname,u.motherlastname,f.folio,e.name from rs_user u,rs_folio f,rs_event e
                        where f.id_user_confirmed in(select id from rs_user_confirmed where id_user=u.id and id_event=e.id) and e.id in(select id_event from rs_user_confirmed where id_user=u.id) ";
                $fullName = explode(" ", $data['name']);
                $size = sizeof($fullName);
                if ($size > 0) {
                    if ($size == 1) {
                        $sql.=" and firstname like '" . $fullName[0] . "%'";
                    } else if ($size == 2) {
                        $sql.=" and firstname like '" . $fullName[0] . "%'";
                        $sql.=" and lastname like '" . $fullName[1] . "%'";
                    } else if ($size == 3) {
                        $sql.=" and firstname like '" . $fullName[0] . "%'";
                        $sql.=" and lastname like '" . $fullName[1] . "%'";
                        $sql.=" and motherlastname like '" . $fullName[2] . "%'";
                    } else {
                        $name = "";
                        for ($x = 0; $x < $size - 2; $x++) {
                            if (($size - 3) == $x) {
                                $name.=$fullName[$x];
                            } else {
                                $name.=$fullName[$x] . " ";
                            }
                        }
                        $sql.=" and firstname like '" . $name . "%'";
                        $sql.=" and lastname like '" . $fullName[$size - 2] . "%'";
                        $sql.=" and motherlastname like '" . $fullName[$size - 1] . "%'";
                    }
                }
                $sql.=" order by folio asc";
            }
            //echo $sql;
            include '../dao/ConnectionManager.php';
            $dao = ConnectionManager::getInstance();
            $connection = $dao->getConnection();
            $connection->beginTransaction();
            $stm = $connection->prepare($sql);
            $stm->execute();
            $result = $stm->fetchAll(PDO::FETCH_ASSOC);
            $dao->closeConnection();
            // var_dump($result);
            return $result;
        }
    }

    public function statusDiplomas($data) {
        include '../dao/ConnectionManager.php';
        $dao = ConnectionManager::getInstance();
        $connection = $dao->getConnection();
        $connection->beginTransaction();
        $sql = "UPDATE rs_enable_reg SET status=:status,fecha_lugar=:value_date,leyenda_taller=:leyenda_taller,leyenda_conferencia=:leyenda_conferencia WHERE id = 1";
        $stm = $connection->prepare($sql);
        $param = array();
        if (isset($data['fecha'])) {
            $fecha = $data['fecha'];
        } else {
            $fecha = NULL;
        }
        $leyenda_taller = NULL;
        if (isset($data['leyenda_taller'])) {
            $leyenda_taller = $data['leyenda_taller'];
        }
        $leyenda_conferencia = NULL;
        if (isset($data['leyenda_conferencia'])) {
            $leyenda_conferencia = $data['leyenda_conferencia'];
        }

        if ($data['status'] === 'active') {
            $param = array(':status' => 1, ':value_date' => $fecha, ':leyenda_taller' => $leyenda_taller, ':leyenda_conferencia' => $leyenda_conferencia);
        }
        if ($data['status'] === 'deactive') {
            $param = array(':status' => 0, ':value_date' => $fecha, ':leyenda_taller' => $leyenda_taller, ':leyenda_conferencia' => $leyenda_conferencia);
        }
		
        $stm->execute($param);
        $connection->commit();
        $dao->closeConnection();
        header("Location:Diplomas.php");
    }

    public function deleteDesvincula($data) {
        include '../dao/ConnectionManager.php';
        $dao = ConnectionManager::getInstance();
        $connection = $dao->getConnection();
        $connection->beginTransaction();
        $sql = "";
        if (isset($data['delete'])) {
            $sql = "delete from rs_folio where folio=:folio";
        }
        if (isset($data['desvincular'])) {
            $sql = "update rs_folio set id_user_confirmed=NULL,estatus=1 where folio=:folio";
        }
        $stm = $connection->prepare($sql);
        foreach ($data as $key => $value) {
            if (strpos($key, 'folio_') !== FALSE) {
                $param = array(':folio' => $value);
                $stm->execute($param);
                //$connection->commit();
            }
        }
        $connection->commit();
        $dao->closeConnection();
        header("Location:Diplomas.php");
    }

}

$folios = new FoliosServices();
$folios->validaSession();
if (isset($_POST['operation'])) {
    if ($_POST['operation'] == 'load') {
        $folios->carga($_POST);
    }
    if ($_POST['operation'] == 'search') {
        $_SESSION['folios'] = $folios->busqueda($_POST);
        header("Location:Diplomas.php");
    }
    if ($_POST['operation'] == 'activaDownload') {
        $folios->statusDiplomas($_POST);
        header("Location:Diplomas.php");
    }
    if ($_POST['operation'] == 'delete_desvincula') {
        $folios->deleteDesvincula($_POST);
        header("Location:Diplomas.php");
    }
}