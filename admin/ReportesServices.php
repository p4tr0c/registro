<?php

include '../dao/ConnectionManager.php';

/**
 * Description of ReportesServices
 *
 * @author pato
 */
class ReportesServices {

    public function getNameEvent() {
        $dao = ConnectionManager::getInstance();
        $connection = $dao->getConnection();
        $connection->beginTransaction();
        $sql = "select id,name FROM rs_event"; // where active=1
        $stm = $connection->prepare($sql);
        $stm->execute();
        $result = $stm->fetchAll(PDO::FETCH_ASSOC);
        $dao->closeConnection();
        return $result;
    }

}

?>
