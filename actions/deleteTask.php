<?php
session_start();
require_once "../config/database.php";
require_once "../classes/Task.php";
require_once "../includes/functions.php";

if($_SERVER["REQUEST_METHOD"] !== "POST"){//check request method
    header("Location: ../index.php");
    exit;
}

if(!verifyCsrfToken()){//check csrf token
    setFlashMessage("Invalid request. Please try again.", "error");
    header("Location: ../index.php");
    exit;
}

$taskId = (int) ($_POST['idTask'] ?? 0);//get task id
if($taskId <= 0){//validate task id
    setFlashMessage("Invalid task ID.", "error");
    header("Location: ../index.php");
    exit;
}

try{
    $taskObject = new Task($conn);
    $taskObject->deleteTask($taskId);
    setFlashMessage("Task deleted successfully!", "success");

} catch(Exception $e){
    error_log($e->getMessage());
    setFlashMessage("Unable to delete the task.", "error");
}
header("Location: ../index.php");
exit;
?>