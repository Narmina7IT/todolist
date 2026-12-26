<?php
// database connection settings

if($_SERVER['HTTP_HOST'] === 'localhost'){// local database settings
    $host = "localhost";
    $user = "root";
    $password = "";
    $database = "todolist";
} else{// remote database settings
    $host = "mysql-narminasharifova.alwaysdata.net";
    $user = "narminasharifova";
    $password = "YOUR_REMOTE_PASSWORD";
    $database = "narminasharifova_todolist";
}
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try{
    $conn = new mysqli($host, $user, $password, $database);
    $conn->set_charset("utf8mb4");
} catch(mysqli_sql_exception $e){
    error_log($e->getMessage());
    die("Database connection failed. Please try again later.");
}
?>