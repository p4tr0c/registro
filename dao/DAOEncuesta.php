<?php

/**
 * CRUD para rs_pregunta_encuesta y rs_encuesta.
 *
 * Métodos de consulta equivalentes a los de DAOUsuario
 * (getEncuesta, getStatusEncuesta, getResultadoEncuesta) se
 * centralizan aquí para que DAOUsuario pueda delegar en esta clase.
 */
include_once 'ConnectionManager.php';

class DAOEncuesta {

    private $dao;

    function __construct() {
        $this->dao = ConnectionManager::getInstance();
    }

    // =========================================================
    // rs_pregunta_encuesta — CRUD
    // =========================================================

    public function getAllPreguntas() {
        try {
            $this->dao = ConnectionManager::getInstance();
            $connection = $this->dao->getConnection();
            $connection->beginTransaction();
            $sql = "SELECT id_pregunta, pregunta, grupo, pregunta_abierta
                    FROM rs_pregunta_encuesta
                    ORDER BY grupo ASC, id_pregunta ASC";
            $stm = $connection->prepare($sql);
            $stm->execute();
            $result = $stm->fetchAll(PDO::FETCH_ASSOC);
            $this->dao->closeConnection();
            return $result;
        } catch (Exception $e) {
            error_log('DAOEncuesta::getAllPreguntas - ' . $e->getMessage());
        }
        $this->dao->closeConnection();
        return [];
    }

    public function getPreguntaById($id_pregunta) {
        try {
            $this->dao = ConnectionManager::getInstance();
            $connection = $this->dao->getConnection();
            $connection->beginTransaction();
            $sql = "SELECT id_pregunta, pregunta, grupo, pregunta_abierta
                    FROM rs_pregunta_encuesta
                    WHERE id_pregunta = :id_pregunta";
            $stm = $connection->prepare($sql);
            $stm->execute([':id_pregunta' => (int) $id_pregunta]);
            $result = $stm->fetch(PDO::FETCH_ASSOC);
            $this->dao->closeConnection();
            return $result;
        } catch (Exception $e) {
            error_log('DAOEncuesta::getPreguntaById - ' . $e->getMessage());
        }
        $this->dao->closeConnection();
        return null;
    }

    public function createPregunta($form) {
        try {
            $this->dao = ConnectionManager::getInstance();
            $connection = $this->dao->getConnection();
            $connection->beginTransaction();
            $sql = "INSERT INTO rs_pregunta_encuesta (pregunta, pregunta_abierta)
                    VALUES (:pregunta, :pregunta_abierta)";
            $stm = $connection->prepare($sql);
            $stm->execute([
                ':pregunta'        => $this->scape($form['pregunta']),
                ':pregunta_abierta'=> (int) $form['pregunta_abierta'],
            ]);
            $errorInfo = $stm->errorInfo();
            if (is_null($errorInfo[1])) {
                $connection->commit();
            }
            $this->dao->closeConnection();
            return $errorInfo;
        } catch (Exception $e) {
            error_log('DAOEncuesta::createPregunta - ' . $e->getMessage());
        }
        $this->dao->closeConnection();
        return [1 => -1];
    }

    public function updatePregunta($form) {
        try {
            $this->dao = ConnectionManager::getInstance();
            $connection = $this->dao->getConnection();
            $connection->beginTransaction();
            $sql = "UPDATE rs_pregunta_encuesta
                    SET pregunta = :pregunta,
                        pregunta_abierta = :pregunta_abierta
                    WHERE id_pregunta = :id_pregunta";
            $stm = $connection->prepare($sql);
            $stm->execute([
                ':id_pregunta'     => (int) $form['id_pregunta'],
                ':pregunta'        => $this->scape($form['pregunta']),
                ':pregunta_abierta'=> (int) $form['pregunta_abierta'],
            ]);
            $errorInfo = $stm->errorInfo();
            if (is_null($errorInfo[1])) {
                $connection->commit();
            }
            $this->dao->closeConnection();
            return $errorInfo;
        } catch (Exception $e) {
            error_log('DAOEncuesta::updatePregunta - ' . $e->getMessage());
        }
        $this->dao->closeConnection();
        return [1 => -1];
    }

    public function deletePregunta($id_pregunta) {
        try {
            $this->dao = ConnectionManager::getInstance();
            $connection = $this->dao->getConnection();
            $connection->beginTransaction();
            $sql = "DELETE FROM rs_pregunta_encuesta WHERE id_pregunta = :id_pregunta";
            $stm = $connection->prepare($sql);
            $stm->execute([':id_pregunta' => (int) $id_pregunta]);
            $errorInfo = $stm->errorInfo();
            if (is_null($errorInfo[1])) {
                $connection->commit();
            }
            $this->dao->closeConnection();
            return $errorInfo;
        } catch (Exception $e) {
            error_log('DAOEncuesta::deletePregunta - ' . $e->getMessage());
        }
        $this->dao->closeConnection();
        return [1 => -1];
    }

