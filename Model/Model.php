<?php

class Model {
    //attribut
    private PDO $bdd;
    
    //construct
    public function __construct(){
    $this->bdd = new PDO("mysql:host={$_ENV['dbhost']};dbname={$_ENV['dbname']}",$_ENV['login'],$_ENV['password'],[PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
}
    //getter setter

    /**
     * Get the value of bdd
     *
     * @return PDO
     */
    public function getBdd(): PDO { 
        return $this->bdd;
    }
}

