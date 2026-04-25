<?php

include '../dao/ConnectionManager.php';

class SearchServices {

    public function search($form) {
        $dao = ConnectionManager::getInstance();
        $connection = $dao->getConnection();
        $connection->beginTransaction();
        /* $sql = "select u.id, u.mail, u.firstname, u.lastname, u.motherlastname, u.age, u.gender, u.ocupation, u.organization, u.state, u.city,e.name as event,et.name as event_type
          from rs_user u, rs_user_confirmed uc,rs_event e,rs_event_type et
          where u.id=uc.id_user and e.id=uc.id_event and et.id_event_type=e.id_event_type"; */
        $sql = "select id,mail,firstname,lastname,motherlastname,age,gender,reg_time,event,event_type,estatus_payment,id_user_confirmed
        from(select u.id,u.mail,u.firstname,u.lastname,u.motherlastname,u.age,u.gender,u.reg_time,uc.id as id_user_confirmed,
        (select e.name from rs_event e where e.id in(uc.id_event)) as event,
        (select et.name from rs_event_type et where et.id_event_type in(select e.id_event_type from rs_event e where e.id in(uc.id_event))) as event_type,
        (select pt.description from rs_payment_type pt where pt.id_payment_type=uc.enable_conferences) as estatus_payment
        from rs_user u left join rs_user_confirmed uc on u.id=uc.id_user) as usuarios"; // where firstname like 'Ser%'";
        $params = array();
        if (isset($form['textBusqueda']) && isset($form['criterio'])) {
            $busqueda = trim($form['textBusqueda']);
            if ($form['criterio'] == 'firstname') {
                $sql .= " where firstname like :fn";
                $params[':fn'] = $busqueda . '%';
            } else if ($form['criterio'] == 'lastname') {
                $sql .= " where lastname like :ln";
                $params[':ln'] = $busqueda . '%';
            } else if ($form['criterio'] == 'motherlastname') {
                $sql .= " where motherlastname like :mln";
                $params[':mln'] = $busqueda . '%';
            } else if ($form['criterio'] == 'fullname') {
                $fullName = explode(" ", $busqueda);
                $size = sizeof($fullName);
                if ($size > 0) {
                    if ($size == 1) {
                        $sql .= " where firstname like :fn0";
                        $params[':fn0'] = $fullName[0] . '%';
                    } else if ($size == 2) {
                        $sql .= " where firstname like :fn0 and lastname like :fn1";
                        $params[':fn0'] = $fullName[0] . '%';
                        $params[':fn1'] = $fullName[1] . '%';
                    } else if ($size == 3) {
                        $sql .= " where firstname like :fn0 and lastname like :fn1 and motherlastname like :fn2";
                        $params[':fn0'] = $fullName[0] . '%';
                        $params[':fn1'] = $fullName[1] . '%';
                        $params[':fn2'] = $fullName[2] . '%';
                    } else {
                        $name = "";
                        for ($x = 0; $x < $size - 2; $x++) {
                            $name .= ($x == $size - 3) ? $fullName[$x] : $fullName[$x] . " ";
                        }
                        $sql .= " where firstname like :fn0 and lastname like :fn1 and motherlastname like :fn2";
                        $params[':fn0'] = $name . '%';
                        $params[':fn1'] = $fullName[$size - 2] . '%';
                        $params[':fn2'] = $fullName[$size - 1] . '%';
                    }
                }
            }
        }
        $stm = $connection->prepare($sql);
        $stm->execute($params);
        $result = $stm->fetchAll(PDO::FETCH_ASSOC);
        $dao->closeConnection();
        return $result;
    }

    private function scape($value) {
        $cleanValue = strip_tags($value);
        return $cleanValue;
    }

}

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
header("Content-Type: application/json");
$busqueda = new SearchServices();
$resultado = $busqueda->search($_GET);
echo json_encode($resultado);
?>