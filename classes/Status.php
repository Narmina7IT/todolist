<?php
class Status{
    private $conn;
    public function __construct($db){
        $this->conn = $db;
    }

    public function getAll(){//get all statuses
        $sql = "SELECT * FROM STATUSES ORDER BY idStatus ASC";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
?>