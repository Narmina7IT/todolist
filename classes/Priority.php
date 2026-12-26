<?php
class Priority{
    private $conn;
    public function __construct($db){
        $this->conn = $db;
    }

    public function getAll(){//get all priorities
        $sql = "SELECT * FROM PRIORITIES ORDER BY idPriority ASC";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
?>