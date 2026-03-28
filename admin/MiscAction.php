<?php

include '../dao/DAOUsuario.php';

class MiscAction
{

    private $dao;
    private $daoUser;

    function __construct()
    {
        $this->dao = ConnectionManager::getInstance();
        $this->daoUser = new DAOUsuario();
    }

    public function validaSession()
    {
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
    public function validaUsuario($usuario, $password)
    {
        session_start();
        $infoUsuario = $this->daoUser->validaUsuario($usuario, $password);
        if (!empty($infoUsuario)) {
            if ($infoUsuario['valid'] == true) {
                header('Location: Misc.php');
            } else {
                $_SESSION = array();
                session_destroy();
                header('Location: ../index.php?message=usuario o contraseña invalidos');
            }
        }
    }

    public function limpiarBD()
    {
        $connection = $this->dao->getConnection();
        $connection->beginTransaction();
        $tables = array('delete from rs_folio', 'delete from rs_user_confirmed', 'delete from rs_user where id_rol=2', 'delete from rs_event');
        for ($i = 0; $i < count($tables); $i++) {
            $sql = $tables[$i];
            $stm = $connection->prepare($sql);
            $stm->execute();
        }
        $connection->commit();
        $connection = null;
        header('Location: Misc.php?message=Se termino correctamente.');
    }

    public function exporDB()
    {
        $file = 'backups.sql';
        $connection = $this->dao->getConnection();
        $connection->beginTransaction();
        $tables = array('rs_enable_reg', 'rs_event', 'rs_event_type', 'rs_folio', 'rs_folio_status', 'rs_payment_type', 'rs_role', 'rs_user', 'rs_user_confirmed',);
        $fp = fopen('php://output', 'w');
        header('Content-Type: text/txt');
        header('Content-Disposition: attachment; filename="export.sql"');

        for ($x = 0; $x < count($tables); $x++) {
            $sql = "select * from " . $tables[$x];
            $stm = $connection->prepare($sql);
            $stm->execute();
            $result = $stm->fetchAll(PDO::FETCH_ASSOC);
            if ($fp && $result) {
                for ($i = 0; $i < count($result); $i++) {
                    $columnas = "";
                    $valores = "";
                    $max = count($result[$i]);
                    $index = 0;
                    foreach ($result[$i] as $key => $value) {
                        $index++;
                        $columnas .= $key;
                        $valores .= "'" . $value . "'";
                        if ($max > $index) {
                            $columnas .= ',';
                            $valores .= ',';
                        }
                    }
                    $r = "insert into " . $tables[$x] . '(' . $columnas . ') values(' . $valores . ');';
                    fwrite($fp, $r);
                    fwrite($fp, PHP_EOL);
                }
            }
            fwrite($fp, "/*#########################################*/");
            fwrite($fp, PHP_EOL);
        }
        fclose($fp);
        $connection = null;
    }
}

$obj = new MiscAction();
$obj->validaSession();
if (isset($_GET['operacion'])) {
    if ($_GET['operacion'] == 'limpiar') {
        $obj->limpiarBD();
    }
    if ($_GET['operacion'] == 'export') {
        $obj->exporDB();
    }
} else {
    $obj->validaUsuario($_POST['usser'], $_POST['password']);
}

