<?php

/**
 * Description of DAOUsuario
 *
 * @author Patricio
 */
include_once 'ConnectionManager.php';

class DAOUsuario {

    private $dao;

    function __construct() {
        $this->dao = ConnectionManager::getInstance();
    }

    public function validaUsuario($usuario, $password) {
        $login = array(array("valid" => FALSE));
        try {
            $connection = $this->dao->getConnection();
            $connection->beginTransaction();
            $sql = "SELECT id, id_rol, mail, passwd, firstname, lastname, motherlastname, age, gender, organization, ocupation, state, city, reg_time, study_level FROM rs_user where mail=:user"; // and passwd=:password";
            $stm = $connection->prepare($sql);
            $param = array(':user' => $this->scape($usuario));
            //$stm->setFetchMode(PDO::FETCH_CLASS, 'Usuario');
            $stm->execute($param);
            $result = $stm->fetch(PDO::FETCH_ASSOC);
            if (!empty($result)) {

                if (($this->scape($usuario) == $result['mail']) && password_verify($password, $result['passwd'])) {
                    $login = array("valid" => TRUE, "usuario" => $result);
                }
            }
        } catch (Exception $e) {
            echo "POR FAVOR INTENTE MAS TARDE";
        }
        $this->dao->closeConnection();
        return $login;
    }

    public function getUserByID($idUsuario) {
        $login = array(array("valid" => FALSE));
        try {
            $connection = ConnectionManager::getInstance()->getConnection();
            $connection->beginTransaction();
            $sql = "SELECT id, id_rol, mail, passwd, firstname, lastname, motherlastname, age, gender, organization, ocupation, state, city, reg_time, study_level FROM rs_user where id=:user"; // and passwd=:password";
            $stm = $connection->prepare($sql);
            $param = array(':user' => $this->scape($idUsuario));
            //$stm->setFetchMode(PDO::FETCH_CLASS, 'Usuario');
            $stm->execute($param);
            $result = $stm->fetch(PDO::FETCH_ASSOC);
            return $result;
        } catch (Exception $e) {
            echo "POR FAVOR INTENTE MAS TARDE";
        }
        $this->dao->closeConnection();
        return $login;
    }

