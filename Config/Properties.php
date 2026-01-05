<?php

abstract class Properties
{
    private string $host = "db";
    private string $name = "Green_Tech_Garden";
    private string $username = "root";
    private string $password = "12344321";


    public function __construct() {}

    protected function getConfigData(): array
    {
        return [
            'db_host' => $this->host,
            'db_user' => $this->username,
            'db_pwd'  => $this->password,
            'db_name' => $this->name
        ];
    }
}
