<?php

require_once "Database.php";
require_once "DataInterface.php";

class PelangganModel extends Database implements DataInterface{

    public function getAll($start,$limit){

        return mysqli_query($this->conn,
        "SELECT * FROM pelanggan LIMIT 
    $start,$limit");

    }

}