    public function getUserPaid() {
        try {
            $connection = $this->dao->getConnection();
            $connection->beginTransaction();
            $sql = "SELECT u.id, u.mail, u.firstname, u.lastname,u.motherlastname, e.name,et.name as event_type ,uc.payment, uc.reg_time, uc.id as id_confirmed
                   FROM rs_user u, rs_user_confirmed uc,rs_event e, rs_event_type et 
                   WHERE u.id=uc.id_user and e.id=uc.id_event and e.id_event_type=et.id_event_type and payment is not null and enable_conferences=2"; //and payment <>''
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

    public function createUsuario($form) {
        try {
            $connection = $this->dao->getConnection();
            $connection->beginTransaction();
            $sql = "insert into rs_user(id_rol,mail,passwd,firstname,lastname,motherlastname,age,gender,ocupation,organization,state,city,study_level)
                    values(:id_rol,:mail,:passwd,:firstname,:lastname,:motherlastname,:age,:gender,:ocupation,:organization,:state,:city,:study_level)";
            $stm = $connection->prepare($sql);
            //$date = new DateTime($this->scape($form['age']));
            $password = password_hash($form['passwd'], PASSWORD_BCRYPT);
            $param = array(":id_rol" => 2, ":mail" => $this->scape($form['mail']), ":passwd" => $password, ":firstname" => $this->scape($form['firstname']), ":lastname" => $this->scape($form['lastname']), ":motherlastname" => $this->scape($form['motherlastname']), ":age" => $this->scape($form['age']), ":gender" => $this->scape($form['gender']), ":ocupation" => $this->scape($form['ocupation']), ":organization" => $this->scape($form['organization']), ":state" => $this->scape($form['state']), ":city" => $this->scape($form['city']), ":study_level" => $this->scape($form['study_level']));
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
        return array(1 => -1);
    }

    public function createAdmin($form) {
        try {
            $connection = $this->dao->getConnection();
            $connection->beginTransaction();
            $sql = "insert into rs_user(id_rol,mail,passwd,firstname,lastname,motherlastname,age,gender,ocupation,organization,state,city,study_level)
                    values(:id_rol,:mail,:passwd,:firstname,:lastname,:motherlastname,:age,:gender,:ocupation,:organization,:state,:city,:study_level)";
            $stm = $connection->prepare($sql);
            //$date = new DateTime($this->scape($form['age']));
            $password = password_hash($form['passwd'], PASSWORD_BCRYPT);
            $param = array(":id_rol" => 1, ":mail" => $this->scape($form['mail']), ":passwd" => $password, ":firstname" => $this->scape($form['firstname']), ":lastname" => $this->scape($form['lastname']), ":motherlastname" => $this->scape($form['motherlastname']), ":age" => $this->scape($form['age']), ":gender" => $this->scape($form['gender']), ":ocupation" => $this->scape($form['ocupation']), ":organization" => $this->scape($form['organization']), ":state" => $this->scape($form['state']), ":city" => $this->scape($form['city']), ":study_level" => $this->scape($form['study_level']));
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
        return array(1 => -1);
    }

    public function updateUsuario($form) {
        try {
            $connection = $this->dao->getConnection();
            $connection->beginTransaction();
            $sql = "update rs_user set firstname=:firstname,lastname=:lastname,motherlastname=:motherlastname,age=:age,gender=:gender,ocupation=:ocupation,organization=:organization,state=:state,city=:city,study_level=:study_level,reg_time=NOW()
                where id=:id and mail=:mail";
            $param = array(":id" => $this->scape($form['id']), ":mail" => $this->scape($form['mail']), ":firstname" => $this->scape($form['firstname']), ":lastname" => $this->scape($form['lastname']), ":motherlastname" => $this->scape($form['motherlastname']), ":age" => $this->scape($form['age']), ":gender" => $this->scape($form['gender']), ":ocupation" => $this->scape($form['ocupation']), ":organization" => $this->scape($form['organization']), ":state" => $this->scape($form['state']), ":city" => $this->scape($form['city']), ":study_level" => $this->scape($form['study_level']));
            if (isset($form['changePassword'])) {
                $sql = "update rs_user set passwd=:passwd,firstname=:firstname,lastname=:lastname,motherlastname=:motherlastname,age=:age,gender=:gender,ocupation=:ocupation,organization=:organization,state=:state,city=:city,study_level=:study_level,reg_time=NOW()
                where id=:id and mail=:mail";
                $password = password_hash($form['passwd'], PASSWORD_BCRYPT);
                $param = array(":id" => $this->scape($form['id']), ":mail" => $this->scape($form['mail']), ":passwd" => $password, ":firstname" => $this->scape($form['firstname']), ":lastname" => $this->scape($form['lastname']), ":motherlastname" => $this->scape($form['motherlastname']), ":age" => $this->scape($form['age']), ":gender" => $this->scape($form['gender']), ":ocupation" => $this->scape($form['ocupation']), ":organization" => $this->scape($form['organization']), ":state" => $this->scape($form['state']), ":city" => $this->scape($form['city']), ":study_level" => $this->scape($form['study_level']));
            }
            $stm = $connection->prepare($sql);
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
        return array(1 => -1);
    }

    public function getInscriptions($id_user) {
        try {
            $this->dao = ConnectionManager::getInstance();
            $connection = $this->dao->getConnection();
            $connection->beginTransaction();
            $sql = "SELECT et.name as event_type,e.name as evento ,e.description,e.speaker,uc.payment, uc.enable_conferences, pt.description as estatus,uc.enable_conferences, uc.id,er.status as status_diploma,e.id as id_event
            FROM rs_user_confirmed uc, rs_event e,rs_event_type et, rs_payment_type pt,rs_enable_reg er
            WHERE uc.id_user=:id_user and uc.id_event=e.id and et.id_event_type=e.id_event_type and pt.id_payment_type=uc.enable_conferences and er.name='diplomas'";
            $param = array(':id_user' => $this->scape($id_user));
            $stm = $connection->prepare($sql);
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

    public function inscriptionToAvent($idsEvents, $idUsuario) {
        try {
            $connection = $this->dao->getConnection();
            $connection->beginTransaction();
            $sql = "INSERT INTO rs_user_confirmed(id_user,id_event,reg_time, enable_conferences) 
                    VALUES (:id_user,:id_event,now(),:enable_conferences)";
            $stm = $connection->prepare($sql);

            foreach ($idsEvents as $key => $value) {
                $param = array(":id_user" => $idUsuario, ":id_event" => $value, ":enable_conferences" => 1);
                $stm->execute($param);
            }
            $connection->commit();
            $this->dao->closeConnection();
        } catch (Exception $e) {
            echo "POR FAVOR INTENTE MAS TARDE";
        }
        $this->dao->closeConnection();
    }

    public function getEventsAvailable($idUser) {
        try {
            $this->dao = ConnectionManager::getInstance();
            $connection = $this->dao->getConnection();
            $connection->beginTransaction();
            $sql = "SELECT e.id, e.id_event_type, et.name as event_type, e.name, e.description, e.speaker, e.start_time, e.end_time, e.quota, e.quota_available, e.place, e.active
FROM rs_event e, rs_event_type et
where e.id_event_type=et.id_event_type and quota_available>0 and e.active=1 and e.id not in(select id_event from rs_user_confirmed where id_user=:id_user)";
            $stm = $connection->prepare($sql);
            $param = array(':id_user' => $this->scape($idUser));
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

    public function registraPago($idPago, $payment, $idUser) {
        try {
            $this->dao = ConnectionManager::getInstance();
            $connection = $this->dao->getConnection();
            $connection->beginTransaction();
            $sql = "UPDATE rs_user_confirmed uc,rs_event e SET uc.enable_conferences = :enable_conferences ,uc.payment=:payment, e.quota_available=(e.quota_available-1) WHERE uc.id=:id and uc.id_user=:id_user and e.id=uc.id_event";
            //$sql = "UPDATE rs_user_confirmed SET enable_conferences = :enable_conferences ,payment=:payment WHERE id=:id and id_user=:id_user";
            $param = array(':enable_conferences' => 2, ':payment' => $this->scape($payment), ':id' => $this->scape($idPago), ':id_user' => $idUser);
            $stm = $connection->prepare($sql);
            $stm->execute($param);
            $connection->commit();
            $result = $stm->fetchAll(PDO::FETCH_ASSOC);
            $this->dao->closeConnection();
            return $result;
        } catch (Exception $e) {
            echo "POR FAVOR INTENTE MAS TARDE";
        }
        $this->dao->closeConnection();
        return array();
    }

    public function setDiploma($idUser, $idEvent) {
        $this->dao = ConnectionManager::getInstance();
        $connection = $this->dao->getConnection();
        $connection->beginTransaction();
        //Valida que el usuario y el evento sean validos
        $sql = "select id
                from rs_user_confirmed uc
                where uc.id_user=:id_user
                and uc.id_event=:id_event";
        $param = array('id_user' => $idUser, 'id_event' => $idEvent);
        $stm = $connection->prepare($sql);
        $stm->execute($param);
        $result = $stm->fetch(PDO::FETCH_ASSOC);
        if (!is_null($result)) {
            $sql = "select f.folio,u.firstname,u.lastname,u.motherlastname
                    from rs_folio f,rs_user u, rs_user_confirmed uc
                    where f.id_user_confirmed=uc.id
                    and uc.id=:id
                    and u.id=uc.id_user";
            $param = array(':id' => $result['id']);
            $stm = $connection->prepare($sql);
            $stm->execute($param);
            $result = $stm->fetch(PDO::FETCH_ASSOC);
            var_dump($result);
        }
        $connection->commit();

        $this->dao->closeConnection();
    }

    public function getStatusRegistrer() {
        try {
            $this->dao = ConnectionManager::getInstance();
            $connection = $this->dao->getConnection();
            $connection->beginTransaction();
            $sql = "select status from rs_enable_reg where id=2";
            $stm = $connection->prepare($sql);
            $stm->execute();
            $result = $stm->fetch(PDO::FETCH_ASSOC);
            $this->dao->closeConnection();
            return $result;
        } catch (Exception $e) {
            echo "POR FAVOR INTENTE MAS TARDE";
        }
        $this->dao->closeConnection();
        return array(1 => -1);
    }

    private function scape($value) {
        $cleanValue = strip_tags($value);
        return $cleanValue;
    }

    private function scapeSQL($value) {
        $cleanValue = $this->dao->getConnection()->quote(strip_tags($value));
        return $cleanValue;
    }

    public function getStatusEncuesta($id_usuario) {
        try {
            $this->dao = ConnectionManager::getInstance();
            $connection = $this->dao->getConnection();
            $connection->beginTransaction();
            $sql = "select count(1) as total from rs_encuesta where id_usuario=:id_usuario";
            $stm = $connection->prepare($sql);
            $param = array('id_usuario' => $id_usuario);
            $stm->execute($param);
            $result = $stm->fetch(PDO::FETCH_ASSOC);
            $this->dao->closeConnection();
            return $result;
        } catch (Exception $e) {
            echo "POR FAVOR INTENTE MAS TARDE";
        }
        $this->dao->closeConnection();
        return array(1 => -1);
    }

    public function getEncuesta() {
        try {
            $this->dao = ConnectionManager::getInstance();
            $connection = $this->dao->getConnection();
            $connection->beginTransaction();
            $sql = "SELECT id_pregunta,pregunta,grupo,pregunta_abierta FROM rs_pregunta_encuesta order by grupo";
            $stm = $connection->prepare($sql);
            $stm->execute();
            $result = $stm->fetchAll(PDO::FETCH_ASSOC);
            $this->dao->closeConnection();
            return $result;
        } catch (Exception $e) {
            echo "POR FAVOR INTENTE MAS TARDE";
        }
        $this->dao->closeConnection();
        return array(1 => -1);
    }
    public function getResultadoEncuesta() {
        try {
            $this->dao = ConnectionManager::getInstance();
            $connection = $this->dao->getConnection();
            $connection->beginTransaction();
            $arrayValue=[];
            $sql = "select votos,calificacion,(select pregunta from rs_pregunta_encuesta where id_pregunta=f.id_pregunta)as pregunta from (SELECT count(*) as votos,e.id_pregunta,e.calificacion FROM rs_encuesta e,rs_pregunta_encuesta pe where e.id_pregunta=pe.id_pregunta and pe.pregunta_abierta=0 group by id_pregunta,calificacion) as f order by f.id_pregunta asc, calificacion asc";
            $stm = $connection->prepare($sql);
            $stm->execute();
            $result = $stm->fetchAll(PDO::FETCH_ASSOC);
            $arrayValue['estadistica']=$result;
            
            $sql="select sum(e.calificacion) calificacion,pe.pregunta from rs_encuesta e,rs_pregunta_encuesta pe where pe.id_pregunta=e.id_pregunta and pe.pregunta_abierta=0 group by e.id_pregunta";
            $stm = $connection->prepare($sql);
            $stm->execute();
            $result = $stm->fetchAll(PDO::FETCH_ASSOC);
            $arrayValue['puntos']=$result;
            
            $sql="SELECT e.calificacion,pe.pregunta FROM rs_encuesta e,rs_pregunta_encuesta pe where pe.pregunta_abierta=1 and e.id_pregunta=pe.id_pregunta";
            $stm = $connection->prepare($sql);
            $stm->execute();
            $result = $stm->fetchAll(PDO::FETCH_ASSOC);
            $arrayValue['comentarios']=$result;
            
            $this->dao->closeConnection();
            return $arrayValue;
        } catch (Exception $e) {
            echo "POR FAVOR INTENTE MAS TARDE";
        }
        $this->dao->closeConnection();
        return array(1 => -1);
    }
    
    public function getNews() {
        try {
            $this->dao = ConnectionManager::getInstance();
            $connection = $this->dao->getConnection();
            $connection->beginTransaction();
            $sql = "select news from news";
            $stm = $connection->prepare($sql);
            $stm->execute();
            $result = $stm->fetchAll(PDO::FETCH_ASSOC);
            $this->dao->closeConnection();
            return $result;
        } catch (Exception $e) {
            return array(1 => -1);
            $this->dao->closeConnection();
        }
        $this->dao->closeConnection();
        return array(1 => -1);
    }
}

?>