    // =========================================================
    // rs_encuesta — CRUD
    // =========================================================

    public function getRespuestasByUsuario($id_usuario) {
        try {
            $this->dao = ConnectionManager::getInstance();
            $connection = $this->dao->getConnection();
            $connection->beginTransaction();
            $sql = "SELECT e.id, e.id_pregunta, e.calificacion, pe.pregunta, pe.grupo, pe.pregunta_abierta
                    FROM rs_encuesta e
                    JOIN rs_pregunta_encuesta pe ON pe.id_pregunta = e.id_pregunta
                    WHERE e.id_usuario = :id_usuario
                    ORDER BY pe.grupo ASC, e.id_pregunta ASC";
            $stm = $connection->prepare($sql);
            $stm->execute([':id_usuario' => (int) $id_usuario]);
            $result = $stm->fetchAll(PDO::FETCH_ASSOC);
            $this->dao->closeConnection();
            return $result;
        } catch (Exception $e) {
            error_log('DAOEncuesta::getRespuestasByUsuario - ' . $e->getMessage());
        }
        $this->dao->closeConnection();
        return [];
    }

    public function getRespuestaById($id) {
        try {
            $this->dao = ConnectionManager::getInstance();
            $connection = $this->dao->getConnection();
            $connection->beginTransaction();
            $sql = "SELECT e.id, e.id_pregunta, e.calificacion, e.id_usuario,
                           pe.pregunta, pe.pregunta_abierta
                    FROM rs_encuesta e
                    JOIN rs_pregunta_encuesta pe ON pe.id_pregunta = e.id_pregunta
                    WHERE e.id = :id";
            $stm = $connection->prepare($sql);
            $stm->execute([':id' => (int) $id]);
            $result = $stm->fetch(PDO::FETCH_ASSOC);
            $this->dao->closeConnection();
            return $result;
        } catch (Exception $e) {
            error_log('DAOEncuesta::getRespuestaById - ' . $e->getMessage());
        }
        $this->dao->closeConnection();
        return null;
    }

    /**
     * Inserta todas las respuestas de un usuario de una sola vez.
     * $respuestas es un array asociativo [ id_pregunta => calificacion ].
     */
    public function createRespuestas($id_usuario, array $respuestas) {
        try {
            $this->dao = ConnectionManager::getInstance();
            $connection = $this->dao->getConnection();
            $connection->beginTransaction();
            $sql = "INSERT INTO rs_encuesta (id_pregunta, calificacion, id_usuario)
                    VALUES (:id_pregunta, :calificacion, :id_usuario)";
            $stm = $connection->prepare($sql);
            foreach ($respuestas as $id_pregunta => $calificacion) {
                $stm->execute([
                    ':id_pregunta' => (int) $id_pregunta,
                    ':calificacion'=> $this->scape($calificacion),
                    ':id_usuario'  => (int) $id_usuario,
                ]);
            }
            $connection->commit();
            $this->dao->closeConnection();
            return true;
        } catch (Exception $e) {
            error_log('DAOEncuesta::createRespuestas - ' . $e->getMessage());
        }
        $this->dao->closeConnection();
        return false;
    }

    public function updateRespuesta($id, $calificacion) {
        try {
            $this->dao = ConnectionManager::getInstance();
            $connection = $this->dao->getConnection();
            $connection->beginTransaction();
            $sql = "UPDATE rs_encuesta SET calificacion = :calificacion WHERE id = :id";
            $stm = $connection->prepare($sql);
            $stm->execute([
                ':id'          => (int) $id,
                ':calificacion'=> $this->scape($calificacion),
            ]);
            $errorInfo = $stm->errorInfo();
            if (is_null($errorInfo[1])) {
                $connection->commit();
            }
            $this->dao->closeConnection();
            return $errorInfo;
        } catch (Exception $e) {
            error_log('DAOEncuesta::updateRespuesta - ' . $e->getMessage());
        }
        $this->dao->closeConnection();
        return [1 => -1];
    }

    public function deleteRespuesta($id) {
        try {
            $this->dao = ConnectionManager::getInstance();
            $connection = $this->dao->getConnection();
            $connection->beginTransaction();
            $sql = "DELETE FROM rs_encuesta WHERE id = :id";
            $stm = $connection->prepare($sql);
            $stm->execute([':id' => (int) $id]);
            $errorInfo = $stm->errorInfo();
            if (is_null($errorInfo[1])) {
                $connection->commit();
            }
            $this->dao->closeConnection();
            return $errorInfo;
        } catch (Exception $e) {
            error_log('DAOEncuesta::deleteRespuesta - ' . $e->getMessage());
        }
        $this->dao->closeConnection();
        return [1 => -1];
    }

