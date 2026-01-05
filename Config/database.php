<?php
require_once "Properties.php";

class Database extends Properties
{

    private static $instance = null;
    private PDO $dbConn;

    private function __construct()
    {
        parent::__construct();
    }

    private static function getInstance()
    {
        if (self::$instance == null) {
            $className = __CLASS__;
            self::$instance = new $className;
        }
        return self::$instance;
    }

    private static function initConnection()
    {
        $db = self::getInstance();

        if (isset($db->dbConn)) {
            return $db;
        }

        $connConf = $db->getConfigData();

        $dsn = "mysql:host=" . $connConf['db_host'] . ";dbname=" . $connConf['db_name'] . ";charset=utf8";

        $db->dbConn = new PDO(
            $dsn,
            $connConf['db_user'],
            $connConf['db_pwd'],
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]
        );

        return $db;
    }

    public static function getDbConn()
    {
        try {
            $db = self::initConnection();
            return $db->dbConn;
        } catch (PDOException $ex) {
            echo "Connection failed: " . $ex->getMessage();
            return null;
        }
    }
}
