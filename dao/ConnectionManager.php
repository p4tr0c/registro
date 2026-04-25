<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of ConnectionManager
 *
 * @author Patricio
 */
include_once '../config/config.php';

class ConnectionManager {

    private static $singleton;
    private $connection;

    private function __construct() {
        $config = unserialize(databaseConfig);
        try {
            $url = $config['connection']['driver'] . ":host=" . $config['connection']['host'] . ";dbname=" . $config['connection']['database'] . "";
            //$this->connection = new PDO("mysql:host=localhost;dbname=registro", "root", "", array(PDO::ATTR_PERSISTENT => TRUE, PDO::ATTR_AUTOCOMMIT => FALSE));
            $this->connection = new PDO($url, $config['connection']['username'], $config['connection']['password'], array(PDO::ATTR_PERSISTENT => TRUE, PDO::ATTR_AUTOCOMMIT => FALSE));
        } catch (Exception $e) {
            error_log('DB connection error: ' . $e->getMessage());
            echo "<div class='error-message'>ERROR AL CONECTARSE A BD<br>Intente mas tarde</div>";
            die();
        }
    }

    private function __clone() {
        /* heredado y privado */
    }

    public static function getInstance() {
        /* if (null === static::$singleton) {
          static::$singleton = new ConnectionManager();
          }
          return static::$singleton; */
        return static::$singleton = new ConnectionManager();
    }

    public function closeConnection() {
        $this->connection = null;
    }

    public function getConnection() {
        return $this->connection;
    }

}

ConnectionManager::getInstance();
?>
