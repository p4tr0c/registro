<?php

/**
 * Description of DAODiplomas
 *
 * @author Patricio
 */
class DAODiplomas {
/*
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
*/
}
