<?php
require_once "../../Config/database.php";
require_once "../Entity/User.php";
require_once "../Entity/Admin.php";

class AdminRepository
{
    private $pdo;
    public function __construct()
    {
        $this->pdo = Database::getDbConn();
    }


    public function findUserById($id)
    {
        if ($this->pdo) {
        }
    }
}
