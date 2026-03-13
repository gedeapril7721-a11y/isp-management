<?php

class Database{

    protected $conn;

    public function __construct($conn){
        $this->conn = $conn;
    }

}