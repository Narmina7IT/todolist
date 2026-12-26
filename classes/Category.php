<?php
class Category{
    private $conn;
    public function __construct($db){
        $this->conn = $db;
    }

    public function getAll(){//get all categories
        $sql = "SELECT * FROM CATEGORIES ORDER BY category ASC";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
?>