    public function deleteRespuestasByUsuario($id_usuario) {
        try {
            $this->dao = ConnectionManager::getInstance();
            $connection = $this->dao->getConnection();
            $connection->beginTransaction();
            $sql = "DELETE FROM rs_encuesta WHERE id_usuario = :id_usuario";
            $stm = $connection->prepare($sql);
            $stm->execute([':id_usuario' => (int) $id_usuario]);
            $errorInfo = $stm->errorInfo();
            if (is_null($errorInfo[1])) {
                $connection->commit();
            }
            $this->dao->closeConnection();
            return $errorInfo;
        } catch (Exception $e) {
            error_log('DAOEncuesta::deleteRespuestasByUsuario - ' . $e->getMessage());
        }
        $this->dao->closeConnection();
        return [1 => -1];
    }

    // =========================================================
    // Consultas de estadísticas (equivalentes a DAOUsuario)
    // =========================================================

    /**
     * Verifica si el usuario ya contestó la encuesta.
     * Retorna ['total' => N].
     */
    public function getStatusEncuesta($id_usuario) {
        try {
            $this->dao = ConnectionManager::getInstance();
            $connection = $this->dao->getConnection();
            $connection->beginTransaction();
            $sql = "SELECT COUNT(1) AS total FROM rs_encuesta WHERE id_usuario = :id_usuario";
            $stm = $connection->prepare($sql);
            $stm->execute([':id_usuario' => (int) $id_usuario]);
            $result = $stm->fetch(PDO::FETCH_ASSOC);
            $this->dao->closeConnection();
            return $result;
        } catch (Exception $e) {
            error_log('DAOEncuesta::getStatusEncuesta - ' . $e->getMessage());
        }
        $this->dao->closeConnection();
        return ['total' => 0];
    }

    /**
     * Retorna todas las preguntas ordenadas por grupo
     * (para renderizar el formulario de la encuesta).
     */
    public function getEncuesta() {
        try {
            $this->dao = ConnectionManager::getInstance();
            $connection = $this->dao->getConnection();
            $connection->beginTransaction();
            $sql = "SELECT id_pregunta, pregunta, grupo, pregunta_abierta
                    FROM rs_pregunta_encuesta
                    ORDER BY grupo ASC";
            $stm = $connection->prepare($sql);
            $stm->execute();
            $result = $stm->fetchAll(PDO::FETCH_ASSOC);
            $this->dao->closeConnection();
            return $result;
        } catch (Exception $e) {
            error_log('DAOEncuesta::getEncuesta - ' . $e->getMessage());
        }
        $this->dao->closeConnection();
        return [];
    }

    /**
     * Resultados consolidados para exportar a CSV (admin/Encuesta.php).
     * Retorna ['estadistica' => [...], 'puntos' => [...], 'comentarios' => [...]].
     */
    public function getResultadoEncuesta() {
        try {
            $this->dao = ConnectionManager::getInstance();
            $connection = $this->dao->getConnection();
            $connection->beginTransaction();

            $arrayValue = [];

            // Votos por pregunta y calificación (preguntas cerradas)
            $sql = "SELECT votos, calificacion,
                           (SELECT pregunta FROM rs_pregunta_encuesta WHERE id_pregunta = f.id_pregunta) AS pregunta
                    FROM (
                        SELECT COUNT(*) AS votos, e.id_pregunta, e.calificacion
                        FROM rs_encuesta e
                        JOIN rs_pregunta_encuesta pe ON e.id_pregunta = pe.id_pregunta
                        WHERE pe.pregunta_abierta = 0
                        GROUP BY e.id_pregunta, e.calificacion
                    ) AS f
                    ORDER BY f.id_pregunta ASC, calificacion ASC";
            $stm = $connection->prepare($sql);
            $stm->execute();
            $arrayValue['estadistica'] = $stm->fetchAll(PDO::FETCH_ASSOC);

            // Puntaje total por pregunta (preguntas cerradas)
            $sql = "SELECT SUM(e.calificacion) AS calificacion, pe.pregunta
                    FROM rs_encuesta e
                    JOIN rs_pregunta_encuesta pe ON pe.id_pregunta = e.id_pregunta
                    WHERE pe.pregunta_abierta = 0
                    GROUP BY e.id_pregunta";
            $stm = $connection->prepare($sql);
            $stm->execute();
            $arrayValue['puntos'] = $stm->fetchAll(PDO::FETCH_ASSOC);

            // Respuestas de preguntas abiertas
            $sql = "SELECT e.calificacion, pe.pregunta
                    FROM rs_encuesta e
                    JOIN rs_pregunta_encuesta pe ON pe.id_pregunta = e.id_pregunta
                    WHERE pe.pregunta_abierta = 1";
            $stm = $connection->prepare($sql);
            $stm->execute();
            $arrayValue['comentarios'] = $stm->fetchAll(PDO::FETCH_ASSOC);

            $this->dao->closeConnection();
            return $arrayValue;
        } catch (Exception $e) {
            error_log('DAOEncuesta::getResultadoEncuesta - ' . $e->getMessage());
        }
        $this->dao->closeConnection();
        return [1 => -1];
    }

    // =========================================================
    // Helpers
    // =========================================================

    private function scape($value) {
        return strip_tags($value);
    }
}
