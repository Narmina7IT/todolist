<?php
class Tag{
    private $conn;
    public function __construct($db){
        $this->conn = $db;
    }

    public function getAll(){//get all tags
        $sql = "SELECT * FROM TAGS ORDER BY tag ASC";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
?>