<?php
require_once "../src/Repository/UserRepository.php";
require_once "../src/Repository/AdminRepository.php";

class login {
    
    private $userRepository;
    private $adminRepository;


    public function __construct(){

        $this->userRepository = new UserRepository;
        $this->userRepository = new AdminRepository();
    }
}