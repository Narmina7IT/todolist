<?php
class Level{
    private $conn;
    public function __construct($db){
        $this->conn = $db;
    }

    public function getAll(){//get all levels
        $sql = "SELECT * FROM LEVELS ORDER BY idLevel ASC";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
?>